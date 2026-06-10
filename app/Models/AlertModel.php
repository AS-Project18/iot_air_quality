<?php

namespace App\Models;

use CodeIgniter\Model;

class AlertModel extends Model
{
    protected $table         = 'alerts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'device_id',
        'reading_id',
        'parameter',
        'value',
        'threshold_value',
        'level',
        'message',
        'recommendation',
        'is_read',
        'created_at',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'device_id'       => 'required|integer',
        'reading_id'      => 'required|integer',
        'parameter'       => 'required|in_list[pm25,co,eco2,tvoc,temperature,humidity]',
        'value'           => 'required|numeric',
        'threshold_value' => 'permit_empty|numeric',
        'level'           => 'required|in_list[sedang,buruk,berbahaya]',
        'message'         => 'required',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function getUnread(int $limit = 20): array
    {
        return $this->where('is_read', 0)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    public function markAsRead(int $id): void
    {
        $this->update($id, ['is_read' => 1]);
    }

    public function markAllAsRead(): void
    {
        $this->where('is_read', 0)->set('is_read', 1)->update();
    }

    public function getByDevice(int $deviceId, int $limit = 50): array
    {
        return $this->where('device_id', $deviceId)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }
}
