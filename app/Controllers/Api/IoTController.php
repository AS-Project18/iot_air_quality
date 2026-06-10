<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\AirQualityService;
use App\Libraries\AlertService;
use App\Models\DeviceModel;
use App\Models\SensorReadingModel;
use Throwable;

class IoTController extends BaseController
{
    public function storeReading()
    {
        if (! str_contains(strtolower($this->request->getHeaderLine('Content-Type')), 'application/json')) {
            return $this->failResponse(400, 'Content-Type harus application/json');
        }

        $payload = $this->request->getJSON(true);

        if (! is_array($payload)) {
            return $this->failResponse(400, 'Body JSON tidak valid');
        }

        $validationErrors = $this->validatePayload($payload);

        if ($validationErrors !== []) {
            return $this->failResponse(400, 'Validasi gagal', ['errors' => $validationErrors]);
        }

        $deviceModel = new DeviceModel();
        $device      = $deviceModel->findByDeviceCode((string) $payload['device_code']);

        if ($device === null) {
            return $this->failResponse(404, 'Device tidak ditemukan');
        }

        $sensorData = [
            'pm25'        => (float) $payload['pm25'],
            'co'          => (float) $payload['co'],
            'eco2'        => (float) $payload['eco2'],
            'tvoc'        => (float) $payload['tvoc'],
            'temperature' => (float) $payload['temperature'],
            'humidity'    => (float) $payload['humidity'],
        ];

        $airQualityService = new AirQualityService();
        $alertService      = new AlertService();
        $readingModel      = new SensorReadingModel();
        $now               = \CodeIgniter\I18n\Time::now('Asia/Jakarta')->toDateTimeString();

        $airQuality = $airQualityService->analyze($sensorData);

        $readingData = [
            'device_id'            => (int) $device['id'],
            'pm25'                 => $sensorData['pm25'],
            'co'                   => $sensorData['co'],
            'eco2'                 => $sensorData['eco2'],
            'tvoc'                 => $sensorData['tvoc'],
            'temperature'          => $sensorData['temperature'],
            'humidity'             => $sensorData['humidity'],
            'air_quality_status'   => $airQuality['status'],
            'air_quality_score'    => $airQuality['score'],
            'recommendation'       => $airQuality['recommendation'],
            'dominant_parameter'   => $airQuality['dominant_parameter'],
            'created_at'           => $now,
        ];

        try {
            $readingModel->insert($readingData);
            $readingId = (int) $readingModel->getInsertID();

            if ($readingId <= 0) {
                return $this->failResponse(500, 'Gagal menyimpan data sensor');
            }

            $this->syncDeviceHeartbeat((int) $device['id'], $now);

            $alerts = $alertService->processAlerts((int) $device['id'], $readingId, $sensorData, $airQuality);

            return $this->response->setStatusCode(201)->setJSON([
                'status'      => true,
                'message'     => 'Data sensor berhasil disimpan',
                'data'        => array_merge(['id' => $readingId], $readingData),
                'air_quality' => $airQuality,
                'alerts_count' => count($alerts),
            ]);
        } catch (Throwable $exception) {
            log_message('error', 'Gagal menyimpan reading IoT: {message}', ['message' => $exception->getMessage()]);

            return $this->failResponse(500, 'Gagal menyimpan data sensor');
        }
    }

    private function validatePayload(array $payload): array
    {
        $requiredFields = ['device_code', 'pm25', 'co', 'eco2', 'tvoc', 'temperature', 'humidity'];
        $errors         = [];

        foreach ($requiredFields as $field) {
            if (! array_key_exists($field, $payload) || $payload[$field] === '' || $payload[$field] === null) {
                $errors[$field] = 'Field wajib diisi';
            }
        }

        foreach (['pm25', 'co', 'eco2', 'tvoc', 'temperature', 'humidity'] as $field) {
            if (isset($errors[$field])) {
                continue;
            }

            if (! is_numeric($payload[$field])) {
                $errors[$field] = 'Nilai harus numerik';
                continue;
            }

            if ((float) $payload[$field] < 0) {
                $errors[$field] = 'Nilai tidak boleh negatif';
            }
        }

        return $errors;
    }

    private function syncDeviceHeartbeat(int $deviceId, string $timestamp): void
    {
        model(DeviceModel::class)
            ->builder()
            ->where('id', $deviceId)
            ->update([
                'status'     => 'online',
                'last_seen'  => $timestamp,
                'updated_at' => $timestamp,
            ]);
    }

    private function failResponse(int $statusCode, string $message, array $extra = [])
    {
        return $this->response->setStatusCode($statusCode)->setJSON(array_merge([
            'status'  => false,
            'message' => $message,
        ], $extra));
    }
}
