<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class RoomController extends BaseController
{
    public function index()
    {
        $model = new \App\Models\ChambreModel();
        $data = [
            'title' => 'Gestion des Chambres',
            'rooms' => $model ->findAll()
        ];

        return view('admin/rooms/index', $data);
    }

    public function create(){
        $data = [
            'title' => 'ajouter une chambre'
        ];

        return view('admin/rooms/create',$data);
    }

    public function store()
    {
        $chambreModel = new \App\Models\ChambreModel();

        $data = [
            'numero'        => $this->request->getPost('numero'),
            'nom'           => $this->request->getPost('nom'),
            'type'          => $this->request->getPost('type'),
            'prix'          => $this->request->getPost('prix'),
            'description'   => $this->request->getPost('description'),
            'superficie'    => $this->request->getPost('superficie'),
            'capacite_max'  => $this->request->getPost('capacite_max'),
        ];

        // Gestion des 3 images
        for ($i = 1; $i <= 3; $i++) {
            $file = $this->request->getFile('image' . $i);

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/rooms', $newName);
                $data['image' . $i] = 'uploads/rooms/' . $newName;
            }
        }

        $chambreModel->insert($data);

        return redirect()->to('/admin/rooms')->with('success', 'Chambre ajoutée avec succès !');
    }

    public function edit($id){
        $model = new \App\Models\ChambreModel();
        $chambre = $model->find($id);

        if(!$chambre){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' =>'Modifier la chambre',
            'chambre' => $chambre
        ];

        return view('admin/rooms/edit',$data);
    }

    public function update($id)
    {
        $chambreModel = new \App\Models\ChambreModel();

        $data = [
            'numero'        => $this->request->getPost('numero'),
            'nom'           => $this->request->getPost('nom'),
            'type'          => $this->request->getPost('type'),
            'prix'          => $this->request->getPost('prix'),
            'description'   => $this->request->getPost('description'),
            'superficie'    => $this->request->getPost('superficie'),
            'capacite_max'  => $this->request->getPost('capacite_max'),
            'statut'        => $this->request->getPost('statut'), 
        ];

        // Gestion des images (même code que avant)
        for ($i = 1; $i <= 3; $i++) {
            $file = $this->request->getFile('image' . $i);

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(ROOTPATH . 'public/uploads/rooms', $newName);
                $data['image' . $i] = 'uploads/rooms/' . $newName;
            }
        }

        $chambreModel->update($id, $data);

        return redirect()->to('/admin/rooms')->with('success', 'Chambre modifiée avec succès !');
    }

    public function delete($id){
        $model = new \App\Models\ChambreModel();

        $chambre = $model ->find($id);

        if($chambre){
            $model ->delete($id);
        }

        return redirect()->to('admin/rooms')->with('success', 'Chambre supprimee avec succes !');
    }
}

