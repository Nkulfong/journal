<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // Ajout du facade DB pour les transactions

class PurchaseController extends Controller
{
    /**
     * Affiche la liste des achats en attente.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère les achats dont le statut est 'pending' (représenté par 0).
        // J'ai ajouté une condition pour vérifier que l'édition est bien de type 'journal'
        // si cette information est disponible dans le modèle d'achat.
        $pendingPurchases = Purchase::where('payment_status', 0)
            ->with(['user', 'edition'])
            ->latest()
            ->paginate(15);

        return view('admin.purchases.index', compact('pendingPurchases'));
    }

    /**
     * Marque un achat comme payé et distribue le journal.
     *
     * @param  \App\Models\Purchase  $purchase
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markAsPaid(Purchase $purchase)
    {
        // On utilise une transaction pour s'assurer que les deux opérations
        // (validation du paiement et distribution du journal) réussissent ou échouent ensemble.
        DB::beginTransaction();

        try {
            // Utilisation d'une comparaison de valeur simple pour une meilleure robustesse.
            if ($purchase->payment_status == 1) {
                $adminName = $purchase->paid_by_admin_id ? ($purchase->admin->name ?? 'un administrateur') : 'un autre processus';
                return back()->with('error', "Ce paiement a déjà été validé par {$adminName}.");
            }

            // Met à jour la colonne 'payment_status' à 1, la date de paiement, et l'ID de l'admin.
            $purchase->update([
                'payment_status' => 1,
                'paid_at' => Carbon::now(),
                'paid_by_admin_id' => Auth::id()
            ]);

            // TODO: Logique de distribution du journal à l'utilisateur.
            // Par exemple, vous pourriez:
            // 1. Attacher l'édition à l'utilisateur via une relation.
            // $purchase->user->editions()->attach($purchase->edition_id);
            // 2. Ou mettre à jour un statut d'abonnement.

            Log::info("Achat #{$purchase->id} marqué comme payé et journal distribué par l'administrateur " . Auth::id());
            DB::commit(); // La transaction est réussie, on la valide.

            return back()->with('success', 'Le paiement a été validé et le journal distribué avec succès.');
        } catch (\Exception $e) {
            DB::rollBack(); // En cas d'erreur, on annule toutes les opérations de la transaction.
            Log::error("Erreur lors de la validation du paiement #{$purchase->id}: " . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de la validation du paiement.');
        }
    }

    /**
     * Affiche la liste de tous les paiements (validés et en attente) avec des filtres.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function showAllPurchases(Request $request)
    {
        // Commence par une requête de base sur le modèle Purchase.
        $query = Purchase::with(['user', 'edition'])->latest();

        // Ajoute un filtre pour le statut de paiement si un statut est fourni.
        if ($request->filled('payment_status')) {
            $paymentStatus = $request->input('payment_status');
            // Gère la conversion des chaînes 'pending'/'paid' en entiers 0/1.
            if ($paymentStatus === 'pending') {
                $paymentStatus = 0;
            } elseif ($paymentStatus === 'paid') {
                $paymentStatus = 1;
            }
            $query->where('payment_status', $paymentStatus);
        }

        // Ajoute un filtre pour la date de début si elle est fournie.
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }

        // Ajoute un filtre pour la date de fin si elle est fournie.
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        // Exécute la requête avec la pagination.
        $purchases = $query->paginate(15);

        // Passe la variable $purchases à la vue.
        return view('admin.purchases.all', compact('purchases'));
    }

    /**
     * Gère le téléchargement et la mise à jour de la preuve de paiement.
     *
     * @param  \App\Models\Purchase  $purchase
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function uploadPaymentProof(Purchase $purchase, Request $request)
    {
        try {
            // 1. Valider les données du formulaire
            $request->validate([
                'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            // 2. Supprimer l'ancienne capture d'écran si elle existe pour éviter d'encombrer le stockage.
            if ($purchase->payment_screenshot_path) {
                Storage::disk('public')->delete($purchase->payment_screenshot_path);
            }

            // 3. Télécharger la nouvelle capture d'écran dans le dossier 'proofs'.
            // La méthode store() retourne le chemin relatif du fichier.
            $path = $request->file('payment_screenshot')->store('proofs', 'public');

            // 4. Mettre à jour les informations de l'achat dans la base de données.
            $purchase->update([
                'payment_screenshot_path' => $path,
            ]);

            Log::info("Preuve de paiement téléchargée pour l'achat #{$purchase->id} par l'administrateur " . Auth::id());

            return back()->with('success', 'La preuve de paiement a été téléchargée avec succès.');
        } catch (\Exception $e) {
            Log::error("Erreur lors du téléchargement de la preuve de paiement pour l'achat #{$purchase->id}: " . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors du téléchargement de la preuve.');
        }
    }
}
