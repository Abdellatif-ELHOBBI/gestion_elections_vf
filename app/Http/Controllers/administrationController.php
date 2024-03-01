<?php
namespace App\Http\Controllers;
use App\Models\Personnel;
use App\Models\Candidat;
use Illuminate\Http\Request;

class administrationController extends Controller
{

    public function nombreDemandesEnAttente() {
        $nombreDemandes = Candidat::count();   
        
        return $nombreDemandes;
    }

    public function showAll(){
    $datas = Personnel::paginate(10);
    $nombreDemandesEnAttente = $this->nombreDemandesEnAttente(); 
    return view('test', ['datas' => $datas, 'nombreDemandesEnAttente' => $nombreDemandesEnAttente]);
}
   
   
    public function deleteData($id) {
        $data = Personnel::find($id);
        if (!$data) {
            return redirect()->back()->with('error', 'Données introuvables.');
        }
        $data->delete();
        return redirect()->back()->with('success', 'Données supprimées avec succès.');
    }

    public function updateData(Request $request, $id) {
        $data = Personnel::find($id);
        if (!$data) {
            return redirect()->back()->with('error', 'Données introuvables.');
        }
    
        // Update other fields...
        $data->nom = $request->input('nom');
        $data->prenom = $request->input('prenom');
        $data->ppr = $request->input('ppr');
        $data->sexe = $request->input('sexe'); // Make sure this line is included
        $data->datenaisf = $request->input('datenaisf');
        $data->email = $request->input('email');
        $data->date_rec_estbm = $request->input('date_rec_estbm');
        $data->echelle = $request->input('echelle');
    
        $data->save();
        return redirect()->back()->with('success', 'Données mises à jour avec succès.');
    }
    
    

    
    
    
}