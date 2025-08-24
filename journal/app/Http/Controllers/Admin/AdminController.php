<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Edition;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $purchasesQuery = Purchase::whereNotNull('paid_at')
            ->join('editions', 'purchases.edition_id', '=', 'editions.id');

        if ($startDate) {
            $purchasesQuery->whereDate('purchases.paid_at', '>=', $startDate);
        }
        if ($endDate) {
            $purchasesQuery->whereDate('purchases.paid_at', '<=', $endDate);
        }

        $totalEarnings = $purchasesQuery->sum('editions.price');

        $totalEditions = Edition::count();
        $totalPurchases = Purchase::count();
        $totalPending = Purchase::whereNull('paid_at')->count();
        $totalUsers = User::count();

        $latestPurchases = Purchase::latest()->with('user', 'edition')->take(5)->get();
        $latestEditions = Edition::latest()->take(5)->get();

        $userRegistrations = User::select(
            DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
            DB::raw('count(*) as count')
        )
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Ajout de la relation 'purchases' pour charger les données associées
        $users = User::withCount('purchasedEditions')
                     ->with('purchases')
                     ->get();

        return view('admin.dashboard', compact(
            'totalEditions',
            'totalPurchases',
            'totalPending',
            'totalUsers',
            'totalEarnings',
            'latestPurchases',
            'latestEditions',
            'userRegistrations',
            'users',
            'startDate',
            'endDate'
        ));
    }
}
