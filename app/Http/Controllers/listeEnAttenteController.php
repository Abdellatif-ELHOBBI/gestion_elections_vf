<?php

namespace App\Http\Controllers;

use App\Models\Candidat;
use Illuminate\Http\Request;

class listeEnAttenteController extends Controller
{
    public function show()
    {
        $datas = Candidat::paginate(10);
        // dd($datas);
        return view('listeEnAttente', ['datas' => $datas]);
    }

    public function updateEtat($id, Request $request)
{
    $candidat = Candidat::findOrFail($id);
    
    // Mettez à jour l'état en fonction de la requête
    if ($request->input('action') === 'valider') {
        $candidat->update(['etat' => 'validé']);
    } elseif ($request->input('action') === 'refuser') {
        $candidat->update(['etat' => 'refusé']);
    }
    return redirect()->back()->with('success', 'User updated successfully');
    
    // Redirigez l'utilisateur ou retournez une réponse JSON en fonction de vos besoins
}
}
