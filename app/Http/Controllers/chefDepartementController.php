<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class chefDepartementController extends Controller
{
    public function showDepartement(){
        $pers = session('pers');
        return view('chefDepartement',  ['pers' => $pers]);
    }
}
