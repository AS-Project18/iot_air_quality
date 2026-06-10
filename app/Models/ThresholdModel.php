<?php

namespace App\Models;

use CodeIgniter\Model;

class ThresholdModel extends Model
{
    protected $table         = 'thresholds';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'parameter',
        'unit',
        'good_max',
        'moderate_max',
        'bad_max',
        'dangerous_min',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'parameter' => 'required|in_list[pm25,co,eco2,tvoc,temperature,humidity]',
        'unit'      => 'required|max_length[20]',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function getByParameter(string $parameter): array|null
    {
        return $this->where('parameter', $parameter)->first();
    }

    public function getAllIndexed(): array
    {
        $rows   = $this->findAll();
        $result = [];

        foreach ($rows as $row) {
            $result[$row['parameter']] = $row;
        }

        return $result;
    }
}
