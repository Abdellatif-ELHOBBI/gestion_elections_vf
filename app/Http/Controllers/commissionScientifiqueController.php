<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class commissionScientifiqueController extends Controller
{
    public function showCommission(){
        $pers = session('pers');
        return view('commissionScientifique',  ['pers' => $pers]);
    }
}
