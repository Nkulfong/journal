<!--{{---->
<!--    Composant de carte pour afficher une édition de manière attrayante.-->
<!--    @props(['edition'])-->
<!----}}-->
<!--<div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-shadow duration-300 transform hover:-translate-y-1 overflow-hidden group">-->
<!--    <a href="{{ route('editions.show', $edition->slug) }}" class="block">-->
<!--        {{-- Vérifie si le chemin de l'image existe et affiche la couverture --}}-->
<!--        @if ($edition->cover_path)-->
<!--            <img src="{{ asset('covers/' . basename($edition->cover_path)) }}" alt="Couverture de {{ $edition->title }}"-->
<!--                 class="w-full h-72 object-cover object-center transition-transform duration-300 group-hover:scale-105">-->
<!--        @else-->
<!--            {{-- Image de remplacement si le chemin est manquant --}}-->
<!--            <img src="https://placehold.co/600x700/D1D5DB/1F2937?text=Image+manquante" alt="Image de remplacement"-->
<!--                 class="w-full h-72 object-cover">-->
<!--        @endif-->
<!--    </a>-->
<!--    <div class="p-6">-->
<!--        <div class="bg-green-100 px-4 py-2 rounded-full mb-4">-->
<!--            <h2 class="text-xl font-bold text-green-800 truncate text-center" title="{{ $edition->title }}">-->
<!--                {{ $edition->title }}-->
<!--            </h2>-->
<!--        </div>-->

<!--        <div class="mt-4 flex items-center justify-between text-sm text-gray-500">-->
<!--            @if ($edition->publication_date)-->
<!--                <span class="flex items-center">-->
<!--                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-400" viewBox="0 0 20 20" fill="currentColor">-->
<!--                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />-->
<!--                    </svg>-->
<!--                    {{ \Carbon\Carbon::parse($edition->publication_date)->locale('fr')->isoFormat('DD MMMM YYYY') }}-->
<!--                </span>-->
<!--            @endif-->
<!--            <span class="font-bold text-green-700 bg-green-50 rounded-full px-3 py-1">-->
<!--                {{ number_format($edition->price, 2) }} F CFA-->
<!--            </span>-->
<!--        </div>-->

<!--        <div class="mt-6">-->
<!--            <a href="{{ route('editions.show', $edition->slug) }}" class="inline-block w-full text-center bg-green-600 text-white font-semibold px-6 py-3 rounded-full hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-300">-->
<!--                Voir l'édition-->
<!--            </a>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->


{{--
    Composant de carte amélioré pour afficher une édition de manière plus attrayante.
    @props(['edition'])
--}}
<div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 overflow-hidden group">
    <a href="{{ route('editions.show', $edition->slug) }}" class="block">
        {{-- Vérifie si le chemin de l'image existe et affiche la couverture avec un effet de survol --}}
        @if ($edition->cover_path)
            <img src="{{ asset('covers/' . basename($edition->cover_path)) }}" alt="Couverture de {{ $edition->title }}"
                 class="w-full h-80 object-cover object-center transition-transform duration-500 group-hover:scale-110">
        @else
            {{-- Image de remplacement avec un style plus élégant --}}
            <img src="https://placehold.co/600x700/6B7280/F3F4F6?text=Image+manquante" alt="Image de remplacement"
                 class="w-full h-80 object-cover object-center animate-pulse">
        @endif
    </a>
    <div class="p-6">
        <div class="bg-gradient-to-r from-green-50 to-green-100 px-4 py-2 rounded-full mb-4 shadow-sm">
            <h2 class="text-xl font-extrabold text-green-800 truncate text-center" title="{{ $edition->title }}">
                {{ $edition->title }}
            </h2>
        </div>

        <div class="mt-4 flex items-center justify-between text-sm text-gray-500">
            @if ($edition->publication_date)
                <span class="flex items-center text-gray-600 font-medium">
                    <span class="mr-2 text-xl">🗓️</span>
                    {{ \Carbon\Carbon::parse($edition->publication_date)->locale('fr')->isoFormat('DD MMMM YYYY') }}
                </span>
            @endif
            <span class="font-bold text-green-700 bg-green-50 rounded-full px-3 py-1 shadow-inner">
                {{ number_format($edition->price, 2) }} F CFA
            </span>
        </div>

        <div class="mt-6">
            <a href="{{ route('editions.show', $edition->slug) }}" class="inline-block w-full text-center bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold px-6 py-3 rounded-full hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-300 transform hover:scale-105 shadow-md">
                Voir l'édition
            </a>
        </div>
    </div>
</div>

