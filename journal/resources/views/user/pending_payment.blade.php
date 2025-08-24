<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paiement en attente de validation</title>
    <!-- On utilise directement le CDN pour Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-xl max-w-lg w-full text-center">
        <!-- Icône de chargement ou de validation en cours -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-yellow-500 mx-auto mb-6 animate-pulse" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"></path>
            <path d="M12 8v4l3 3"></path>
            <path d="M12 12v4"></path>
            <path d="M12 12H9"></path>
            <path d="M12 12h3"></path>
        </svg>

        <h1 class="text-3xl font-bold mb-4 text-gray-800">Validation de votre paiement en attente</h1>
        <p class="text-gray-600 mb-6">
            Merci pour votre achat ! Nous avons bien reçu votre preuve de paiement.
            Un administrateur va la vérifier sous peu.
        </p>

        <!-- Affichage des détails de l'achat en cours de validation -->
        @if (isset($purchase) && $purchase->payment_status === 'pending')
            <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 p-4 rounded-lg mb-6 text-left">
                <p class="font-semibold">Détails de la transaction :</p>
                <ul class="mt-2 list-disc list-inside space-y-1 text-sm">
                    <li>
                        <strong>Journal acheté :</strong> <span class="text-gray-700">{{ $purchase->edition->title }}</span>
                    </li>
                    <li>
                        <strong>Statut :</strong> <span class="text-yellow-600 font-medium">En attente</span>
                    </li>
                    <li>
                        <strong>Soumis le :</strong> <span class="text-gray-700">{{ $purchase->created_at->format('d/m/Y à H:i') }}</span>
                    </li>
                    @if ($purchase->payment_screenshot_path)
                    <li>
                        <strong>Preuve de paiement :</strong>
                        <a href="{{ asset('storage/' . $purchase->payment_screenshot_path) }}" target="_blank" class="text-blue-600 hover:underline ml-1">
                            Voir la capture d'écran
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        @else
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6">
                <p class="font-semibold">Erreur :</p>
                <p class="text-sm">Impossible de trouver les détails de l'achat ou le statut n'est pas "en attente".</p>
            </div>
        @endif

        <p class="text-gray-500 text-sm mt-8">
            Une fois le paiement validé, vous aurez un accès complet au contenu.
            Vous n'avez rien d'autre à faire pour le moment.
        </p>

        <!-- Nouveau bouton pour retourner à la liste des journaux -->
        <a href="{{ route('editions.index') }}" class="mt-6 inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
            <i class="fas fa-arrow-left mr-2"></i>
            Retourner à la liste des journaux
        </a>

    </div>
</body>
</html>
