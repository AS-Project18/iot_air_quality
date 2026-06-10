<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AlertModel;

class AlertApiController extends BaseController
{
    public function index()
    {
        $deviceId  = $this->request->getGet('device_id');
        $level     = $this->request->getGet('level');
        $unread    = $this->request->getGet('unread');
        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        $builder = model(AlertModel::class)
            ->builder()
            ->select([
                'alerts.id',
                'devices.device_code',
                'devices.device_name',
                'devices.room_name',
                'alerts.parameter',
                'alerts.value',
                'alerts.threshold_value',
                'alerts.level',
                'alerts.message',
                'alerts.recommendation',
                'alerts.is_read',
                'alerts.created_at',
            ])
            ->join('devices', 'devices.id = alerts.device_id')
            ->orderBy('alerts.created_at', 'DESC');

        if ($deviceId !== null && $deviceId !== '') {
            if (! ctype_digit((string) $deviceId)) {
                return $this->failResponse(400, 'device_id harus berupa angka bulat');
            }

            $builder->where('alerts.device_id', (int) $deviceId);
        }

        $validLevels = ['sedang', 'buruk', 'berbahaya'];

        if ($level !== null && $level !== '') {
            if (! in_array($level, $validLevels, true)) {
                return $this->failResponse(400, 'level harus salah satu dari: ' . implode(', ', $validLevels));
            }

            $builder->where('alerts.level', $level);
        }

        if ($unread === '1') {
            $builder->where('alerts.is_read', 0);
        }

        if (($startDate !== null && $startDate !== '') || ($endDate !== null && $endDate !== '')) {
            if ($startDate === null || $startDate === '' || $endDate === null || $endDate === '') {
                return $this->failResponse(400, 'start_date dan end_date harus diisi bersamaan');
            }

            $start = date_create($startDate);
            $end   = date_create($endDate);

            if ($start === false || $end === false) {
                return $this->failResponse(400, 'Format tanggal tidak valid');
            }

            $startAt = $start->format('Y-m-d') . ' 00:00:00';
            $endAt   = $end->format('Y-m-d') . ' 23:59:59';

            if ($startAt > $endAt) {
                return $this->failResponse(400, 'start_date tidak boleh lebih besar dari end_date');
            }

            $builder
                ->where('alerts.created_at >=', $startAt)
                ->where('alerts.created_at <=', $endAt);
        }

        $rows = $builder->limit(50)->get()->getResultArray();

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Data alert berhasil diambil',
            'data'    => $rows,
        ]);
    }

    public function markRead($id)
    {
        if (! ctype_digit((string) $id)) {
            return $this->failResponse(400, 'ID alert harus berupa angka bulat');
        }

        $alertModel = model(AlertModel::class);
        $alert      = $alertModel->find((int) $id);

        if (! $alert) {
            return $this->failResponse(404, 'Alert tidak ditemukan');
        }

        $alertModel->update((int) $id, ['is_read' => 1]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Alert berhasil ditandai dibaca',
            'data'    => ['id' => (int) $id, 'is_read' => 1],
        ]);
    }

    public function markAllRead()
    {
        $alertModel = model(AlertModel::class);
        $affected   = $alertModel->builder()
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Semua alert berhasil ditandai dibaca',
            'data'    => ['affected' => $affected],
        ]);
    }

    private function failResponse(int $statusCode, string $message)
    {
        return $this->response->setStatusCode($statusCode)->setJSON([
            'status'  => false,
            'message' => $message,
        ]);
    }
}
