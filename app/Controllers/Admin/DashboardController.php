<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ChambreModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $chambreModel = new ChambreModel();

        // Statistiques basées sur les chambres
        $totalChambres     = $chambreModel->countAll();
        $chambresDisponibles = $chambreModel->where('statut', 'Disponible')->countAllResults();
        $chambresOccupees   = $chambreModel->where('statut', 'Occupée')->countAllResults();
        $chambresNettoyage  = $chambreModel->where('statut', 'Nettoyage')->countAllResults();

        $tauxOccupation = $totalChambres > 0 
            ? round(($chambresOccupees / $totalChambres) * 100) 
            : 0;

        $data = [
            'title'               => 'Dashboard',
            'totalChambres'       => $totalChambres,
            'chambresDisponibles' => $chambresDisponibles,
            'chambresOccupees'    => $chambresOccupees,
            'chambresNettoyage'   => $chambresNettoyage,
            'tauxOccupation'      => $tauxOccupation,
        ];

        return view('admin/dashboard', $data);
    }
}