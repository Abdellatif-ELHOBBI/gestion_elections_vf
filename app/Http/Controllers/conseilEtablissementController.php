<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class conseilEtablissementController extends Controller
{
    public function showConseil(){
        $pers = session('pers');
        return view('conseilEtablissement',  ['pers' => $pers]);
        // // Récupérer les données de l'utilisateur depuis la session
        // $pers = session('pers');
        // // Faire quelque chose avec les données de l'utilisateur
    }
}
