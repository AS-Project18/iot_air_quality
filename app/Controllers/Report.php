<?php

namespace App\Controllers;

use App\Models\DeviceModel;

class Report extends BaseController
{
    public function index()
    {
        $deviceId = $this->request->getGet('device_id');
        $startDate = trim((string) ($this->request->getGet('start_date') ?? ''));
        $endDate = trim((string) ($this->request->getGet('end_date') ?? ''));

        [$startDate, $endDate] = $this->resolveDateRange($startDate, $endDate);

        $startAt = $startDate . ' 00:00:00';
        $endAt = $endDate . ' 23:59:59';

        $deviceModel = model(DeviceModel::class);
        $devices = $deviceModel->orderBy('device_code', 'ASC')->findAll();

        $db = db_connect();

        $summaryBuilder = $db->table('sensor_readings')
            ->select([
                'COUNT(*) AS total_sensor_data',
                'AVG(pm25) AS avg_pm25',
                'MAX(pm25) AS max_pm25',
                'MAX(co) AS max_co',
                'AVG(eco2) AS avg_eco2',
                'AVG(tvoc) AS avg_tvoc',
                'AVG(temperature) AS avg_temperature',
                'AVG(humidity) AS avg_humidity',
            ])
            ->where('created_at >=', $startAt)
            ->where('created_at <=', $endAt);

        if ($deviceId !== null && $deviceId !== '' && ctype_digit((string) $deviceId)) {
            $summaryBuilder->where('device_id', (int) $deviceId);
        }

        $summary = $summaryBuilder->get()->getFirstRow('array') ?? [];

        $statusBuilder = $db->table('sensor_readings')
            ->select('air_quality_status, COUNT(*) AS total')
            ->where('created_at >=', $startAt)
            ->where('created_at <=', $endAt)
            ->groupBy('air_quality_status');

        if ($deviceId !== null && $deviceId !== '' && ctype_digit((string) $deviceId)) {
            $statusBuilder->where('device_id', (int) $deviceId);
        }

        $statusRows = $statusBuilder->get()->getResultArray();

        $statusCounts = [
            'baik' => 0,
            'sedang' => 0,
            'buruk' => 0,
            'berbahaya' => 0,
        ];

        foreach ($statusRows as $row) {
            $status = strtolower((string) ($row['air_quality_status'] ?? ''));
            if (array_key_exists($status, $statusCounts)) {
                $statusCounts[$status] = (int) ($row['total'] ?? 0);
            }
        }

        $dominantStatus = '-';
        $maxStatusCount = 0;
        foreach ($statusCounts as $status => $count) {
            if ($count > $maxStatusCount) {
                $maxStatusCount = $count;
                $dominantStatus = $status;
            }
        }

        if ($maxStatusCount === 0) {
            $dominantStatus = '-';
        }

        $alertCountBuilder = $db->table('alerts')
            ->select('COUNT(*) AS total')
            ->where('created_at >=', $startAt)
            ->where('created_at <=', $endAt);

        if ($deviceId !== null && $deviceId !== '' && ctype_digit((string) $deviceId)) {
            $alertCountBuilder->where('device_id', (int) $deviceId);
        }

        $alertCountRow = $alertCountBuilder->get()->getFirstRow('array') ?? ['total' => 0];
        $alertCount = (int) ($alertCountRow['total'] ?? 0);

        $alertsBuilder = $db->table('alerts')
            ->select([
                'alerts.created_at',
                'devices.device_code',
                'devices.device_name',
                'devices.room_name',
                'alerts.parameter',
                'alerts.value',
                'alerts.level',
                'alerts.recommendation',
            ])
            ->join('devices', 'devices.id = alerts.device_id')
            ->where('alerts.created_at >=', $startAt)
            ->where('alerts.created_at <=', $endAt)
            ->orderBy('alerts.created_at', 'DESC')
            ->limit(100);

        if ($deviceId !== null && $deviceId !== '' && ctype_digit((string) $deviceId)) {
            $alertsBuilder->where('alerts.device_id', (int) $deviceId);
        }

        $alerts = $alertsBuilder->get()->getResultArray();

        return view('reports/index', [
            'pageTitle' => 'Laporan Monitoring',
            'devices' => $devices,
            'filters' => [
                'device_id' => (string) $deviceId,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'summary' => [
                'total_sensor_data' => (int) ($summary['total_sensor_data'] ?? 0),
                'avg_pm25' => $this->toFloatOrNull($summary['avg_pm25'] ?? null),
                'max_pm25' => $this->toFloatOrNull($summary['max_pm25'] ?? null),
                'max_co' => $this->toFloatOrNull($summary['max_co'] ?? null),
                'avg_eco2' => $this->toFloatOrNull($summary['avg_eco2'] ?? null),
                'avg_tvoc' => $this->toFloatOrNull($summary['avg_tvoc'] ?? null),
                'avg_temperature' => $this->toFloatOrNull($summary['avg_temperature'] ?? null),
                'avg_humidity' => $this->toFloatOrNull($summary['avg_humidity'] ?? null),
                'alert_count' => $alertCount,
                'dominant_status' => $dominantStatus,
            ],
            'statusCounts' => $statusCounts,
            'alerts' => $alerts,
        ]);
    }

    private function resolveDateRange(string $startDate, string $endDate): array
    {
        $today = date('Y-m-d');

        if ($startDate === '' && $endDate === '') {
            return [$today, $today];
        }

        if ($startDate === '' && $endDate !== '') {
            $startDate = $endDate;
        }

        if ($endDate === '' && $startDate !== '') {
            $endDate = $startDate;
        }

        $start = date_create($startDate);
        $end = date_create($endDate);

        if ($start === false || $end === false) {
            return [$today, $today];
        }

        $resolvedStart = $start->format('Y-m-d');
        $resolvedEnd = $end->format('Y-m-d');

        if ($resolvedStart > $resolvedEnd) {
            return [$resolvedEnd, $resolvedStart];
        }

        return [$resolvedStart, $resolvedEnd];
    }

    private function toFloatOrNull($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }
}
