<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SensorReadingModel;

class ReadingApiController extends BaseController
{
    public function latest()
    {
        $row = $this->baseQuery()
            ->orderBy('sensor_readings.created_at', 'DESC')
            ->get()
            ->getFirstRow('array');

        return $this->successResponse(
            'Data sensor terbaru berhasil diambil',
            $row ?: null
        );
    }

    public function recent()
    {
        $rows = $this->baseQuery()
            ->orderBy('sensor_readings.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return $this->successResponse('10 data sensor terbaru berhasil diambil', $rows);
    }

    public function history()
    {
        $deviceId  = $this->request->getGet('device_id');
        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        [$startAt, $endAt, $error] = $this->resolveDateRange($startDate, $endDate);

        if ($error !== null) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => false,
                'message' => $error,
            ]);
        }

        $builder = $this->baseQuery()
            ->where('sensor_readings.created_at >=', $startAt)
            ->where('sensor_readings.created_at <=', $endAt);

        if ($deviceId !== null && $deviceId !== '') {
            if (! ctype_digit((string) $deviceId)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => false,
                    'message' => 'device_id harus berupa angka bulat',
                ]);
            }

            $builder->where('sensor_readings.device_id', (int) $deviceId);
        }

        $rows = $builder
            ->orderBy('sensor_readings.created_at', 'ASC')
            ->limit(500)
            ->get()
            ->getResultArray();

        return $this->successResponse('Riwayat data sensor berhasil diambil', $rows);
    }

    private function baseQuery()
    {
        return model(SensorReadingModel::class)
            ->builder()
            ->select([
                'devices.device_code',
                'devices.device_name',
                'devices.room_name',
                'sensor_readings.pm25',
                'sensor_readings.co',
                'sensor_readings.eco2',
                'sensor_readings.tvoc',
                'sensor_readings.temperature',
                'sensor_readings.humidity',
                'sensor_readings.air_quality_status',
                'sensor_readings.air_quality_score',
                'sensor_readings.recommendation',
                'sensor_readings.dominant_parameter',
                'sensor_readings.created_at',
            ])
            ->join('devices', 'devices.id = sensor_readings.device_id');
    }

    private function resolveDateRange(?string $startDate, ?string $endDate): array
    {
        if (($startDate === null || $startDate === '') && ($endDate === null || $endDate === '')) {
            $today = date('Y-m-d');

            return [
                $today . ' 00:00:00',
                $today . ' 23:59:59',
                null,
            ];
        }

        if ($startDate === null || $startDate === '' || $endDate === null || $endDate === '') {
            return [null, null, 'start_date dan end_date harus diisi bersamaan'];
        }

        $start = date_create($startDate);
        $end   = date_create($endDate);

        if ($start === false || $end === false) {
            return [null, null, 'Format tanggal tidak valid'];
        }

        $startAt = $start->format('Y-m-d') . ' 00:00:00';
        $endAt   = $end->format('Y-m-d') . ' 23:59:59';

        if ($startAt > $endAt) {
            return [null, null, 'start_date tidak boleh lebih besar dari end_date'];
        }

        return [$startAt, $endAt, null];
    }

    private function successResponse(string $message, $data)
    {
        return $this->response->setJSON([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ]);
    }
}
