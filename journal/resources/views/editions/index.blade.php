<x-app-layout>
    @section('title', 'Toutes les éditions')

    {{-- En-tête de la page --}}
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                Découvrez toutes nos éditions
            </h1>
            <p class="mt-4 text-xl text-gray-600">
                Parcourez notre collection et plongez dans nos publications.
            </p>
        </div>
    </div>

    {{-- Contenu principal de la page --}}
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Formulaire de filtrage --}}
            <div class="bg-white p-6 rounded-lg shadow-xl mb-12">
                <form action="{{ url()->current() }}" method="GET" class="flex flex-col md:flex-row items-center justify-center space-y-4 md:space-y-0 md:space-x-4">
                    <p class="text-base font-semibold text-gray-700">Filtrer par date :</p>
                    <div class="flex-grow">
                        <label for="start_date" class="sr-only">Date de début</label>
                        <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-full border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex-grow">
                        <label for="end_date" class="sr-only">Date de fin</label>
                        <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-full border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="w-full md:w-auto">
                        <button type="submit" class="w-full md:w-auto px-6 py-2 bg-green-600 text-white font-semibold rounded-full shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-300">
                            Filtrer
                        </button>
                    </div>
                </form>
            </div>

            @if (!$editions->isEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($editions as $edition)
                        <x-edition-card :edition="$edition" />
                    @endforeach
                </div>

                {{-- Liens de pagination --}}
                <div class="mt-8">
                    {{ $editions->links() }}
                </div>
            @else
                <p class="text-center text-xl text-gray-500 mt-8">Aucune édition n'est disponible pour le moment.</p>
            @endif
        </div>
    </div>
</x-app-layout>
