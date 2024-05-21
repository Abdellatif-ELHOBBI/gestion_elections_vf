<?php
namespace App\Http\Controllers;
use App\Models\Personnel;
use App\Models\Candidat;
use Illuminate\Http\Request;
class ajoutDePersonnelController extends Controller
{
    public function nombreDemandesEnAttente() {
        $nombreDemandes = Candidat::where('etat', 'En_attente')->count();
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
       
       
        
        $request->validate([
            'nom' => 'required|max:7',
            'prenom' => 'required',
            'ppr' => 'required',
            'status' => 'required',
            'sexe' => 'required',
            'datenaisf' => 'required',
            'email' => 'required|email',
            'date_rec_estbm' => 'required',
            'id_grade' => 'required',
            'date_rec_minis' => 'required',
            'id_dep' => 'required',
            'id_diplome' => 'required',
            'id_specialite' => 'required',
            'echelle' => 'required',
            'echlon' => 'required',
            'etat' => 'required',
        ],[
            'nom.required' => 'Ce champ est obligatoire.',
            'nom.max' => 'Le champ nom ne doit pas dépasser 7 caractères.',
            'ppr.required' => 'Ce champ est obligatoire.',
            'status.required' => 'Ce champ est obligatoire.',
            'sexe.required' => 'Ce champ est obligatoire.',
            'datenaisf.required' => 'Ce champ est obligatoire.',
            'date_rec_estbm.required' => 'Ce champ est obligatoire.',
            'id_grade.required' => 'Ce champ est obligatoire.',
            'date_rec_minis.required' => 'Ce champ est obligatoire.',
            'id_dep.required' => 'Ce champ est obligatoire.',
            'id_diplome.required' => 'Ce champ est obligatoire.',
            'id_specialite.required' => 'Ce champ est obligatoire.',
            'echelle.required' => 'Ce champ est obligatoire.',
            'echlon.required' => 'Ce champ est obligatoire.',
            'etat.required' => 'Ce champ est obligatoire.',
            'email.email' => 'Le champ email doit être une adresse email valide.',
            // 'message.required' => 'Le champ message est obligatoire.',
            // 'message.max' => 'Le champ message ne doit pas dépasser 255 caractères.',
        ]);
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
        return redirect()->route('store');
    }
}