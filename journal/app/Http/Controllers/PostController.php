<?php

namespace App\Http\Controllers;

use App\Models\Post; // Assurez-vous d'importer le modèle
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Affiche un article spécifique.
     */
    public function show(string $id)
    {
        // 1. Trouver l'article par son ID.
        // La méthode `findOrFail` renvoie une erreur 404 si l'article n'existe pas.
        $post = Post::findOrFail($id);

        // 2. Transmettre l'article à la vue 'posts.show'.
        // Le premier argument est le nom de la vue, le second est la variable à passer.
        // La variable sera accessible dans la vue sous le nom `$post`.
        return view('posts.show', compact('post'));
    }
}
