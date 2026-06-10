<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\PredictionService;
use App\Models\DeviceModel;
use App\Models\PredictionModel;

class PredictionApiController extends BaseController
{
    public function latest()
    {
        $deviceId = $this->request->getGet('device_id');

        if ($deviceId !== null && $deviceId !== '' && ! ctype_digit((string) $deviceId)) {
            return $this->failResponse(400, 'device_id harus berupa angka bulat');
        }

        $builder = model(PredictionModel::class)
            ->builder()
            ->select([
                'predictions.id',
                'predictions.device_id',
                'devices.device_code',
                'devices.device_name',
                'devices.room_name',
                'predictions.predicted_pm25',
                'predictions.predicted_co',
                'predictions.predicted_eco2',
                'predictions.predicted_tvoc',
                'predictions.predicted_temperature',
                'predictions.predicted_humidity',
                'predictions.predicted_status',
                'predictions.prediction_minutes',
                'predictions.confidence_score',
                'predictions.trend_direction',
                'predictions.created_at',
            ])
            ->join('devices', 'devices.id = predictions.device_id')
            ->orderBy('predictions.created_at', 'DESC');

        if ($deviceId !== null && $deviceId !== '') {
            $builder->where('predictions.device_id', (int) $deviceId);
        }

        $row = $builder->get()->getFirstRow('array');

        return $this->response->setJSON([
            'status' => true,
            'message' => $row ? 'Data prediksi terbaru berhasil diambil' : 'Belum ada data prediksi',
            'data' => $row ?: null,
        ]);
    }

    public function generate()
    {
        $deviceId = $this->resolveRequestedDeviceId();

        if ($deviceId !== null && ! ctype_digit((string) $deviceId)) {
            return $this->failResponse(400, 'device_id harus berupa angka bulat');
        }

        if ($deviceId !== null) {
            $device = model(DeviceModel::class)->find((int) $deviceId);
            if (! $device) {
                return $this->failResponse(404, 'Perangkat tidak ditemukan');
            }
        }

        $service = new PredictionService();
        $result = $service->generate($deviceId !== null ? (int) $deviceId : null);

        if (! ($result['status'] ?? false)) {
            return $this->failResponse(422, $result['message'] ?? 'Gagal membuat prediksi', $result['data'] ?? null);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => $result['message'] ?? 'Prediksi berhasil dibuat',
            'data' => $result['data'] ?? null,
        ]);
    }

    private function resolveRequestedDeviceId(): ?string
    {
        $jsonBody = $this->request->getJSON(true);

        if (is_array($jsonBody) && array_key_exists('device_id', $jsonBody)) {
            return (string) $jsonBody['device_id'];
        }

        $postDeviceId = $this->request->getPost('device_id');
        if ($postDeviceId !== null && $postDeviceId !== '') {
            return (string) $postDeviceId;
        }

        $queryDeviceId = $this->request->getGet('device_id');
        if ($queryDeviceId !== null && $queryDeviceId !== '') {
            return (string) $queryDeviceId;
        }

        return null;
    }

    private function failResponse(int $statusCode, string $message, $data = null)
    {
        return $this->response->setStatusCode($statusCode)->setJSON([
            'status' => false,
            'message' => $message,
            'data' => $data,
        ]);
    }
}
