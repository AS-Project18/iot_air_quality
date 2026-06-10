<?php

namespace App\Libraries;

use App\Models\DeviceModel;
use App\Models\PredictionModel;
use App\Models\SensorReadingModel;
use CodeIgniter\I18n\Time;

class PredictionService
{
    private const PREDICTION_MINUTES = 30;

    private const MAIN_PARAMETERS = ['pm25', 'co', 'eco2', 'tvoc'];

    private const ALL_PARAMETERS = ['pm25', 'co', 'eco2', 'tvoc', 'temperature', 'humidity'];

    private DeviceModel $deviceModel;
    private SensorReadingModel $sensorReadingModel;
    private PredictionModel $predictionModel;
    private AirQualityService $airQualityService;

    public function __construct()
    {
        $this->deviceModel = model(DeviceModel::class);
        $this->sensorReadingModel = model(SensorReadingModel::class);
        $this->predictionModel = model(PredictionModel::class);
        $this->airQualityService = new AirQualityService();
    }

    public function generate(?int $deviceId = null): array
    {
        $device = $this->resolveDevice($deviceId);

        if (! $device) {
            return [
                'status' => false,
                'message' => 'Perangkat tidak ditemukan untuk membuat prediksi',
                'data' => null,
            ];
        }

        $resolvedDeviceId = (int) $device['id'];

        $now = Time::now('Asia/Jakarta');
        $latestStart = $now->subMinutes(30)->toDateTimeString();
        $prevStart = $now->subMinutes(60)->toDateTimeString();
        $latestEnd = $now->toDateTimeString();
        $prevEnd = $latestStart;

        $latestStats = $this->getAveragesByRange($resolvedDeviceId, $latestStart, $latestEnd);
        $prevStats = $this->getAveragesByRange($resolvedDeviceId, $prevStart, $prevEnd);

        $latestCount = $this->getCountByRange($resolvedDeviceId, $latestStart, $latestEnd);
        $prevCount = $this->getCountByRange($resolvedDeviceId, $prevStart, $prevEnd);

        $fallback = $this->getFallbackReference($resolvedDeviceId);

        $predictedValues = [];
        $hasAnyValue = false;

        foreach (self::ALL_PARAMETERS as $parameter) {
            $latest = $this->numOrNull($latestStats[$parameter] ?? null);
            $previous = $this->numOrNull($prevStats[$parameter] ?? null);
            $fallbackValue = $this->numOrNull($fallback[$parameter] ?? null);

            if ($latest === null && $previous === null && $fallbackValue === null) {
                $predictedValues[$parameter] = 0.0;
                continue;
            }

            $hasAnyValue = true;

            if ($latest === null && $previous === null) {
                $latest = $fallbackValue;
                $previous = $fallbackValue;
            } elseif ($latest === null) {
                $latest = $previous ?? $fallbackValue;
            } elseif ($previous === null) {
                $previous = $latest;
            }

            if ($latest === null) {
                $latest = 0.0;
            }

            if ($previous === null) {
                $previous = $latest;
            }

            $delta = $latest - $previous;
            $predicted = $latest + $delta;

            if ($predicted < 0) {
                $predicted = 0;
            }

            $predictedValues[$parameter] = round((float) $predicted, 2);
        }

        if (! $hasAnyValue) {
            return [
                'status' => false,
                'message' => 'Data sensor belum tersedia untuk membuat prediksi',
                'data' => null,
            ];
        }

        $trendDirection = $this->resolveTrendDirection($latestStats, $prevStats, $fallback);
        $analysis = $this->airQualityService->analyze($predictedValues);

        $totalSamples = $latestCount + $prevCount;
        $confidence = $this->resolveConfidence($totalSamples);

        $insertPayload = [
            'device_id' => $resolvedDeviceId,
            'predicted_pm25' => $predictedValues['pm25'],
            'predicted_co' => $predictedValues['co'],
            'predicted_eco2' => $predictedValues['eco2'],
            'predicted_tvoc' => $predictedValues['tvoc'],
            'predicted_temperature' => $predictedValues['temperature'],
            'predicted_humidity' => $predictedValues['humidity'],
            'predicted_status' => $analysis['status'],
            'prediction_minutes' => self::PREDICTION_MINUTES,
            'confidence_score' => $confidence,
            'trend_direction' => $trendDirection,
            'created_at' => Time::now('Asia/Jakarta')->toDateTimeString(),
        ];

        $this->predictionModel->insert($insertPayload);
        $predictionId = $this->predictionModel->getInsertID();

        $isLimited = $latestCount < 2 || $prevCount < 2;
        $message = $isLimited
            ? 'Prediksi berhasil dibuat, namun data masih terbatas sehingga akurasi dapat berubah'
            : 'Prediksi kualitas udara 30 menit ke depan berhasil dibuat';

        return [
            'status' => true,
            'message' => $message,
            'data' => [
                'id' => (int) $predictionId,
                'device_id' => $resolvedDeviceId,
                'device_code' => $device['device_code'] ?? null,
                'device_name' => $device['device_name'] ?? null,
                'room_name' => $device['room_name'] ?? null,
                'predicted_pm25' => $insertPayload['predicted_pm25'],
                'predicted_co' => $insertPayload['predicted_co'],
                'predicted_eco2' => $insertPayload['predicted_eco2'],
                'predicted_tvoc' => $insertPayload['predicted_tvoc'],
                'predicted_temperature' => $insertPayload['predicted_temperature'],
                'predicted_humidity' => $insertPayload['predicted_humidity'],
                'predicted_status' => $insertPayload['predicted_status'],
                'prediction_minutes' => $insertPayload['prediction_minutes'],
                'confidence_score' => $insertPayload['confidence_score'],
                'trend_direction' => $insertPayload['trend_direction'],
                'limited_data' => $isLimited,
                'sample_count_latest_30m' => $latestCount,
                'sample_count_prev_30m' => $prevCount,
                'created_at' => $insertPayload['created_at'],
            ],
        ];
    }

    private function resolveDevice(?int $deviceId): ?array
    {
        if ($deviceId !== null) {
            return $this->deviceModel->find($deviceId);
        }

        return $this->deviceModel
            ->orderBy('id', 'ASC')
            ->first();
    }

    private function getAveragesByRange(int $deviceId, string $startAt, string $endAt): array
    {
        $builder = $this->sensorReadingModel
            ->builder()
            ->select([
                'AVG(pm25) AS pm25',
                'AVG(co) AS co',
                'AVG(eco2) AS eco2',
                'AVG(tvoc) AS tvoc',
                'AVG(temperature) AS temperature',
                'AVG(humidity) AS humidity',
            ])
            ->where('device_id', $deviceId)
            ->where('created_at >=', $startAt)
            ->where('created_at <=', $endAt);

        $row = $builder->get()->getFirstRow('array');

        return is_array($row) ? $row : [];
    }

    private function getCountByRange(int $deviceId, string $startAt, string $endAt): int
    {
        $count = $this->sensorReadingModel
            ->builder()
            ->where('device_id', $deviceId)
            ->where('created_at >=', $startAt)
            ->where('created_at <=', $endAt)
            ->countAllResults();

        return (int) $count;
    }

    private function getFallbackReference(int $deviceId): array
    {
        $builder = $this->sensorReadingModel
            ->builder()
            ->select([
                'AVG(pm25) AS pm25',
                'AVG(co) AS co',
                'AVG(eco2) AS eco2',
                'AVG(tvoc) AS tvoc',
                'AVG(temperature) AS temperature',
                'AVG(humidity) AS humidity',
            ])
            ->where('device_id', $deviceId)
            ->limit(1);

        $avgAll = $builder->get()->getFirstRow('array');

        $latest = $this->sensorReadingModel
            ->builder()
            ->select([
                'pm25',
                'co',
                'eco2',
                'tvoc',
                'temperature',
                'humidity',
            ])
            ->where('device_id', $deviceId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getFirstRow('array');

        $result = [];
        foreach (self::ALL_PARAMETERS as $parameter) {
            $result[$parameter] = $latest[$parameter] ?? ($avgAll[$parameter] ?? null);
        }

        return $result;
    }

    private function resolveTrendDirection(array $latestStats, array $prevStats, array $fallback): string
    {
        $scores = [];

        foreach (self::MAIN_PARAMETERS as $parameter) {
            $latest = $this->numOrNull($latestStats[$parameter] ?? null);
            $prev = $this->numOrNull($prevStats[$parameter] ?? null);
            $base = $this->numOrNull($fallback[$parameter] ?? null);

            if ($latest === null && $prev === null) {
                continue;
            }

            if ($latest === null) {
                $latest = $prev ?? $base;
            }

            if ($prev === null) {
                $prev = $latest;
            }

            if ($latest === null || $prev === null) {
                continue;
            }

            $denominator = max(abs($prev), 1.0);
            $percentDelta = (($latest - $prev) / $denominator) * 100;
            $scores[] = $percentDelta;
        }

        if ($scores === []) {
            return 'stabil';
        }

        $avgPercentDelta = array_sum($scores) / count($scores);

        if (abs($avgPercentDelta) <= 5.0) {
            return 'stabil';
        }

        return $avgPercentDelta > 0 ? 'naik' : 'turun';
    }

    private function resolveConfidence(int $totalSamples): float
    {
        if ($totalSamples <= 0) {
            return 0.0;
        }

        if ($totalSamples >= 60) {
            return 0.95;
        }

        if ($totalSamples >= 30) {
            return 0.8;
        }

        if ($totalSamples >= 12) {
            return 0.65;
        }

        if ($totalSamples >= 4) {
            return 0.45;
        }

        return 0.25;
    }

    private function numOrNull($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (! is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }
}
