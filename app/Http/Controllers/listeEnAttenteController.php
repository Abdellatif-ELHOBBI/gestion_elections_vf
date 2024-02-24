<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class listeEnAttenteController extends Controller
{
    public function show()
    {
        return view('listeEnAttente');
    }
}
