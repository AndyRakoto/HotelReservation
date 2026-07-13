<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ChambreModel;

class RoomsController extends BaseController
{
    public function index()
    {
        $model = new \App\Models\ChambreModel();

        // On affiche TOUTES les chambres (même Occupée)
        $data['rooms'] = $model->findAll();

        return view('rooms/index', $data);
    }


    public function show($id)
    {
        $model = new \App\Models\ChambreModel();
        $room = $model->find($id);

        if (!$room) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $room['nom'] . ' - LuxeReserve',
            'room'  => $room
        ];

        return view('rooms/show', $data);
    }
}