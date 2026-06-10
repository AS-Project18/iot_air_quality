<?php

namespace App\Models;

use CodeIgniter\Model;

class PredictionModel extends Model
{
    protected $table         = 'predictions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'device_id',
        'predicted_pm25',
        'predicted_co',
        'predicted_eco2',
        'predicted_tvoc',
        'predicted_temperature',
        'predicted_humidity',
        'predicted_status',
        'prediction_minutes',
        'confidence_score',
        'trend_direction',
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
            ->orderBy('prediction_time', 'DESC')
            ->first();
    }

    public function getByDevice(int $deviceId, int $limit = 20): array
    {
        return $this->where('device_id', $deviceId)
            ->orderBy('prediction_time', 'DESC')
            ->findAll($limit);
    }
}
