<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ChambreModel;
use App\Models\ReservationModel;

class ReservationController extends BaseController
{
public function create($chambre_id)
{
    $chambreModel = new \App\Models\ChambreModel();
    $chambre = $chambreModel->find($chambre_id);

    if (!$chambre) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    
    $reservationModel = new \App\Models\ReservationModel();
    $bookedRanges = $reservationModel
        ->where('chambre_id', $chambre_id)
        ->where('statut', 'confirmee')
        ->findAll();

    return view('reservations/create', [
        'chambre' => $chambre,
        'bookedRanges' => $bookedRanges
    ]);
}

    public function store()
    {
        if (!session()->get('estConnectee')) {
            return redirect()->to('/login');
        }

        $client_id = session()->get('client_id');
        $chambre_id = $this->request->getPost('chambre_id');
        $date_arrivee = $this->request->getPost('date_arrivee');
        $date_depart = $this->request->getPost('date_depart');
        $nombre_personnes = $this->request->getPost('nombre_personnes');

       
        $reservationModel = new \App\Models\ReservationModel();

        $overlap = $reservationModel
            ->where('chambre_id', $chambre_id)
            ->where('statut', 'confirmee')
            ->groupStart()
                ->where('date_arrivee <=', $date_depart)
                ->where('date_depart >=', $date_arrivee)
            ->groupEnd()
            ->first();

        if ($overlap) {
            return redirect()->back()->with('error', 'Ces dates sont déjà réservées. Veuillez choisir d’autres dates.');
        }

        
        $chambreModel = new \App\Models\ChambreModel();
        $chambre = $chambreModel->find($chambre_id);

        if (!$chambre) {
            return redirect()->back()->with('error', 'Chambre introuvable.');
        }

        $date1 = new \DateTime($date_arrivee);
        $date2 = new \DateTime($date_depart);
        $nights = $date1->diff($date2)->days;

        if ($nights <= 0) {
            return redirect()->back()->with('error', 'Dates invalides.');
        }

        $prix_total = $chambre['prix'] * $nights;

        $reservationModel->insert([
            'client_id'        => $client_id,
            'chambre_id'       => $chambre_id,
            'date_arrivee'     => $date_arrivee,
            'date_depart'      => $date_depart,
            'nombre_personnes' => $nombre_personnes,
            'prix_total'       => $prix_total,
            'statut'           => 'en_attente'
        ]);

        return redirect()->to('/mon-compte')->with('success', 'Réservation effectuée. En attente de confirmation.');
    }

    public function cancel($id)
    {
        if (!session()->get('estConnectee')) {
            return redirect()->to('/login');
        }

        $client_id = session()->get('client_id');
        $model = new ReservationModel();

        $reservation = $model->find($id);

        if ($reservation && $reservation['client_id'] == $client_id && $reservation['statut'] == 'en_attente') {
            $model->update($id, ['statut' => 'annulee']);
            return redirect()->to('/mon-compte')->with('success', 'Réservation annulée. Vous serez remboursé à 75 % (pénalité 25 %).');
        }

        return redirect()->to('/mon-compte')->with('error', 'Impossible d’annuler cette réservation.');
    }
}