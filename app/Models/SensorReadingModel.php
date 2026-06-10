<?php

namespace App\Models;

use CodeIgniter\Model;

class SensorReadingModel extends Model
{
    protected $table         = 'sensor_readings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'device_id',
        'pm25',
        'co',
        'eco2',
        'tvoc',
        'temperature',
        'humidity',
        'air_quality_status',
        'air_quality_score',
        'recommendation',
        'dominant_parameter',
        'created_at',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'device_id' => 'required|integer',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function getLatestByDevice(int $deviceId): array|null
    {
        return $this->where('device_id', $deviceId)
            ->orderBy('created_at', 'DESC')
            ->first();
    }

    public function getByDevicePaginated(int $deviceId, int $limit = 50): array
    {
        return $this->where('device_id', $deviceId)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    public function getByDateRange(int $deviceId, string $from, string $to): array
    {
        return $this->where('device_id', $deviceId)
            ->where('created_at >=', $from)
            ->where('created_at <=', $to)
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }

    public function getRecentForPrediction(int $deviceId, int $limit = 10): array
    {
        return $this->where('device_id', $deviceId)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }
}
