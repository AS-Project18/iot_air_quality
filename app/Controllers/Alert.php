<?php

namespace App\Controllers;

class Alert extends BaseController
{
    public function index()
    {
        return view('alerts/index', [
            'pageTitle' => 'Peringatan / Alert',
        ]);
    }
}
