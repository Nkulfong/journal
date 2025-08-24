<?php

namespace App\Http\Controllers;

use App\Models\Edition;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PurchaseController extends Controller
{
    /**
     * Affiche le formulaire d'achat pour une édition spécifique ou un message d'attente.
     *
     * @param string $slug
     * @return \Illuminate\View\View
     */
    public function createForm(string $slug)
    {
        // 1. Trouver l'édition correspondante
        $edition = Edition::where('slug', $slug)->firstOrFail();

        // 2. Vérifier si l'utilisateur a déjà une demande d'achat en attente pour cette édition
        $hasPendingPurchase = false;
        if (Auth::check()) {
            $hasPendingPurchase = Purchase::where('user_id', Auth::id())
                                         ->where('edition_id', $edition->id)
                                         ->where('payment_status', 0) // Supposant que 0 = en attente
                                         ->exists();
        }

        // 3. Passer l'édition et le statut d'attente à la vue
        return view('purchases.create', compact('edition', 'hasPendingPurchase'));
    }

    /**
     * Gère l'envoi de la preuve de paiement par l'utilisateur.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $slug
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeProof(Request $request, string $slug)
    {
        // 1. Valider les données du formulaire
        $request->validate([
            'whatsapp_number' => 'required|string|max:20',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validation du fichier
        ]);

        // 2. Trouver l'édition correspondante
        $edition = Edition::where('slug', $slug)->firstOrFail();

        // 3. Vérifier si l'utilisateur a déjà une demande d'achat en attente
        $existingPurchase = Purchase::where('user_id', Auth::id())
                                     ->where('edition_id', $edition->id)
                                     ->first();

        // Si une demande existe déjà, on la met à jour
        if ($existingPurchase) {
            $purchase = $existingPurchase;
            // Supprimer l'ancienne capture d'écran si elle existe
            if ($purchase->payment_screenshot_path) {
                // Le code de suppression est correct, il utilise le disque 'public'
                Storage::disk('public')->delete($purchase->payment_screenshot_path);
            }
        } else {
            // Sinon, on crée un nouvel achat
            $purchase = new Purchase();
            $purchase->user_id = Auth::id();
            $purchase->edition_id = $edition->id;
        }

        // 4. Télécharger la nouvelle capture d'écran
        // Le code d'upload est correct, il utilise le bon disque 'public'
        $path = $request->file('payment_screenshot')->store('proofs', 'public');

        // 5. Mettre à jour les informations de l'achat
        $purchase->whatsapp_number = $request->input('whatsapp_number');
        $purchase->payment_screenshot_path = $path;
        $purchase->payment_status = 0;
        $purchase->save();

        return redirect()->route('dashboard')->with('success', 'Votre preuve de paiement a été envoyée avec succès. Nous la validerons bientôt !');
    }
}
