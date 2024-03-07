<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class conseilEtablissementController extends Controller
{
    public function showConseil(){
        $pers = session('pers');
        return view('conseilEtablissement',  ['pers' => $pers]);
    }
}
