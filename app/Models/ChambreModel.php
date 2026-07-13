<?php

namespace App\Models;

use CodeIgniter\Model;

class ChambreModel extends Model
{
    protected $table            = 'chambres';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'numero', 'nom', 'type', 'prix', 'description', 
        'superficie', 'capacite_max','statut', 'image1', 'image2', 'image3'
    ];
}