<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement pour l'édition</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 to-yellow-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-xl mx-auto bg-white rounded-3xl shadow-2xl p-8 md:p-12 transform transition-transform duration-500 hover:scale-105">
        <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900 text-center mb-6">
            Achat de l'édition
        </h1>
        <p class="text-center text-gray-600 mb-8">
            Veuillez fournir vos informations pour finaliser l'achat de cette édition.
        </p>

        {{-- La condition pour vérifier si un achat est en attente. --}}
        @if (isset($hasPendingPurchase) && $hasPendingPurchase)
            {{-- Affiche le message de validation en attente --}}
            <div class="text-center p-6 bg-yellow-50 border-2 border-yellow-400 text-yellow-800 rounded-2xl shadow-lg transition-transform duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-center mb-4">
                    <svg class="h-12 w-12 text-yellow-500 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-11a1 1 012 0v4a1 1 01-2 0V7zm1 9a1 1 000-2 1 1 0002z" clip-rule="evenodd" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold mb-4">Paiement en cours de validation</h2>
                <p class="mb-4 text-gray-700">
                    Votre paiement a bien été reçu et est en cours de validation par notre équipe.
                </p>
                <p class="text-gray-700">
                    Vous serez notifié dès que votre achat sera confirmé.
                </p>
                <p class="mt-6 text-sm text-gray-500">
                    Pour toute question, contactez notre support client sur WhatsApp.
                </p>
                <a href="https://wa.me/651803249" class="mt-4 inline-block px-8 py-3 bg-green-500 text-white font-semibold rounded-full shadow-lg hover:bg-green-600 transition-transform duration-300 ease-in-out transform hover:scale-105">
                    Contacter sur WhatsApp
                </a>
            </div>
        @else
            {{-- Affiche le formulaire de paiement si aucune demande n'est en attente. --}}
            <div class="p-6 bg-yellow-50 rounded-2xl shadow-inner border border-yellow-200">
                <form action="{{ route('editions.purchase.store', ['slug' => $edition->slug]) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- Le champ caché pour l'ID de l'édition --}}
                    <input type="hidden" name="edition_id" value="{{ $edition->id }}">

                    <div class="mb-6">
                        <label for="whatsapp_number" class="block text-sm font-semibold text-gray-700 mb-2">
                            Votre numéro WhatsApp
                        </label>
                        <input type="text" id="whatsapp_number" name="whatsapp_number" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm p-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-200" placeholder="Ex: 6XXXXXXXX" required>
                    </div>

                    <div class="mb-8">
                        <label for="payment_screenshot" class="block text-sm font-semibold text-gray-700 mb-2">
                            Preuve de paiement (capture d'écran)
                        </label>
                        <input type="file" id="payment_screenshot" name="payment_screenshot" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-100 file:text-green-700 hover:file:bg-green-200 hover:file:cursor-pointer transition duration-200" required>
                    </div>

                    <div class="flex justify-center">
                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-yellow-500 text-white py-4 px-8 rounded-full font-bold text-lg shadow-lg hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-yellow-500 focus:ring-opacity-50 transition-all duration-300 transform hover:-translate-y-1">
                            Confirmer le paiement
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

</body>
</html>
