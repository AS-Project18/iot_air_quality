<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'device_code' => 'AQM-001',
            'device_name' => 'Air Quality Monitor 001',
            'room_name'   => 'Ruang Utama',
            'api_key'     => bin2hex(random_bytes(32)),
            'status'      => 'offline',
            'last_seen'   => null,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $this->db->table('devices')->insert($data);
    }
}
