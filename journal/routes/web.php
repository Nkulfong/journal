<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\PurchaseController as AdminPurchaseController;
use App\Http\Controllers\Admin\EditionController as AdminEditionController;
use App\Http\Controllers\EditionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ContactController; // Ajout de cette ligne
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseController;

/*
|--------------------------------------------------------------------------
| Routes Publiques
|--------------------------------------------------------------------------
*/

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('homepage');

// Pages des journaux (liste et détail)
Route::get('/editions', [EditionController::class, 'index'])->name('editions.index');
Route::get('/editions/{slug}', [EditionController::class, 'show'])->name('editions.show');

// Route pour afficher la page "À propos" avec le formulaire de contact
Route::get('/about', function () {
    return view('about');
})->name('about');

// Route pour gérer la soumission du formulaire de contact
Route::post('/contact', [ContactController::class, 'handleForm'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| Routes Utilisateur Authentifié
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Tableau de bord utilisateur
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes d'achat
    Route::get('/editions/{slug}/purchase', [PurchaseController::class, 'createForm'])->name('editions.purchase.create');
    Route::post('/editions/{slug}/purchase', [PurchaseController::class, 'storeProof'])->name('editions.purchase.store');

    // Cette route est accessible uniquement si l'utilisateur est connecté
    Route::get('/donnees-sensibles', function () {
        // Logique pour récupérer et afficher les données sensibles
        return view('donnees-sensibles.index');
    })->name('donnees-sensibles');
});

/*
|--------------------------------------------------------------------------
| Routes d'Administration
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    // Tableau de bord de l'administration
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Gestion des journaux (resource)
    Route::resource('editions', AdminEditionController::class);

    // Gestion des paiements
    // La route pour la liste des paiements en attente
    Route::get('/purchases', [AdminPurchaseController::class, 'index'])->name('purchases.index');

    // NOUVELLE ROUTE pour tous les paiements
    Route::get('/purchases/all', [AdminPurchaseController::class, 'showAllPurchases'])->name('purchases.all');

    // Route pour marquer un paiement comme payé (méthode PUT)
    Route::put('/purchases/{purchase}/mark-as-paid', [AdminPurchaseController::class, 'markAsPaid'])->name('purchases.markAsPaid');

    // Route pour téléverser la preuve de paiement (conserver la méthode POST)
    Route::post('/purchases/{purchase}/upload-proof', [AdminPurchaseController::class, 'uploadPaymentProof'])->name('purchases.uploadProof');

    Route::post('/paiement/valider', [PaymentController::class, 'validerPaiement'])->name('paiement.valider');
});

require __DIR__.'/auth.php';
