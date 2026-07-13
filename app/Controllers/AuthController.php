<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClientModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $clientModel = new ClientModel();
        $client = $clientModel->where('email', $email)->first();

        if ($client && password_verify($password, $client['password'])) {
           
            session()->set([
                'client_id'   => $client['id'],
                'client_name' => $client['prenom'] . ' ' . $client['nom'],
                'estConnectee'  => true
            ]);

            return redirect()->to('/')->with('success', 'Bienvenue ' . $client['prenom'] . ' !');
        }

        return redirect()->back()->with('error', 'Email ou mot de passe incorrect.');
    }

    public function inscrire()
    {
        return view('auth/inscription'); // On créera ce fichier après
    }

    public function attemptinscrire()
    {
        $data = [
            'nom'       => $this->request->getPost('nom'),
            'prenom'    => $this->request->getPost('prenom'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'telephone' => $this->request->getPost('telephone'),
        ];

        $clientModel = new \App\Models\ClientModel();

        
        if ($clientModel->where('email', $data['email'])->first()) {
            return redirect()->back()->with('error', 'Cet email est déjà utilisé.');
        }

        $clientModel->insert($data);

        return redirect()->to('/login')->with('success', 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function account()
    {
        if (!session()->get('estConnectee')) {
            return redirect()->to('/login');
        }

        $client_id = session()->get('client_id');

        $reservationModel = new \App\Models\ReservationModel();
        $chambreModel = new \App\Models\ChambreModel();

   
        $reservations = $reservationModel->where('client_id', $client_id)
                                 ->orderBy('statut', 'ASC')        // confirmee avant en_attente
                                 ->orderBy('created_at', 'DESC')   // les plus récentes en premier
                                 ->findAll();

     
        foreach ($reservations as &$res) {
            $chambre = $chambreModel->find($res['chambre_id']);
            $res['chambre_nom'] = $chambre ? $chambre['nom'] : 'Chambre supprimée';
            $res['chambre_type'] = $chambre ? $chambre['type'] : '';
        }

        $data = [
            'reservations' => $reservations
        ];

        return view('client/account', $data);
    }
}