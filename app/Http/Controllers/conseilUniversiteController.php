<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class conseilUniversiteController extends Controller
{
    public function showConseilU(){
        $pers = session('pers');
        return view('conseilUniversite',  ['pers' => $pers]);
    }
}
