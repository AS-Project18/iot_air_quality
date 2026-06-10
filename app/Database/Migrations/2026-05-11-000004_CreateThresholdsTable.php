<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateThresholdsTable extends Migration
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
            'parameter' => [
                'type'       => 'ENUM',
                'constraint' => ['pm25', 'co', 'eco2', 'tvoc', 'temperature', 'humidity'],
                'unique'     => true,
            ],
            'unit' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'good_max' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'moderate_max' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'bad_max' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'dangerous_min' => [
                'type' => 'FLOAT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('thresholds');
    }

    public function down()
    {
        $this->forge->dropTable('thresholds');
    }
}
