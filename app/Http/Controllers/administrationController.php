<?php
namespace App\Http\Controllers;
use App\Models\Personnel;
use App\Models\Candidat;
use Illuminate\Http\Request;

class administrationController extends Controller
{

    public function nombreDemandesEnAttente() {
        $nombreDemandes = Candidat::count();   
        // where('condition')
        return $nombreDemandes;
    }

    public function showAll(){
    $datas = Personnel::paginate(10);
    $nombreDemandesEnAttente = $this->nombreDemandesEnAttente(); // Call the method to get the count
    return view('administration', ['datas' => $datas, 'nombreDemandesEnAttente' => $nombreDemandesEnAttente]);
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
        Log::info('User ID being processed: ' . $id);
        $data = Personnel::find($id);
        if (!$data) {
            return redirect()->back()->with('error', 'Données introuvables.');
        }
    
        $data->nom = $request->input('nom');
        $data->prenom = $request->input('prenom');
        $data->ppr = $request->input('ppr');
        $data->sexe = $request->input('sexe');
        $data->datenaisf = $request->input('datenaisf');
        $data->email = $request->input('email');
        $data->date_rec_estbm = $request->input('date_rec_estbm');
        // You have 'prenom' assigned twice. I'm assuming the second assignment should be something else.
        // I'll correct it to a different field, for example 'echelle'.
        $data->echelle = $request->input('echelle');
    
        $data->save();
        return redirect()->back()->with('success', 'Données mises à jour avec succès.');
    }
    
    
    
}