<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\DeviceModel;
use CodeIgniter\I18n\Time;

class DeviceApiController extends BaseController
{
    /**
     * Batas waktu (detik) sebelum device dianggap offline.
     */
    private const ONLINE_THRESHOLD_SECONDS = 120;

    private const TIMEZONE = 'Asia/Jakarta';

    public function status()
    {
        $deviceModel = new DeviceModel();
        $devices     = $deviceModel->findAll();
        $now         = Time::now(self::TIMEZONE);
        $result      = [];

        foreach ($devices as $device) {
            $connectionStatus = $this->resolveConnectionStatus($device['last_seen'], $now);

            if ($connectionStatus !== $device['status']) {
                $deviceModel->builder()
                    ->where('id', $device['id'])
                    ->update([
                        'status'     => $connectionStatus,
                        'updated_at' => $now->toDateTimeString(),
                    ]);
            }

            $result[] = [
                'id'                => (int) $device['id'],
                'device_code'       => $device['device_code'],
                'device_name'       => $device['device_name'],
                'room_name'         => $device['room_name'],
                'status'            => $connectionStatus,
                'last_seen'         => $device['last_seen'],
                'connection_status' => $connectionStatus,
            ];
        }

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Status perangkat berhasil diambil',
            'data'    => $result,
        ]);
    }

    private function resolveConnectionStatus(?string $lastSeen, Time $now): string
    {
        if ($lastSeen === null || $lastSeen === '') {
            return 'offline';
        }

        try {
            $lastSeenTime = Time::parse($lastSeen, self::TIMEZONE);
        } catch (\Exception $e) {
            return 'offline';
        }

        return $now->difference($lastSeenTime)->getSeconds() <= self::ONLINE_THRESHOLD_SECONDS
            ? 'online'
            : 'offline';
    }
}
