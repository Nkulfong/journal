@extends('layouts.admin')

@section('content')
<div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
    <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight mb-4 md:mb-0">
        {{ isset($edition) ? 'Modifier le journal' : 'Ajouter un nouveau journal' }}
    </h1>
    <a href="{{ route('admin.editions.index') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-xl shadow-lg hover:bg-gray-300 transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
        <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
    </a>
</div>

<!-- Conteneur principal du formulaire avec un style de carte moderne -->
<div class="bg-white p-8 rounded-3xl shadow-2xl border border-gray-100">
    <form action="{{ isset($edition) ? route('admin.editions.update', $edition) : route('admin.editions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($edition))
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Colonne de gauche pour les champs de texte et de date -->
            <div class="space-y-6">
                {{-- Champ pour le titre --}}
                <div>
                    <label for="title" class="block text-sm font-bold text-gray-600 mb-2">Titre :</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $edition->title ?? '') }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200 placeholder-gray-400"
                           placeholder="Entrez le titre du journal">
                    @error('title')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Champ pour la date de publication --}}
                <div>
                    <label for="publication_date" class="block text-sm font-bold text-gray-600 mb-2">Date de publication :</label>
                    <input type="date" name="publication_date" id="publication_date" value="{{ old('publication_date', $edition->publication_date ?? '') }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200">
                    @error('publication_date')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Champ pour le prix --}}
                <div>
                    <label for="price" class="block text-sm font-bold text-gray-600 mb-2">Prix :</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500">F CFA</span>
                        </div>
                        <input type="number" name="price" id="price" value="{{ old('price', $edition->price ?? '0.00') }}" step="0.01" min="0"
                               class="w-full pl-16 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200">
                    </div>
                    @error('price')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Champ pour le lien Heyzine Public --}}
                <div>
                    <label for="heyzine_public_link" class="block text-sm font-bold text-gray-600 mb-2">Lien Heyzine Public (extrait) :</label>
                    <input type="url" name="heyzine_public_link" id="heyzine_public_link" value="{{ old('heyzine_public_link', $edition->heyzine_public_link ?? '') }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200 placeholder-gray-400"
                           placeholder="Ex : https://heyzine.com/flipbook/abcdefgh">
                    @error('heyzine_public_link')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Champ pour le lien Heyzine Privé --}}
                <div>
                    <label for="heyzine_private_link" class="block text-sm font-bold text-gray-600 mb-2">Lien Heyzine Privé (complet) :</label>
                    <input type="url" name="heyzine_private_link" id="heyzine_private_link" value="{{ old('heyzine_private_link', $edition->heyzine_private_link ?? '') }}"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200 placeholder-gray-400"
                           placeholder="Ex : https://heyzine.com/flipbook/ijklmnop">
                    @error('heyzine_private_link')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Colonne de droite pour la description et les images -->
            <div class="space-y-6">
                {{-- Champ pour la description --}}
                <div>
                    <label for="description" class="block text-sm font-bold text-gray-600 mb-2">Description :</label>
                    <textarea name="description" id="description" rows="5"
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200 placeholder-gray-400"
                              placeholder="Décrivez brièvement le contenu de ce journal">{{ old('description', $edition->description ?? '') }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Champ pour la miniature --}}
                <div>
                    <label for="thumbnail" class="block text-sm font-bold text-gray-600 mb-2">Miniature du journal :</label>
                    <input type="file" name="thumbnail" id="thumbnail"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    @error('thumbnail')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                    @if(isset($edition) && $edition->thumbnail_path)
                        <div class="mt-4 p-2 bg-gray-50 rounded-xl shadow-inner">
                            <h4 class="text-xs font-semibold text-gray-400 mb-2">Miniature actuelle</h4>
                            <img src="{{ asset('storage/' . $edition->thumbnail_path) }}" alt="Miniature actuelle" class="w-48 h-auto rounded-lg shadow-md">
                        </div>
                    @endif
                </div>

                {{-- Champ pour la couverture --}}
                <div>
                    <label for="cover" class="block text-sm font-bold text-gray-600 mb-2">Image de couverture :</label>
                    <input type="file" name="cover" id="cover"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    @error('cover')
                        <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                    @if(isset($edition) && $edition->cover_path)
                        <div class="mt-4 p-2 bg-gray-50 rounded-xl shadow-inner">
                            <h4 class="text-xs font-semibold text-gray-400 mb-2">Couverture actuelle</h4>
                            <img src="{{ asset('storage/' . $edition->cover_path) }}" alt="Couverture actuelle" class="w-full h-auto rounded-lg shadow-md">
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-10 flex justify-end">
            <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-10 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 font-bold shadow-lg transform hover:scale-105">
                {{ isset($edition) ? 'Mettre à jour le journal' : 'Créer le journal' }}
            </button>
        </div>
    </form>
</div>
@endsection
