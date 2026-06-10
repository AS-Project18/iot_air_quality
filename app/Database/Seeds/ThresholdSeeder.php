<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ThresholdSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        /*
         * 1 baris per parameter. Kolom *_max adalah batas atas level tersebut.
         * Nilai > bad_max otomatis masuk level berbahaya (dangerous_min = bad_max + delta).
         *
         * Referensi:
         * PM2.5 : ISPU Indonesia (µg/m³)
         * CO     : WHO / OSHA (ppm)
         * eCO2   : ASHRAE 62.1 (ppm)
         * TVOC   : WHO / ECA (ppb)
         * Suhu   : SNI kenyamanan termal (°C)
         * Kelembaban : SNI kenyamanan (%)
         */
        $thresholds = [
            [
                'parameter'     => 'pm25',
                'unit'          => 'µg/m³',
                'good_max'      => 15.4,
                'moderate_max'  => 35.4,
                'bad_max'       => 55.4,
                'dangerous_min' => 55.5,
            ],
            [
                'parameter'     => 'co',
                'unit'          => 'ppm',
                'good_max'      => 4.4,
                'moderate_max'  => 9.4,
                'bad_max'       => 12.4,
                'dangerous_min' => 12.5,
            ],
            [
                'parameter'     => 'eco2',
                'unit'          => 'ppm',
                'good_max'      => 800,
                'moderate_max'  => 1000,
                'bad_max'       => 1500,
                'dangerous_min' => 1501,
            ],
            [
                'parameter'     => 'tvoc',
                'unit'          => 'ppb',
                'good_max'      => 220,
                'moderate_max'  => 660,
                'bad_max'       => 2200,
                'dangerous_min' => 2201,
            ],
            [
                'parameter'     => 'temperature',
                'unit'          => '°C',
                'good_max'      => 26.0,
                'moderate_max'  => 30.0,
                'bad_max'       => 35.0,
                'dangerous_min' => 35.1,
            ],
            [
                'parameter'     => 'humidity',
                'unit'          => '%',
                'good_max'      => 60.0,
                'moderate_max'  => 70.0,
                'bad_max'       => 80.0,
                'dangerous_min' => 80.1,
            ],
        ];

        foreach ($thresholds as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }

        $this->db->table('thresholds')->insertBatch($thresholds);
    }
}
