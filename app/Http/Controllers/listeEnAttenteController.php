<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use Illuminate\Http\Request;

class listeEnAttenteController extends Controller
{
    public function show()
    {
        $datas = Candidat::paginate(10);
        // dd($datas);
        return view('listeEnAttente', ['datas' => $datas]);
    }
}
