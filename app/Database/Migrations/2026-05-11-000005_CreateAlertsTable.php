<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAlertsTable extends Migration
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
            'reading_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'parameter' => [
                'type'       => 'ENUM',
                'constraint' => ['pm25', 'co', 'eco2', 'tvoc', 'temperature', 'humidity'],
            ],
            'value' => [
                'type' => 'FLOAT',
            ],
            'threshold_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
            ],
            'level' => [
                'type'       => 'ENUM',
                'constraint' => ['sedang', 'buruk', 'berbahaya'],
            ],
            'message' => [
                'type' => 'TEXT',
            ],
            'recommendation' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'is_read' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['device_id', 'created_at']);
        $this->forge->addKey('is_read');
        $this->forge->addForeignKey('device_id', 'devices', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('reading_id', 'sensor_readings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('alerts');
    }

    public function down()
    {
        $this->forge->dropTable('alerts');
    }
}
