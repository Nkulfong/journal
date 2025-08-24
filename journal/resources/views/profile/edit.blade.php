<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-gray-900 leading-tight dark:text-white">
            {{ __('Mon Profil') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            {{-- Carte de mise à jour des informations du profil --}}
            <div class="p-6 sm:p-10 bg-white dark:bg-gray-800 rounded-3xl shadow-xl transition-all duration-300 hover:shadow-2xl">
                <div class="max-w-xl">
                    <div class="flex items-center space-x-3 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Informations du Profil</h3>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Carte de mise à jour du mot de passe --}}
            <div class="p-6 sm:p-10 bg-white dark:bg-gray-800 rounded-3xl shadow-xl transition-all duration-300 hover:shadow-2xl">
                <div class="max-w-xl">
                    <div class="flex items-center space-x-3 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Mettre à jour le mot de passe</h3>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Carte de suppression du compte --}}
            <div class="p-6 sm:p-10 bg-white dark:bg-gray-800 rounded-3xl shadow-xl transition-all duration-300 hover:shadow-2xl border border-red-200 dark:border-red-900">
                <div class="max-w-xl">
                    <div class="flex items-center space-x-3 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.013 21H7.987a2 2 0 01-1.92-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Supprimer le compte</h3>
                    </div>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
