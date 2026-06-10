<?php

namespace App\Models;

use CodeIgniter\Model;

class DeviceModel extends Model
{
    protected $table         = 'devices';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'device_code',
        'device_name',
        'room_name',
        'api_key',
        'status',
        'last_seen',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'device_code' => 'required|max_length[50]|is_unique[devices.device_code,id,{id}]',
        'device_name' => 'required|max_length[150]',
        'api_key'     => 'required|max_length[64]',
        'status'      => 'required|in_list[online,offline]',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function findByApiKey(string $apiKey): array|null
    {
        return $this->where('api_key', $apiKey)->first();
    }

    public function findByDeviceCode(string $deviceCode): array|null
    {
        return $this->where('device_code', $deviceCode)->first();
    }

    public function updateLastSeen(int $id): void
    {
        $this->update($id, ['last_seen' => date('Y-m-d H:i:s')]);
    }
}
