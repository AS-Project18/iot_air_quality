<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSensorReadingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'device_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'pm25' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'co' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'eco2' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'tvoc' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'temperature' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'humidity' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'air_quality_status' => [
                'type'       => 'ENUM',
                'constraint' => ['baik', 'sedang', 'buruk', 'berbahaya'],
                'null'       => true,
            ],
            'air_quality_score' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'recommendation' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'dominant_parameter' => [
                'type'       => 'ENUM',
                'constraint' => ['pm25', 'co', 'eco2', 'tvoc', 'temperature', 'humidity'],
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('device_id', 'devices', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('sensor_readings');
    }

    public function down()
    {
        $this->forge->dropTable('sensor_readings');
    }
}
