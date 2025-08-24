<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php $__env->startSection('title', 'À Propos - Notre Histoire'); ?>

    <style>
        /* Utilisation de polices Google Fonts pour un look moderne */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Définition des animations personnalisées */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Application des animations aux classes */
        .animate-fade-in-down { animation: fadeInDown 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; }
        .animate-fade-in-up { animation: fadeInUp 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.5s forwards; }
        .animate-slide-in-left { animation: slideInLeft 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; }
        .animate-slide-in-right { animation: slideInRight 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.3s forwards; }
        .animate-fade-in { animation: fadeIn 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards; }
        .animate-fade-in-delay-1 { animation: fadeIn 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.2s forwards; }
        .animate-fade-in-delay-2 { animation: fadeIn 1s cubic-bezier(0.25, 0.46, 0.45, 0.94) 0.4s forwards; }
    </style>

    <!-- Section Héro -->
    <div class="relative bg-gray-900 text-white py-24 sm:py-32 rounded-b-3xl overflow-hidden shadow-2xl -mt-16">
        <div class="absolute inset-0">
            <img src="https://placehold.co/1920x1080/0d9488/ffffff?text=Arrière-plan+Notre+Histoire" alt="Arrière-plan abstrait" class="w-full h-full object-cover opacity-30">
        </div>
        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight mb-4 animate-fade-in-down">
                Notre Histoire
            </h1>
            <p class="text-xl sm:text-2xl max-w-2xl mx-auto opacity-90 animate-fade-in-up">
                Découvrez qui nous sommes, notre mission et les valeurs qui animent notre travail au quotidien.
            </p>
        </div>
    </div>

    <!-- Le contenu principal de la page dans le conteneur centré -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Section Mission et Valeurs -->
            <div class="py-20">
                <div class="lg:flex lg:items-center lg:gap-16">
                    <!-- Contenu de la mission et des valeurs -->
                    <div class="lg:w-1/2 mb-12 lg:mb-0 animate-slide-in-left">
                        <h2 class="text-4xl sm:text-5xl font-extrabold text-gray-900 dark:text-white mb-6">
                            Notre Mission et Nos Valeurs
                        </h2>
                        <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed mb-8">
                            Notre mission est de fournir des informations précises et pertinentes à nos lecteurs. Nous croyons fermement en l'importance d'un journalisme de qualité, libre et indépendant pour éclairer le débat public et renforcer la démocratie. Nous nous engageons à respecter les normes les plus élevées d'intégrité et d'éthique.
                        </p>

                        <!-- Grille de cartes pour les valeurs -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Carte de valeur : Intégrité -->
                            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 transition-all duration-300 hover:shadow-2xl hover:border-emerald-500 transform hover:-translate-y-2">
                                <div class="flex items-center mb-4">
                                    <!-- Icône personnalisée pour l'intégrité -->
                                    <svg class="w-10 h-10 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944c-2.827-.92-5.45-.487-7.227 1.637C3.125 6.647 3 9.423 3 12c0 2.577.125 5.353 1.773 7.417A9.954 9.954 0 0012 21.056c2.827.92 5.45.487 7.227-1.637C20.875 17.353 21 14.577 21 12c0-2.577-.125-5.353-1.773-7.417z"></path></svg>
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white ml-4">Intégrité</h3>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Nous agissons avec honnêteté et transparence, en respectant les faits et nos lecteurs.
                                </p>
                            </div>

                            <!-- Carte de valeur : Innovation -->
                            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 transition-all duration-300 hover:shadow-2xl hover:border-emerald-500 transform hover:-translate-y-2">
                                <div class="flex items-center mb-4">
                                    <!-- Icône personnalisée pour l'innovation -->
                                    <svg class="w-10 h-10 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white ml-4">Innovation</h3>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Nous explorons de nouvelles façons de raconter des histoires et d'atteindre notre audience.
                                </p>
                            </div>

                            <!-- Carte de valeur : Communauté -->
                            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 transition-all duration-300 hover:shadow-2xl hover:border-emerald-500 transform hover:-translate-y-2">
                                <div class="flex items-center mb-4">
                                    <!-- Icône personnalisée pour la communauté -->
                                    <svg class="w-10 h-10 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h-4a2 2 0 01-2-2v-2a2 2 0 00-2-2H9a2 2 0 00-2 2v2a2 2 0 01-2 2H3m14 0c-.235 0-.47-.03-.702-.084M17 20v-9m-4 9V8m-4 11V3m-2 16h4m-8 0h4m-4 0a2 2 0 00-2 2v2a2 2 0 002 2h8a2 2 0 002-2v-2a2 2 0 00-2-2H9m-4 0v-4"></path></svg>
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white ml-4">Communauté</h3>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Nous servons nos lecteurs et leurs intérêts en construisant une communauté engagée.
                                </p>
                            </div>

                            <!-- Carte de valeur : Qualité -->
                            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 transition-all duration-300 hover:shadow-2xl hover:border-emerald-500 transform hover:-translate-y-2">
                                <div class="flex items-center mb-4">
                                    <!-- Icône personnalisée pour la qualité -->
                                    <svg class="w-10 h-10 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white ml-4">Qualité</h3>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400">
                                    Nous nous efforçons de produire un contenu de la plus haute qualité.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Image -->
                    <div class="lg:w-1/2 animate-slide-in-right">
                        <img src="https://placehold.co/800x600/0d9488/ffffff?text=Notre+Équipe" alt="Image de l'équipe travaillant ensemble" class="rounded-3xl shadow-2xl w-full">
                    </div>
                </div>
            </div>

            <!-- Section Notre Équipe -->
            <div class="py-20 bg-white dark:bg-gray-800 rounded-3xl shadow-lg mb-20">
                <div class="max-w-6xl mx-auto px-6 lg:px-8">
                    <div class="text-center mb-12">
                        <h2 class="text-4xl sm:text-5xl font-extrabold text-gray-900 dark:text-white">
                            Rencontrez notre équipe
                        </h2>
                        <p class="mt-4 text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                            Découvrez les visages derrière notre journalisme, des professionnels passionnés et dévoués.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Carte de membre d'équipe 1 -->
                        <div class="bg-gray-50 dark:bg-gray-900 p-8 rounded-2xl shadow-xl transform transition-transform duration-300 hover:scale-105 hover:shadow-2xl animate-fade-in border border-gray-200 dark:border-gray-700 text-center">
                            <img src="https://placehold.co/150x150/0d9488/ffffff?text=Nom+1" alt="Photo de l'équipe" class="w-32 h-32 rounded-full mx-auto mb-6 object-cover border-4 border-emerald-500">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Nom Membre 1</h3>
                            <p class="text-lg text-emerald-600 dark:text-emerald-400 font-medium mb-4">Rôle du membre</p>
                            <p class="text-gray-600 dark:text-gray-400">
                                Description du membre de l'équipe, ses compétences et sa passion.
                            </p>
                        </div>

                        <!-- Carte de membre d'équipe 2 -->
                        <div class="bg-gray-50 dark:bg-gray-900 p-8 rounded-2xl shadow-xl transform transition-transform duration-300 hover:scale-105 hover:shadow-2xl animate-fade-in-delay-1 border border-gray-200 dark:border-gray-700 text-center">
                            <img src="https://placehold.co/150x150/0d9488/ffffff?text=Nom+2" alt="Photo de l'équipe" class="w-32 h-32 rounded-full mx-auto mb-6 object-cover border-4 border-emerald-500">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Nom Membre 2</h3>
                            <p class="text-lg text-emerald-600 dark:text-emerald-400 font-medium mb-4">Rôle du membre</p>
                            <p class="text-gray-600 dark:text-gray-400">
                                Description du membre de l'équipe, ses compétences et sa passion.
                            </p>
                        </div>

                        <!-- Carte de membre d'équipe 3 -->
                        <div class="bg-gray-50 dark:bg-gray-900 p-8 rounded-2xl shadow-xl transform transition-transform duration-300 hover:scale-105 hover:shadow-2xl animate-fade-in-delay-2 border border-gray-200 dark:border-gray-700 text-center">
                            <img src="https://placehold.co/150x150/0d9488/ffffff?text=Nom+3" alt="Photo de l'équipe" class="w-32 h-32 rounded-full mx-auto mb-6 object-cover border-4 border-emerald-500">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Nom Membre 3</h3>
                            <p class="text-lg text-emerald-600 dark:text-emerald-400 font-medium mb-4">Rôle du membre</p>
                            <p class="text-gray-600 dark:text-gray-400">
                                Description du membre de l'équipe, ses compétences et sa passion.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Formulaire de Contact -->
            <div class="py-20">
                <div class="relative bg-white dark:bg-gray-900 rounded-3xl shadow-2xl overflow-hidden">
                    <div class="lg:grid lg:grid-cols-2">
                        <!-- Informations de contact (colonne de gauche) -->
                        <div class="relative p-12 lg:p-16 bg-emerald-600 text-white dark:bg-emerald-700">
                            <!-- Arrière-plan pour la section contact -->
                            <div class="absolute inset-0 z-0 opacity-20" style="background-image: url('https://placehold.co/800x600/0d9488/ffffff?text=Contact'); background-size: cover; background-position: center;"></div>
                            <div class="relative z-10">
                                <h3 class="text-4xl font-extrabold mb-4">Informations de contact</h3>
                                <p class="mb-10 opacity-90 text-lg">Nous serions ravis de discuter avec vous. N'hésitez pas à nous contacter par e-mail, téléphone, ou à nous rendre visite.</p>

                                <ul class="space-y-8">
                                    <li class="flex items-start gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 flex-shrink-0 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2zm16 4l-8 5-8-5V6l8 5 8-5v2z"></path></svg>
                                        <div>
                                            <span class="block font-medium text-lg">Email</span>
                                            <a href="mailto:contact@exemple.com" class="text-gray-100 hover:underline">contact@exemple.com</a>
                                        </div>
                                    </li>
                                    <li class="flex items-start gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 flex-shrink-0 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.75-.25 1.02l-2.2 2.2z"></path></svg>
                                        <div>
                                            <span class="block font-medium text-lg">Téléphone</span>
                                            <a href="tel:+237651803249" class="text-gray-100 hover:underline">+237 651 80 32 49</a>
                                        </div>
                                    </li>
                                    <li class="flex items-start gap-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 flex-shrink-0 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"></path></svg>
                                        <div>
                                            <span class="block font-medium text-lg">Adresse</span>
                                            <address class="not-italic text-gray-100">
                                                123 Rue de l'Exemple<br>
                                                75000 Paris, France
                                            </address>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Formulaire (colonne de droite) -->
                        <div class="p-12 lg:p-16">
                            <h3 class="text-4xl font-extrabold text-gray-900 dark:text-white mb-6">Envoyez-nous un message</h3>
                            <form id="contactForm" class="space-y-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom Complet</label>
                                    <input type="text" id="name" name="name" autocomplete="name" required class="mt-1 block w-full rounded-md border-gray-300 h-12 px-5 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white transition duration-150 ease-in-out">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Adresse e-mail</label>
                                    <input id="email" name="email" type="email" autocomplete="email" required class="mt-1 block w-full rounded-md border-gray-300 h-12 px-5 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white transition duration-150 ease-in-out">
                                </div>
                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Message</label>
                                    <textarea id="message" name="message" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 px-5 py-2 focus:ring-emerald-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white transition duration-150 ease-in-out"></textarea>
                                </div>
                                <div>
                                    <button type="submit" class="flex w-full justify-center rounded-md border border-transparent bg-gradient-to-r from-emerald-500 to-emerald-600 py-3 px-6 text-base font-medium text-white shadow-lg hover:from-emerald-600 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition duration-300 ease-in-out transform hover:-translate-y-1">
                                        Envoyer le message
                                    </button>
                                </div>
                            </form>
                            <div id="messageStatus" class="mt-4 text-center"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Ce script gère l'envoi du formulaire en utilisant l'API Fetch.
        document.getElementById('contactForm').addEventListener('submit', async function(event) {
            // Empêche le comportement par défaut d'envoi du formulaire (rechargement de la page).
            event.preventDefault();

            const form = event.target;
            const statusDiv = document.getElementById('messageStatus');
            
            // Affiche un message de chargement.
            statusDiv.textContent = 'Envoi en cours...';
            statusDiv.className = 'mt-4 text-center text-gray-500 dark:text-gray-400';

            // Récupère les données du formulaire. FormData est un format clé-valeur idéal pour les requêtes POST.
            const formData = new FormData(form);

            try {
                // Effectue une requête POST vers le fichier handle-form.php.
                // Ce fichier PHP (qui doit exister sur votre serveur) recevra les données du formulaire.
                const response = await fetch('handle-form.php', {
                    method: 'POST',
                    body: formData
                });

                // Vérifie si la réponse du serveur est valide. Si la requête a échoué, on lance une erreur.
                if (!response.ok) {
                    throw new Error('La requête a échoué avec le statut ' + response.status);
                }

                // Parse la réponse en JSON pour obtenir le résultat (succès ou erreur).
                const result = await response.json();

                if (result.success) {
                    // Si le serveur renvoie "success: true", le message a été envoyé.
                    statusDiv.textContent = 'Message envoyé avec succès !';
                    statusDiv.className = 'mt-4 text-center text-emerald-600 dark:text-emerald-400 font-medium';
                    form.reset(); // Réinitialise tous les champs du formulaire.
                } else {
                    // Si le serveur renvoie "success: false", on affiche le message d'erreur du serveur.
                    statusDiv.textContent = `Erreur : ${result.message}`;
                    statusDiv.className = 'mt-4 text-center text-red-600 dark:text-red-400 font-medium';
                }
            } catch (error) {
                // En cas d'erreur de connexion ou d'erreur non gérée, on affiche un message générique.
                console.error('Erreur de soumission du formulaire:', error);
                statusDiv.textContent = 'Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer.';
                statusDiv.className = 'mt-4 text-center text-red-600 dark:text-red-400 font-medium';
            }
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/about.blade.php ENDPATH**/ ?>