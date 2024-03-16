<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use Illuminate\Http\Request;

class etatDemandeController extends Controller
{
    public function show(){
        $pers = session('pers');
        $cand = Candidat::where('id_personnel', $pers->id);
        return view('etatDemande', ['cand' => $cand]);
    }
}
