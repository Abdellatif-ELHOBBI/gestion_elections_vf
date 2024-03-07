<?php
namespace App\Http\Controllers;
use App\Models\Personnel;
use App\Models\Candidat;
use Illuminate\Http\Request;

class administrationController extends Controller
{

    public function nombreDemandesEnAttente() {
        $nombreDemandes = Candidat::where('etat', 'En attente')->count();
        return $nombreDemandes;
    }

    public function showAll(){
    $datas = Personnel::paginate(10);
    $nombreDemandesEnAttente = $this->nombreDemandesEnAttente(); 
    return view('administration', ['datas' => $datas, 'nombreDemandesEnAttente' => $nombreDemandesEnAttente]);
}
   
    public function deleteData($id) {
        $cand = Candidat::where('id_personnel', $id)->first();
        $pers = Personnel::find($id);
        if (!$pers && !$cand) {
            return redirect()->back()->with('error', 'Données introuvables.');
        }
        $cand->delete();
        $pers->delete();
        return redirect()->back()->with('success', 'Données supprimées avec succès.');
    }

    // public function updateData(Request $request, $id) {
    //     dd($request->user_id);
        
    //     $data = Personnel::find($id);
    //     if (!$data) {
    //         return redirect()->back()->with('error', 'Données introuvables.');
    //     }
    
      
    //     $data->nom = $request->input('nom');
    //     $data->prenom = $request->input('prenom');
    //     $data->ppr = $request->input('ppr');
    //     $data->sexe = $request->input('sexe'); 
    //     $data->datenaisf = $request->input('datenaisf');
    //     $data->email = $request->input('email');
    //     $data->date_rec_estbm = $request->input('date_rec_estbm');
    //     $data->echelle = $request->input('echelle');
    
    //     $data->save();
    //     return redirect()->back()->with('success', 'Données mises à jour avec succès.');
    // }
    
    public function edit($id)
    {
        $user = Personnel::find($id);
        return view('test', compact('user'));
    }

    public function update(Request $request, $id)
    {
        // Retrieve the user by ID
        $user = Personnel::findOrFail($id);

        // Update user's information with the data from the request
        $user->nom = $request->input('nom');
        $user->prenom = $request->input('prenom');
        $user->ppr = $request->input('ppr');
        $user->sexe = $request->input('sexe');
        $user->datenaisf = $request->input('date_naissance');
        $user->email = $request->input('email');
        $user->date_rec_estbm = $request->input('date_recrutement_estbm');
        $user->id_grade = $request->input('grade');
        $user->date_rec_minis = $request->input('date_recrutement_minister');
        $user->id_dep = $request->input('departement');
        $user->id_diplome = $request->input('diplome');
        $user->id_specialite = $request->input('specialite');

        // Save the updated user
        $user->save();

        // Redirect back or wherever you want after the update
        return redirect()->back()->with('success', 'User updated successfully');
    }

    // public function destroy($id)
    // {
    //     $user = Personnel::find($id);
    //     $user->delete();
        
    //     return redirect()->back()->with('success', 'User deleted successfully');
    // }

    
    
    
}