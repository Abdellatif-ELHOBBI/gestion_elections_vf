<?php

namespace App\Http\Controllers;
use App\Models\Personnel;
use App\Models\Candidat;

use Illuminate\Http\Request;

class ajoutDePersonnelController extends Controller
{

    public function nombreDemandesEnAttente() {
        $nombreDemandes = Candidat::where('etat', 'En attente')->count();
        return $nombreDemandes;
    }


    public function show()
    {
        $nombreDemandesEnAttente = $this->nombreDemandesEnAttente(); 
        return view('ajoutDePersonnel', ['nombreDemandesEnAttente' => $nombreDemandesEnAttente]);
}
       
    
    public function store(Request $request){
        $nom = $request->nom;
        $prenom = $request->prenom;
        $ppr = $request->ppr;
        $status = $request->status;
        $sexe = $request->sexe;
        $datenaisf= $request->datenaisf;
        $email = $request->email;
        $date_rec_estbm = $request->date_rec_estbm;
        $grade = $request->grade;
        $date_rec_minis = $request->date_rec_minis;
        $dep = $request->dep;
        $diplome = $request->diplome;
        $specialite = $request->specialite;
        $echelle = $request->echelle;
        $echlon = $request->echlon;
        $etat = $request->etat;
       
       
        
        // $request->validate([
        //     'name' => 'required'
        // ]);
        Personnel::create([
            'nom' => $nom,
            'prenom' => $prenom,
            'ppr' => $ppr,
            'status' => $status,
            'sexe' => $sexe,
            'datenaisf' => $datenaisf,
            'email' => $email,
            'date_rec_estbm' => $date_rec_estbm,
            'id_grade' => $grade,
            'date_rec_minis' => $date_rec_minis,
            'id_dep' => $dep,
            'id_diplome' => $diplome,
            'id_specialite' => $specialite,
            'echelle' => $echelle,
            'echlon' =>  $echlon,
            'etat' => $etat,
        ]);
        return redirect()->route('crud');
    }
}