<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Purchase;

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord de l'utilisateur avec ses éditions achetées.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        // On s'assure que l'utilisateur est authentifié.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // On récupère directement les achats de l'utilisateur
        // et on charge la relation 'edition' pour éviter les requêtes N+1.
        $purchases = $user->purchases()->with('edition')->get();

        // Retourne la vue 'dashboard.index' avec la collection d'achats.
        // Chaque élément de la collection est un objet 'Purchase'.
        return view('dashboard.index', compact('purchases'));
    }
}
