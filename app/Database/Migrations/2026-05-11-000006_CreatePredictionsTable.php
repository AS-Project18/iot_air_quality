<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePredictionsTable extends Migration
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
            'predicted_pm25' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'predicted_co' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'predicted_eco2' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'predicted_tvoc' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'predicted_temperature' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'predicted_humidity' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'predicted_status' => [
                'type'       => 'ENUM',
                'constraint' => ['baik', 'sedang', 'buruk', 'berbahaya'],
                'null'       => true,
            ],
            'prediction_minutes' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'confidence_score' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'trend_direction' => [
                'type'       => 'ENUM',
                'constraint' => ['naik', 'turun', 'stabil'],
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('device_id', 'devices', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('predictions');
    }

    public function down()
    {
        $this->forge->dropTable('predictions');
    }
}
