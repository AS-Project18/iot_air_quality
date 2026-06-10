<?php

namespace App\Controllers;

class Prediction extends BaseController
{
    public function index()
    {
        return view('predictions/index', [
            'pageTitle' => 'Prediksi Kualitas Udara',
        ]);
    }
}
