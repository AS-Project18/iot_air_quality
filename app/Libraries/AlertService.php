<?php

namespace App\Libraries;

use App\Models\AlertModel;
use App\Models\ThresholdModel;

class AlertService
{
    /**
     * Label nama parameter yang ramah dibaca.
     */
    private const PARAM_LABEL = [
        'pm25'        => 'PM2.5',
        'co'          => 'CO',
        'eco2'        => 'eCO2',
        'tvoc'        => 'TVOC',
        'temperature' => 'Suhu',
        'humidity'    => 'Kelembaban',
    ];

    /**
     * Unit satuan tiap parameter.
     */
    private const PARAM_UNIT = [
        'pm25'        => 'µg/m³',
        'co'          => 'ppm',
        'eco2'        => 'ppm',
        'tvoc'        => 'ppb',
        'temperature' => '°C',
        'humidity'    => '%',
    ];

    private AlertModel $alertModel;
    private ThresholdModel $thresholdModel;

    public function __construct()
    {
        $this->alertModel     = new AlertModel();
        $this->thresholdModel = new ThresholdModel();
    }

    /**
     * Proses dan simpan alert berdasarkan hasil analisis AirQualityService.
     *
     * @param int   $deviceId   ID device
     * @param int   $readingId  ID sensor_reading yang baru disimpan
     * @param array $sensorData Data sensor mentah (pm25, co, eco2, tvoc, temperature, humidity)
     * @param array $analysis   Hasil AirQualityService::analyze()
     * @return array Daftar alert yang berhasil dibuat
     */
    public function processAlerts(int $deviceId, int $readingId, array $sensorData, array $analysis): array
    {
        // Jika status global baik, tidak perlu alert
        if ($analysis['status'] === 'baik') {
            return [];
        }

        $levels  = $analysis['levels'];
        $created = [];

        foreach ($levels as $param => $level) {
            // Hanya buat alert untuk level sedang, buruk, atau berbahaya
            if ($level === 'baik') {
                continue;
            }

            // Pastikan nilai sensor tersedia
            if (! isset($sensorData[$param])) {
                continue;
            }

            $value   = (float) $sensorData[$param];
            $label   = self::PARAM_LABEL[$param] ?? $param;
            $unit    = self::PARAM_UNIT[$param] ?? '';
            $thresholdValue = $this->resolveThresholdValue($param, $level);
            $message        = $this->buildMessage($label, $value, $unit, $level, $thresholdValue);
            $recommendation = $analysis['recommendation'] ?? null;

            $this->alertModel->skipValidation(true);
            $this->alertModel->insert([
                'device_id'       => $deviceId,
                'reading_id'      => $readingId,
                'parameter'       => $param,
                'value'           => $value,
                'threshold_value' => $thresholdValue,
                'level'           => $level,
                'message'         => $message,
                'recommendation'  => $recommendation,
                'is_read'         => 0,
                'created_at'      => date('Y-m-d H:i:s'),
            ]);

            $created[] = [
                'id'              => $this->alertModel->getInsertID(),
                'parameter'       => $param,
                'value'           => $value,
                'threshold_value' => $thresholdValue,
                'level'           => $level,
                'message'         => $message,
                'recommendation'  => $recommendation,
            ];
        }

        return $created;
    }

    /**
     * Bangun pesan alert yang informatif.
     */
    private function buildMessage(string $label, float $value, string $unit, string $level, ?float $thresholdValue): string
    {
        $levelUpper = strtoupper($level);
        $thresholdText = $thresholdValue === null
            ? 'ambang tidak tersedia'
            : sprintf('ambang %.2f %s', $thresholdValue, $unit);

        return sprintf(
            '[%s] %s: %.2f %s. Status: %s. Melewati %s.',
            $levelUpper,
            $label,
            $value,
            $unit,
            $level,
            $thresholdText
        );
    }

    private function resolveThresholdValue(string $parameter, string $level): ?float
    {
        $threshold = $this->thresholdModel->getByParameter($parameter);

        if ($threshold === null) {
            return null;
        }

        return match ($level) {
            'sedang' => isset($threshold['good_max']) ? (float) $threshold['good_max'] : null,
            'buruk' => isset($threshold['moderate_max']) ? (float) $threshold['moderate_max'] : null,
            'berbahaya' => isset($threshold['dangerous_min']) ? (float) $threshold['dangerous_min'] : null,
            default => null,
        };
    }
}
