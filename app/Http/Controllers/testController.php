<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class testController extends Controller
{
    public function index(){
        // Récupérer les données de l'utilisateur depuis la session
        $pers = session('pers');
        // Faire quelque chose avec les données de l'utilisateur
        return view('test',  ['pers' => $pers]);
        }
        
}