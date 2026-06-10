<?php

namespace App\Controllers;

class Reading extends BaseController
{
    public function history()
    {
        return view('readings/history', [
            'pageTitle' => 'Histori Data Sensor',
        ]);
    }
}
