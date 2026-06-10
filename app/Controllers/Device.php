<?php

namespace App\Controllers;

class Device extends BaseController
{
    public function index()
    {
        return view('devices/index', [
            'pageTitle' => 'Status Perangkat',
        ]);
    }
}
