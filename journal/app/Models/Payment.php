<?php

namespace App\Http\Controllers;

use App\Models\Edition;
use App\Models\Payment; // <-- AJOUTEZ CETTE LIGNE !
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Assurez-vous que l'utilisateur est bien connecté.
        // Si ce n'est pas le cas, on pourrait par exemple le rediriger.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Récupérer l'utilisateur authentifié
        $user = Auth::user();

        // Récupérez les éditions achetées par l'utilisateur
        // La méthode `purchasedEditions` est une relation définie dans le modèle User.
        $purchasedEditions = $user->purchasedEditions()->get();

        // Récupérez tous les paiements de l'utilisateur authentifié.
        // La classe `Payment` est maintenant importée en haut du fichier.
        $payments = Payment::where('user_id', $user->id)->latest()->get();

        // Retournez la vue 'dashboard' en passant les variables nécessaires
        return view('dashboard', compact('purchasedEditions', 'payments'));
    }
}
