<x-app-layout>
    @section('title', 'Mon Tableau de Bord')

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-2xl transition-all duration-300">

                <!-- Section En-tête : Titre et profil utilisateur -->
                <div class="flex flex-col md:flex-row justify-between items-center mb-10 pb-6 border-b border-gray-200 dark:border-gray-700">
                    <h1 class="text-4xl font-extrabold text-gray-800 dark:text-white flex items-center gap-4 mb-4 md:mb-0">
                        <!-- Icône de tableau de bord -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        Mon Tableau de Bord
                    </h1>

                    <!-- Profil utilisateur avec lien vers l'édition -->
                    <a href="{{ route('profile.edit') }}" class="relative block w-16 h-16 overflow-hidden rounded-full group ring-2 ring-gray-300 hover:ring-indigo-500 dark:ring-gray-600 dark:hover:ring-indigo-500 transition-all duration-300 transform hover:scale-105" title="Modifier le profil">
                        <!-- Image de profil ou placeholder -->
                        @if(Auth::user()->profile_photo_path)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Photo de profil de {{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @else
                            <img src="https://placehold.co/64x64/cbd5e1/4a5568?text={{ substr(Auth::user()->name, 0, 1) }}" alt="Avatar de {{ Auth::user()->name }}" class="w-full h-full object-cover">
                        @endif

                        <!-- Icône de crayon pour la modification -->
                        <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </div>
                    </a>
                </div>

                <!-- Message de bienvenue -->
                <p class="text-xl text-gray-600 dark:text-gray-300 mb-8 font-light">
                    Bonjour <span class="font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}</span>, voici la liste des journaux que vous avez achetés.
                </p>

                <!-- Condition si aucune édition n'a été achetée -->
                @if ($purchases->isEmpty())
                    <div class="bg-indigo-50 dark:bg-indigo-950 p-8 rounded-2xl text-center text-gray-500 dark:text-gray-400 border border-dashed border-indigo-200 dark:border-indigo-800">
                        <p class="text-lg">
                            Vous n'avez pas encore acheté de journaux.
                            <a href="{{ route('editions.index') }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold underline transition-colors">
                                Découvrez nos éditions.
                            </a>
                        </p>
                    </div>
                @else
                    <!-- Grille des éditions achetées -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                        @foreach ($purchases as $purchase)
                            <!-- Carte de chaque édition -->
                            <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 group">
                                <!-- Badge de statut (s'il est disponible) -->
                                @if (isset($purchase->payment_status))
                                    @if ($purchase->payment_status === 'paid')
                                        <span class="absolute top-4 right-4 z-10 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100 shadow-md">
                                            <i class="fas fa-check-circle mr-1"></i> Validé
                                        </span>
                                    @elseif ($purchase->payment_status === 'pending')
                                        <span class="absolute top-4 right-4 z-10 inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100 shadow-md">
                                            <i class="fas fa-hourglass-half mr-1"></i> En attente
                                        </span>
                                    @endif
                                @endif

                                <div class="overflow-hidden rounded-t-2xl">
                                    @if ($purchase->edition->thumbnail_path)
                                        <img src="{{ asset('/' . $purchase->edition->thumbnail_path) }}" alt="{{ $purchase->edition->title }}" class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-110">
                                    @else
                                        <div class="bg-gray-200 dark:bg-gray-700 h-56 flex items-center justify-center text-gray-500 dark:text-gray-400">
                                            Pas de miniature
                                        </div>
                                    @endif
                                </div>
                                <div class="p-6">
                                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-2">{{ $purchase->edition->title }}</h2>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                        Publié le : {{ \Carbon\Carbon::parse($purchase->edition->publication_date)->format('d F Y') }}
                                    </p>

                                    <!-- Bouton "Lire le journal" -->
                                    <a href="{{ route('editions.show', $purchase->edition->slug) }}" class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 font-semibold text-white bg-gradient-to-r from-indigo-500 to-blue-600 rounded-lg shadow-lg hover:from-indigo-600 hover:to-blue-700 transition-all duration-300 transform hover:scale-105">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.467 9.5 5 7.967 5c-1.47 0-2.83 0.467-3.967 1.253M12 6.253C13.168 5.467 14.5 5 16.033 5c1.47 0 2.83 0.467 3.967 1.253M12 6.253v13m0-13C10.832 5.467 9.5 5 7.967 5c-1.47 0-2.83 0.467-3.967 1.253M12 6.253C13.168 5.467 14.5 5 16.033 5c1.47 0 2.83 0.467 3.967 1.253" />
                                        </svg>
                                        Lire le journal
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
