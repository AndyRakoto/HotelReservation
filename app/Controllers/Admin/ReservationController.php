<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReservationModel;
use App\Models\ClientModel;
use App\Models\ChambreModel;

class ReservationController extends BaseController
{
    public function index()
    {
        $reservationModel = new ReservationModel();
        $clientModel = new ClientModel();
        $chambreModel = new ChambreModel();

        $reservations = $reservationModel->orderBy('created_at', 'DESC')->findAll();

        // Ajouter les infos du client et de la chambre
        foreach ($reservations as &$res) {
            $client = $clientModel->find($res['client_id']);
            $chambre = $chambreModel->find($res['chambre_id']);

            $res['client_nom'] = $client ? $client['email'] . ' ' : 'Client supprimé';
            $res['chambre_nom'] = $chambre ? $chambre['nom'] : 'Chambre supprimée';
        }

        $data = [
            'title' => 'Gestion des Réservations',
            'reservations' => $reservations
        ];

        return view('admin/reservations/index', $data);
    }



    // public function updateStatus($id)
    // {
    //     $reservationModel = new \App\Models\ReservationModel();
    //     $newStatus = $this->request->getPost('statut');

    //     $allowed = ['en_attente', 'confirmee', 'annulee', 'terminee'];

    //     if (in_array($newStatus, $allowed)) {
    //         $reservationModel->update($id, ['statut' => $newStatus]);
    //     }

    //     return redirect()->to('/admin/reservations')->with('success', 'Statut mis à jour.');
    // }

    public function confirm($id)
    {
        $model = new \App\Models\ReservationModel();
        $model->update($id, ['statut' => 'confirmee']);
        return redirect()->to('/admin/reservations')->with('success', 'Réservation confirmée.');
    }

    public function refuse($id)
    {
        $model = new \App\Models\ReservationModel();
        $model->update($id, ['statut' => 'annulee']);

        return redirect()->to('/admin/reservations')->with('success', 'Réservation refusée.');
    }
}