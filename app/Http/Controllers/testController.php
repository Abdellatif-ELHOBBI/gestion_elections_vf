<?php

namespace App\Http\Controllers;
use App\Models\Personnel;
use App\Models\Candidat;
use Illuminate\Http\Request;

class testController extends Controller
{
    public function index(){
        // Récupérer les données de l'utilisateur depuis la session
        $pers = session('pers');
        // Faire quelque chose avec les données de l'utilisateur

        $datas = Personnel::paginate(10);
    
    return view('test', ['datas' => $datas, 'pers' => $pers]);
        }
        
}