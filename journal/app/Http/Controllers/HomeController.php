<?php

namespace App\Http\Controllers;

use App\Models\Edition;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Récupérer les 3 dernières éditions
        $latestEditions = Edition::latest()->take(6)->get();

        // Retourner la vue 'welcome' en lui passant les données
        return view('welcome', ['latestEditions' => $latestEditions]);
    }
}
