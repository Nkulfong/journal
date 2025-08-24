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
    <?php $__env->startSection('title', 'Accueil'); ?>

    <!-- Conteneur pour le carrousel en pleine largeur -->
    <div class="w-full -mt-16">
        <style>
            /* Utilisation de polices Google Fonts pour un look moderne */
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

            body {
                font-family: 'Poppins', sans-serif;
            }

            .slider-container {
                width: 100%;
                height: 500px;
                overflow: hidden;
                position: relative;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                border-radius: 1rem;
            }

            .slides {
                display: flex;
                transition: transform 0.8s cubic-bezier(0.25, 1, 0.5, 1);
            }

            .slide {
                min-width: 100%;
                height: 500px;
                box-sizing: border-box;
                position: relative;
            }

            .slide img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            /* Overlay pour améliorer la lisibilité du texte sur l'image */
            .slide::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0) 50%);
            }

            /* Styles du contenu texte du slide */
            .slide-content {
                position: absolute;
                bottom: 2rem;
                left: 50%;
                transform: translateX(-50%);
                text-align: center;
                color: white;
                z-index: 10;
                width: 90%;
            }

            .slide-content h2 {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
                opacity: 0; /* Animation de fondu */
                transform: translateY(20px);
                transition: opacity 0.5s ease-in-out, transform 0.5s ease-in-out;
            }

            .slide.active .slide-content h2 {
                opacity: 1;
                transform: translateY(0);
            }

            .slide-content p {
                font-size: 1.2rem;
                margin-bottom: 1.5rem;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
                opacity: 0;
                transform: translateY(20px);
                transition: opacity 0.5s ease-in-out 0.2s, transform 0.5s ease-in-out 0.2s;
            }

            .slide.active .slide-content p {
                opacity: 1;
                transform: translateY(0);
            }

            /* Styles des flèches avec effet "frosted glass" */
            .slider-nav-btn {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background: rgba(255, 255, 255, 0.2);
                -webkit-backdrop-filter: blur(10px);
                backdrop-filter: blur(10px);
                color: white;
                border: none;
                padding: 1rem;
                cursor: pointer;
                z-index: 10;
                font-size: 1.5rem;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 50px;
                height: 50px;
                transition: background 0.3s, transform 0.3s;
            }

            .slider-nav-btn:hover {
                background: rgba(255, 255, 255, 0.4);
                transform: translateY(-50%) scale(1.1);
            }

            .slider-nav-btn.prev {
                left: 20px;
            }

            .slider-nav-btn.next {
                right: 20px;
            }

            /* Styles des points de positionnement */
            .slider-dots {
                position: absolute;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                display: flex;
                gap: 12px;
                z-index: 10;
            }

            .dot {
                width: 14px;
                height: 14px;
                background: rgba(255, 255, 255, 0.4);
                -webkit-backdrop-filter: blur(5px);
                backdrop-filter: blur(5px);
                border-radius: 50%;
                cursor: pointer;
                border: 2px solid rgba(255, 255, 255, 0.6);
                transition: background 0.3s, transform 0.3s;
            }

            .dot.active {
                background: white;
                transform: scale(1.2);
            }
        </style>

        <div class="slider-container group">
            <div class="slides">
                <div class="slide active">
                    <!-- Chemin d'accès mis à jour pour la première image -->
                    <img src="https://nkulfong.crea-itvity.com/journal/public/images/MockUp_2.jpg" alt="Image 1">
                    <div class="slide-content">
                        <h2 class="text-4xl sm:text-5xl font-extrabold">Édition Spéciale : Printemps 2024</h2>
                        <p class="text-lg sm:text-xl">Découvrez nos articles exclusifs sur les dernières tendances.</p>
                        <a href="#" class="mt-4 inline-block px-8 py-3 bg-white text-gray-900 font-bold rounded-full shadow-lg transition-all duration-300 transform hover:scale-105 hover:bg-gray-200">
                            Lire l'édition
                        </a>
                    </div>
                </div>
                <div class="slide">
                    <!-- Chemin d'accès mis à jour pour la deuxième image -->
                    <img src="https://nkulfong.crea-itvity.com/journal/public/images/MockUp_3.jpg" alt="Image 2">
                    <div class="slide-content">
                        <h2 class="text-4xl sm:text-5xl font-extrabold">Abonnez-vous dès aujourd'hui !</h2>
                        <p class="text-lg sm:text-xl">Ne manquez plus aucune de nos publications.</p>
                        <a href="#" class="mt-4 inline-block px-8 py-3 bg-white text-gray-900 font-bold rounded-full shadow-lg transition-all duration-300 transform hover:scale-105 hover:bg-gray-200">
                            En savoir plus
                        </a>
                    </div>
                </div>
                <div class="slide">
                    <!-- Chemin d'accès mis à jour pour la troisième image -->
                    <img src="https://nkulfong.crea-itvity.com/journal/public/images/MockUp_2.png" alt="Image 3">
                    <div class="slide-content">
                        <h2 class="text-4xl sm:text-5xl font-extrabold">Notre engagement pour l'environnement</h2>
                        <p class="text-lg sm:text-xl">Découvrez nos initiatives pour un avenir plus vert.</p>
                        <a href="#" class="mt-4 inline-block px-8 py-3 bg-white text-gray-900 font-bold rounded-full shadow-lg transition-all duration-300 transform hover:scale-105 hover:bg-gray-200">
                            Voir le reportage
                        </a>
                    </div>
                </div>
            </div>

            <button class="slider-nav-btn prev hidden sm:group-hover:flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button class="slider-nav-btn next hidden sm:group-hover:flex">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div class="slider-dots">
                <div class="dot active" data-slide="0"></div>
                <div class="dot" data-slide="1"></div>
                <div class="dot" data-slide="2"></div>
            </div>
        </div>
    </div>

    <!-- Le reste du contenu de la page est dans le conteneur centré -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-emerald-500 to-green-700 py-6 my-9 rounded-xl shadow-lg">
                <h1 class="text-4xl font-extrabold text-center text-white">
                    Découvrez nos dernières éditions
                </h1>
            </div>
            <?php if(!$latestEditions->isEmpty()): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php $__currentLoopData = $latestEditions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal6d8545941bf83e7708b514453a3420f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6d8545941bf83e7708b514453a3420f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.edition-card','data' => ['edition' => $edition]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('edition-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['edition' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($edition)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6d8545941bf83e7708b514453a3420f2)): ?>
<?php $attributes = $__attributesOriginal6d8545941bf83e7708b514453a3420f2; ?>
<?php unset($__attributesOriginal6d8545941bf83e7708b514453a3420f2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6d8545941bf83e7708b514453a3420f2)): ?>
<?php $component = $__componentOriginal6d8545941bf83e7708b514453a3420f2; ?>
<?php unset($__componentOriginal6d8545941bf83e7708b514453a3420f2); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <p class="text-center text-gray-500 mt-4">Aucune édition récente n'est disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slider = document.querySelector('.slides');
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.dot');
            const prevBtn = document.querySelector('.prev');
            const nextBtn = document.querySelector('.next');
            const sliderContainer = document.querySelector('.slider-container');

            let currentIndex = 0;
            const totalSlides = slides.length;
            let slideInterval;

            function goToSlide(index) {
                // S'assure que l'index reste dans les limites
                currentIndex = (index + totalSlides) % totalSlides;
                slider.style.transform = `translateX(${-currentIndex * 100}%)`;

                // Met à jour les classes "active" pour les slides et les dots
                updateActiveClasses(currentIndex);
            }

            function updateActiveClasses(index) {
                slides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === index);
                });
            }

            function nextSlide() {
                goToSlide(currentIndex + 1);
            }

            function prevSlide() {
                goToSlide(currentIndex - 1);
            }

            function startAutoSlide() {
                slideInterval = setInterval(nextSlide, 5000); // Défilement toutes les 5 secondes
            }

            function stopAutoSlide() {
                clearInterval(slideInterval);
            }

            // Événements des boutons fléchés
            nextBtn.addEventListener('click', () => {
                stopAutoSlide();
                nextSlide();
                startAutoSlide();
            });

            prevBtn.addEventListener('click', () => {
                stopAutoSlide();
                prevSlide();
                startAutoSlide();
            });

            // Événements des points de positionnement
            dots.forEach(dot => {
                dot.addEventListener('click', (e) => {
                    stopAutoSlide();
                    const index = parseInt(e.target.dataset.slide);
                    goToSlide(index);
                    startAutoSlide();
                });
            });

            // Événements pour arrêter le défilement au survol
            sliderContainer.addEventListener('mouseenter', stopAutoSlide);
            sliderContainer.addEventListener('mouseleave', startAutoSlide);

            // Démarre le défilement automatique au chargement de la page
            // Et initialise les classes pour le premier slide
            updateActiveClasses(currentIndex);
            startAutoSlide();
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
<?php endif; ?>
<?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/welcome.blade.php ENDPATH**/ ?>