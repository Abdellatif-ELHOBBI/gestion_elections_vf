<?php
namespace App\Http\Controllers;
use App\Models\Personnel;
use Illuminate\Http\Request;

class administrationController extends Controller
{
    public function showAll(){
        $datas = Personnel::paginate(10);
        return view('administration', ['datas' => $datas]);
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
        $data->nom = $request->input('nom');
        $data->prenom = $request->input('prenom');
        $data->ppr = $request->input('ppr');
        $data->sexe = $request->input('sexe');
        $data->datenaisf = $request->input('datenaisf');
        $data->email = $request->input('email');
        $data->date_rec_estbm = $request->input('date_rec_estbm');
        $data->prenom = $request->input('prenom');
        
    
        $data->save();
        return redirect()->back()->with('success', 'Données mises à jour avec succès.');
    }
    
    
}