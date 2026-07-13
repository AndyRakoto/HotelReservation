<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class inscription extends BaseController{
    public function inscri():string{
        return view('front/inscription');
    }
}