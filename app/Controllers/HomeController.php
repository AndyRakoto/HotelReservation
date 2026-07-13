<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ChambreModel;

class HomeController extends BaseController
{
    public function index()
    {
        $model = new ChambreModel();

        $data = [
            'title' => 'LuxeReserve - L\'Art de Vivre Exceptionnel',
            'rooms' => $model->findAll()
        ];

        return view('home/index', $data);
    }
}