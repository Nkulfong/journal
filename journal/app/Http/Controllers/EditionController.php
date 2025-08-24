<?php

namespace App\Http\Controllers;

use App\Models\Edition;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EditionController extends Controller
{
    /**
     * Affiche la liste des éditions avec des options de filtre et la pagination.
     */
    public function index(Request $request)
    {
        $query = Edition::query();
        if ($request->filled('date')) {
            $query->whereDate('publication_date', $request->input('date'));
        }
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('publication_date', [$request->input('start_date'), $request->input('end_date')]);
        }
        $editions = $query->orderBy('publication_date', 'desc')->paginate(9);

        return view('editions.index', compact('editions'));
    }

    /**
     * Affiche une édition spécifique et vérifie l'accès de l'utilisateur.
     *
     * @param string $slug Le slug de l'édition.
     */
    public function show(string $slug)
    {
        $edition = Edition::where('slug', $slug)->firstOrFail();

        $hasAccess = false;
        $hasPendingPurchase = false;

        if (Auth::check()) {
            $user = Auth::user();

            $purchase = Purchase::where('user_id', $user->id)
                                ->where('edition_id', $edition->id)
                                ->first();

            if ($purchase) {
                $hasAccess = ($purchase->payment_status === Purchase::STATUS_PAID);
                $hasPendingPurchase = ($purchase->payment_status === Purchase::STATUS_PENDING);
            }
        }

        return view('editions.show', compact('edition', 'hasAccess', 'hasPendingPurchase'));
    }
}
