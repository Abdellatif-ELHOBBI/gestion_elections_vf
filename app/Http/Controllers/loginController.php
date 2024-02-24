<?php

namespace App\Http\Controllers;

use App\Models\administrateur;
use App\Models\Personnel;
use App\Models\professeur;
use App\Models\utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;
use function Laravel\Prompts\password;

class loginController extends Controller
{
    public function show()
    {
        return view('showLogin');
    }
    public function login(Request $request)
    {
        //$request->validate([
        //  'cin' => 'required|string|max:8', // Ajoutez vos règles spécifiques si nécessaire
        //  'n_som' => 'required|string|max:10', // Ajoutez vos règles spécifiques si nécessaire
        //]);
        $user_email = $request->email;
        $user_n_som = $request->n_som;
        $user = Personnel::where('ppr', $user_n_som)->where('email', $user_email)->first();
        $pers = Personnel::where('ppr', $user_n_som)->first();
        if ($user) {
            $emaildb = $user->email;
            $pprdb = $user->ppr;
            if ($user_email == $emaildb && $user_n_som == $pprdb) {
                $request->session()->put('pers', $pers);
                $request->session()->regenerate();
                if($pers->status == "sg"){
                    return redirect()->route('administration');
                }
                return redirect()->route('profile');//->with('pers', $pers);
                //return redirect()->route('test')->with('pers', $pers);
                // if ($user->status == 'prof') {
                // }
                // elseif($user->status == 'admin'){
                //     $request->session()->regenerate();
                //     return redirect()->route('crud');//->with('crud');
                // }
                // else {
                //     $request->session()->regenerate();
                //     return redirect()->route('welcome');
                // }
            }
        } else {
            return back()->withErrors([
                'email' => 'Votre Email ou PPR est incorrect.',
            ])->onlyInput('email');
        }
    }

    public function logout(){
        // Session::flush();
        session()->flush();
         Auth::logout();
        return to_route('login');
    }
}
