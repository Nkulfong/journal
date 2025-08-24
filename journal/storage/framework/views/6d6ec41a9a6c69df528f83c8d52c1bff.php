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
    <?php $__env->startSection('title', 'Détails du journal'); ?>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 lg:p-12 border border-gray-200 dark:border-gray-700">

                
                <div class="space-y-8">

                    
                    <header class="text-center">
                        <h1 class="text-4xl lg:text-6xl font-extrabold text-gray-900 dark:text-white mb-4 leading-tight">
                            <?php echo e($edition->title); ?>

                        </h1>
                        <div class="flex flex-col sm:flex-row items-center justify-center space-y-2 sm:space-y-0 sm:space-x-8 text-gray-600 dark:text-gray-400 font-medium">
                            <?php if($edition->publication_date): ?>
                                <span class="flex items-center text-sm sm:text-base">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Publié le : <?php echo e(\Carbon\Carbon::parse($edition->publication_date)->locale('fr')->isoFormat('DD MMMM YYYY')); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-lg mt-6"><?php echo e($edition->description); ?></p>
                    </header>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-8">
                        
                        <div class="mb-8">
                            <?php if($hasAccess): ?>
                                
                                <div class="bg-green-50 dark:bg-green-900/40 border-l-4 border-green-500 text-green-700 dark:text-green-300 p-6 rounded-xl shadow-lg transition-all duration-300">
                                    <div class="flex flex-col sm:flex-row items-center space-x-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div class="text-center sm:text-left">
                                            <p class="font-bold text-2xl">Accès complet débloqué</p>
                                            <p class="mt-2 text-base">Votre paiement a été validé. Vous avez accès à l'édition complète.</p>
                                        </div>
                                        <a href="<?php echo e($edition->heyzine_private_link); ?>" target="_blank" class="mt-4 sm:mt-0 sm:ml-auto inline-flex items-center px-8 py-3 border border-transparent text-base font-bold rounded-full shadow-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200 transform hover:scale-105">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Lire le journal
                                        </a>
                                    </div>
                                </div>
                            <?php elseif($hasPendingPurchase): ?>
                                
                                <div class="bg-yellow-50 dark:bg-yellow-900/40 border-l-4 border-yellow-500 text-yellow-700 dark:text-yellow-300 p-6 rounded-xl shadow-lg transition-all duration-300">
                                    <div class="flex flex-col sm:flex-row items-center space-x-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-yellow-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                        <div class="text-center sm:text-left">
                                            <p class="font-bold text-2xl">Paiement en attente</p>
                                            <p class="mt-2 text-base">Votre paiement a été enregistré et est en attente de validation. Vous serez notifié par email.</p>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                
                                <div class="bg-gray-100 dark:bg-gray-700 p-8 rounded-xl shadow-inner text-center transition-all duration-300">
                                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Acheter cette édition</h2>
                                    <p class="text-lg text-gray-600 dark:text-gray-300 mb-6">
                                        Pour lire l'édition complète, achetez-la dès maintenant.
                                    </p>
                                    <a href="<?php echo e(route('editions.purchase.create', ['slug' => $edition->slug])); ?>" class="inline-flex items-center px-10 py-4 border border-transparent text-lg font-bold rounded-full shadow-lg text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200 transform hover:scale-105">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Acheter pour <?php echo e(number_format($edition->price, 2)); ?> F CFA
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                        
                        <div class="mt-8 relative">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 text-center">Aperçu de l'édition</h3>
                            <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-xl shadow-inner">
                                <div class="relative w-full h-[500px] rounded-lg overflow-hidden">
                                    
                                    <iframe id="heyzine-reader-iframe" src="<?php echo e($hasAccess ? $edition->heyzine_private_link : $edition->heyzine_public_link); ?>" class="w-full h-full" frameborder="0"></iframe>
                                    <button onclick="openFullscreen('heyzine-reader-iframe')" class="absolute top-4 right-4 bg-gray-800 text-white p-2 rounded-full opacity-75 hover:opacity-100 transition-opacity transform hover:scale-110">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 0h-4m4 0l-5-5" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <script>
        function openFullscreen(iframeId) {
            const element = document.getElementById(iframeId);
            if (element.requestFullscreen) {
                element.requestFullscreen();
            } else if (element.mozRequestFullScreen) { /* Firefox */
                element.mozRequestFullScreen();
            } else if (element.webkitRequestFullscreen) { /* Chrome, Safari and Opera */
                element.webkitRequestFullscreen();
            } else if (element.msRequestFullscreen) { /* IE/Edge */
                element.msRequestFullscreen();
            }
        }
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
<?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/editions/show.blade.php ENDPATH**/ ?>