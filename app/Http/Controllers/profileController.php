<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class profileController extends Controller
{
    public function index(){
        $pers = session('pers');
        return view('profile',  ['pers' => $pers]);
    // // Récupérer les données de l'utilisateur depuis la session
    // $pers = session('pers');
    // // Faire quelque chose avec les données de l'utilisateur
     }
}
