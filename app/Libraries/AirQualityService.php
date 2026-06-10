<?php

namespace App\Libraries;

use App\Models\ThresholdModel;

class AirQualityService
{
    /**
     * Urutan prioritas: parameter yang lebih depan lebih menentukan status global.
     * CO mendapat prioritas tinggi (indeks 0) karena berbahaya secara akut.
     */
    private const PRIORITY = ['co', 'pm25', 'eco2', 'tvoc'];

    /**
     * Bobot skor per level (0–100).
     */
    private const SCORE_MAP = [
        'baik'      => 100,
        'sedang'    => 70,
        'buruk'     => 35,
        'berbahaya' => 0,
    ];

    /**
     * Pesan rekomendasi per level global.
     */
    private const RECOMMENDATION = [
        'baik'      => 'Kualitas udara baik. Tidak diperlukan tindakan khusus.',
        'sedang'    => 'Kualitas udara sedang. Pastikan ventilasi ruangan cukup.',
        'buruk'     => 'Kualitas udara buruk. Buka jendela dan kurangi aktivitas di dalam ruangan.',
        'berbahaya' => 'Kualitas udara berbahaya! Segera ventilasi ruangan dan keluar jika memungkinkan.',
    ];

    private array $thresholds = [];

    public function __construct()
    {
        $model = new ThresholdModel();
        $this->thresholds = $model->getAllIndexed();
    }

    /**
     * Analisis data sensor dan kembalikan hasil kualitas udara.
     *
     * @param array $data Kunci: pm25, co, eco2, tvoc, temperature, humidity
     * @return array{status: string, score: float, dominant_parameter: string|null, recommendation: string, levels: array}
     */
    public function analyze(array $data): array
    {
        $levels = [];

        foreach ($data as $param => $value) {
            if (isset($this->thresholds[$param]) && $value !== null) {
                $levels[$param] = $this->classifyLevel($param, (float) $value);
            }
        }

        $globalStatus       = $this->determineGlobalStatus($levels);
        $dominantParameter  = $this->findDominantParameter($levels);
        $score              = $this->calculateScore($levels);

        return [
            'status'              => $globalStatus,
            'score'               => $score,
            'dominant_parameter'  => $dominantParameter,
            'recommendation'      => self::RECOMMENDATION[$globalStatus],
            'levels'              => $levels,
        ];
    }

    /**
     * Tentukan level satu parameter berdasarkan threshold dari DB.
     */
    private function classifyLevel(string $param, float $value): string
    {
        $t = $this->thresholds[$param];

        if ($value <= $t['good_max']) {
            return 'baik';
        }

        if ($value <= $t['moderate_max']) {
            return 'sedang';
        }

        if ($value <= $t['bad_max']) {
            return 'buruk';
        }

        return 'berbahaya';
    }

    /**
     * Tentukan status global berdasarkan level terburuk.
     * CO mendapat prioritas: jika CO buruk/berbahaya, status langsung mengikuti CO.
     */
    private function determineGlobalStatus(array $levels): string
    {
        // Cek CO lebih dulu (prioritas tinggi)
        if (isset($levels['co'])) {
            if (in_array($levels['co'], ['buruk', 'berbahaya'], true)) {
                return $levels['co'];
            }
        }

        // Tentukan status global dari level terburuk semua parameter
        $statusOrder = ['berbahaya', 'buruk', 'sedang', 'baik'];

        foreach ($statusOrder as $status) {
            foreach ($levels as $level) {
                if ($level === $status) {
                    return $status;
                }
            }
        }

        return 'baik';
    }

    /**
     * Temukan parameter yang paling buruk (sesuai urutan prioritas).
     */
    private function findDominantParameter(array $levels): ?string
    {
        $worst      = 'baik';
        $dominant   = null;
        $statusRank = ['baik' => 0, 'sedang' => 1, 'buruk' => 2, 'berbahaya' => 3];

        // Periksa berdasarkan urutan prioritas agar CO diutamakan
        $ordered = array_merge(
            array_intersect(self::PRIORITY, array_keys($levels)),
            array_diff(array_keys($levels), self::PRIORITY)
        );

        foreach ($ordered as $param) {
            $level = $levels[$param];
            if ($statusRank[$level] > $statusRank[$worst]) {
                $worst    = $level;
                $dominant = $param;
            }
        }

        return $dominant;
    }

    /**
     * Hitung skor rata-rata dari semua parameter yang terklasifikasi.
     */
    private function calculateScore(array $levels): float
    {
        if (empty($levels)) {
            return 0.0;
        }

        $total = 0;

        foreach ($levels as $level) {
            $total += self::SCORE_MAP[$level];
        }

        return round($total / count($levels), 1);
    }
}
