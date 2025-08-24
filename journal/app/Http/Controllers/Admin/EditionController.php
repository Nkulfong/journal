<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Models\Edition;
use App\Models\User;
use App\Mail\NewEditionMail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EditionController extends Controller
{
    public function index()
    {
        $editions = Edition::latest()->get();
        return view('admin.editions.index', compact('editions'));
    }

    public function create()
    {
        return view('admin.editions.create');
    }

    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'heyzine_public_link' => 'required|url',
            'heyzine_private_link' => 'required|url',
            'publication_date' => 'required|date',
            'thumbnail' => 'nullable|image|max:2048',
            'cover' => 'nullable|image|max:2048',
            'price' => 'required|numeric',
        ]);

        // Génération du slug unique
        $baseSlug = Str::slug($request->title . '-' . Carbon::parse($request->publication_date)->locale('fr')->isoFormat('DD-MMMM-YYYY'));
        $slug = $baseSlug;
        $count = 1;

        while (Edition::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . ++$count;
        }

        // Traitement de l'upload de la vignette et de la couverture
        // Le code d'upload est correct, il utilise déjà le disque 'public'.
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }
        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        // Création et enregistrement de l'édition
        $edition = new Edition();
        $edition->title = $request->title;
        $edition->description = $request->description;
        $edition->heyzine_public_link = $request->heyzine_public_link;
        $edition->heyzine_private_link = $request->heyzine_private_link;
        $edition->publication_date = $request->publication_date;
        $edition->slug = $slug;
        $edition->thumbnail_path = $thumbnailPath;
        $edition->cover_path = $coverPath;
        $edition->price = $request->price;

        $edition->save();

        // Envoi de l'e-mail de notification
        $users = User::all();
        foreach ($users as $user) {
            Mail::to($user->email)->send(new NewEditionMail($edition));
        }

        return redirect()->route('admin.editions.index')->with('success', 'Édition créée avec succès et notifications envoyées.');
    }

    public function edit(Edition $edition)
    {
        return view('admin.editions.edit', compact('edition'));
    }

    public function update(Request $request, Edition $edition)
    {
        // Validation des données du formulaire pour la mise à jour
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'heyzine_public_link' => 'nullable|url',
            'heyzine_private_link' => 'nullable|url',
            'thumbnail' => 'nullable|image|max:2048',
            'cover' => 'nullable|image|max:2048',
            'price' => 'required|numeric',
        ]);

        // Préparation des données pour la mise à jour
        $editionData = $request->except(['thumbnail', 'cover']);
        $editionData['slug'] = Str::slug($request->title);

        // Traitement de l'upload de la vignette (si une nouvelle est fournie)
        if ($request->hasFile('thumbnail')) {
            // Supprimer l'ancienne image si elle existe
            if ($edition->thumbnail_path) {
                Storage::disk('public')->delete($edition->thumbnail_path);
            }
            // Enregistrer la nouvelle image
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $editionData['thumbnail_path'] = $path;
        }

        // Traitement de l'upload de la couverture (si une nouvelle est fournie)
        if ($request->hasFile('cover')) {
            // Supprimer l'ancienne image si elle existe
            if ($edition->cover_path) {
                Storage::disk('public')->delete($edition->cover_path);
            }
            // Enregistrer la nouvelle image
            $path = $request->file('cover')->store('covers', 'public');
            $editionData['cover_path'] = $path;
        }

        $edition->update($editionData);

        return redirect()->route('admin.editions.index')->with('success', 'Journal mis à jour avec succès !');
    }

    public function destroy(Edition $edition)
    {
        if ($edition->thumbnail_path) {
            Storage::disk('public')->delete($edition->thumbnail_path);
        }
        if ($edition->cover_path) {
            Storage::disk('public')->delete($edition->cover_path);
        }

        $edition->delete();

        return redirect()->route('admin.editions.index')->with('success', 'Journal supprimé avec succès.');
    }
}
