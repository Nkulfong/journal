<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title>Nkulfong - <?php echo $__env->yieldContent('title'); ?></title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('favicon.png')); ?>">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Poppins Font from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">


    <!-- Intégration de Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" xintegrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js'], 'build', [
        'nonce' => $nonce ?? '',
    ]); ?>
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            font-size: 14pt;
        }
    </style>

    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="font-sans antialiased bg-gray-50 flex flex-col min-h-screen text-gray-800">

    
<header class="bg-white sticky top-0 z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div x-data="{ open: false }">
            <nav class="flex items-center justify-between h-20">
                
                <div class="flex items-center">
                    <a href="<?php echo e(route('homepage')); ?>" class="flex-shrink-0 font-extrabold text-2xl text-emerald-600 tracking-wider">
                        <?php if (isset($component)) { $__componentOriginal8892e718f3d0d7a916180885c6f012e7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8892e718f3d0d7a916180885c6f012e7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.application-logo','data' => ['class' => 'w-25 h-20 fill-current text-gray-500']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('application-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-25 h-20 fill-current text-gray-500']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $attributes = $__attributesOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__attributesOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8892e718f3d0d7a916180885c6f012e7)): ?>
<?php $component = $__componentOriginal8892e718f3d0d7a916180885c6f012e7; ?>
<?php unset($__componentOriginal8892e718f3d0d7a916180885c6f012e7); ?>
<?php endif; ?>
                    </a>
                </div>

                
                <div class="hidden md:flex items-center space-x-6">
                    <?php
                        $navItems = [
                            ['route' => 'homepage', 'icon' => 'fas fa-home', 'text' => 'Accueil'],
                            ['route' => 'editions.index', 'icon' => 'fas fa-book-open', 'text' => 'Tous les journaux'],
                            ['route' => 'about', 'icon' => 'fas fa-info-circle', 'text' => 'À Propos'],
                        ];
                    ?>
                    <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($item['route'])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'relative font-medium flex items-center space-x-2 group',
                            'text-emerald-600 font-semibold' => request()->routeIs($item['route']),
                            'text-gray-600 hover:text-emerald-600 transition-colors duration-300' => !request()->routeIs($item['route']),
                        ]); ?>">
                            <i class="<?php echo e($item['icon']); ?> text-base transition-colors duration-300"></i>
                            <span><?php echo e($item['text']); ?></span>
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'absolute -bottom-1 left-0 w-full h-0.5 bg-emerald-600 transition-transform duration-300 ease-out',
                                'scale-x-100' => request()->routeIs($item['route']),
                                'scale-x-0 group-hover:scale-x-100' => !request()->routeIs($item['route']),
                            ]); ?>"></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'relative font-medium flex items-center space-x-2 group',
                            'text-emerald-600 font-semibold' => request()->routeIs('dashboard'),
                            'text-gray-600 hover:text-emerald-600 transition-colors duration-300' => !request()->routeIs('dashboard'),
                        ]); ?>">
                            <i class="fas fa-chart-line text-base transition-colors duration-300"></i>
                            <span>Mes Journaux</span>
                            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'absolute -bottom-1 left-0 w-full h-0.5 bg-emerald-600 transition-transform duration-300 ease-out',
                                'scale-x-100' => request()->routeIs('dashboard'),
                                'scale-x-0 group-hover:scale-x-100' => !request()->routeIs('dashboard'),
                            ]); ?>"></span>
                        </a>
                        
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open" class="flex items-center p-2 rounded-full text-gray-700 hover:text-emerald-600 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                                <i class="fas fa-user-circle text-2xl"></i>
                                <span class="hidden lg:inline font-semibold ml-2"><?php echo e(Auth::user()->name); ?></span>
                            </button>

                            <div x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-2xl py-2 z-50 origin-top-right">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="font-semibold text-sm text-gray-800"><?php echo e(Auth::user()->name); ?></p>
                                    <p class="text-xs text-gray-500 truncate"><?php echo e(Auth::user()->email); ?></p>
                                </div>
                                <a href="<?php echo e(route('profile.edit')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'flex items-center px-4 py-3 text-sm transition-colors duration-200',
                                    'text-emerald-600 font-semibold bg-emerald-50' => request()->routeIs('profile.edit'),
                                    'text-gray-700 hover:bg-emerald-50 hover:text-emerald-600' => !request()->routeIs('profile.edit'),
                                ]); ?>">
                                    <i class="fas fa-user mr-3 w-5"></i>Profil
                                </a>
                                <form method="POST" action="<?php echo e(route('logout')); ?>" class="w-full">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="flex items-center w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-emerald-50 hover:text-red-600 transition-colors duration-200">
                                        <i class="fas fa-sign-out-alt mr-3 w-5"></i>Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="px-6 py-2 text-white bg-emerald-600 rounded-full font-semibold hover:bg-emerald-700 transition-all duration-300 shadow-md">
                            <span>Connexion</span>
                        </a>
                    <?php endif; ?>
                </div>

                
                <div class="md:hidden">
                    <button @click="open = !open" class="text-gray-500 hover:text-emerald-600 focus:outline-none focus:text-emerald-600 transition-colors duration-300">
                        <svg x-show="!open" class="h-8 w-8" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="open" class="h-8 w-8" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </nav>

            
            <div x-show="open"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 -translate-y-4"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-4"
                class="md:hidden bg-white shadow-xl w-full">
                <div class="pt-2 pb-3 space-y-1">
                    <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($item['route'])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'block px-4 py-3 text-base font-medium transition-colors duration-200',
                            'text-emerald-600 bg-emerald-50' => request()->routeIs($item['route']),
                            'text-gray-700 hover:bg-emerald-50 hover:text-emerald-600' => !request()->routeIs($item['route']),
                        ]); ?>">
                            <i class="<?php echo e($item['icon']); ?> mr-3"></i><?php echo e($item['text']); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'block px-4 py-3 text-base font-medium transition-colors duration-200',
                            'text-emerald-600 bg-emerald-50' => request()->routeIs('dashboard'),
                            'text-gray-700 hover:bg-emerald-50 hover:text-emerald-600' => !request()->routeIs('dashboard'),
                        ]); ?>">
                            <i class="fas fa-chart-line mr-3"></i>Tableau de Bord
                        </a>
                        <div class="border-t border-gray-200 mt-2 pt-2 px-4">
                            <div class="text-base font-semibold text-gray-800"><?php echo e(Auth::user()->name); ?></div>
                            <div class="text-sm font-normal text-gray-500"><?php echo e(Auth::user()->email); ?></div>
                        </div>
                        <div class="mt-2 space-y-1">
                            <a href="<?php echo e(route('profile.edit')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'flex items-center px-4 py-3 text-base font-medium transition-colors duration-200',
                                'text-emerald-600 bg-emerald-50' => request()->routeIs('profile.edit'),
                                'text-gray-700 hover:bg-emerald-50 hover:text-emerald-600' => !request()->routeIs('profile.edit'),
                            ]); ?>">
                                <i class="fas fa-user mr-3 w-5"></i>Profil
                            </a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="flex items-center w-full text-left px-4 py-3 text-base font-medium text-gray-700 hover:bg-emerald-50 hover:text-red-600 transition-colors duration-200">
                                    <i class="fas fa-sign-out-alt mr-3 w-5"></i>Déconnexion
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="block w-full px-4 py-3 text-center text-white bg-emerald-600 font-semibold hover:bg-emerald-700 transition-colors duration-300">
                            Connexion
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>


    <main class="flex-grow">
        <?php echo e($slot ?? ''); ?>

    </main>

    
    <footer class="bg-gray-900 border-t-4 border-emerald-500 text-gray-400 mt-16 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16">
                
                <div class="col-span-1 md:col-span-2 lg:col-span-1">
                    <a href="/" class="font-extrabold text-3xl text-white tracking-wider">
                        Nkulfong <span class="font-normal text-emerald-400">Journal</span>
                    </a>
                    <p class="text-sm mt-4 leading-relaxed">
                        Votre source fiable d'informations et d'analyses.
                    </p>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-emerald-500 transition-colors duration-300">
                            <i class="fab fa-facebook-f text-white text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-emerald-500 transition-colors duration-300">
                            <i class="fab fa-twitter text-white text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-emerald-500 transition-colors duration-300">
                            <i class="fab fa-instagram text-white text-lg"></i>
                        </a>
                        <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 hover:bg-emerald-500 transition-colors duration-300">
                            <i class="fab fa-linkedin-in text-white text-lg"></i>
                        </a>
                    </div>
                </div>

                
                <div>
                    <h3 class="text-lg font-semibold text-white mb-5">Liens Rapides</h3>
                    <ul class="space-y-3 text-sm">
                        <li>
                            <a href="<?php echo e(route('homepage')); ?>" class="flex items-center space-x-3 hover:text-emerald-400 transition-colors duration-300 group">
                                <i class="fas fa-angle-right text-emerald-400 transition-transform duration-300 group-hover:translate-x-1"></i>
                                <span>Accueil</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('editions.index')); ?>" class="flex items-center space-x-3 hover:text-emerald-400 transition-colors duration-300 group">
                                <i class="fas fa-angle-right text-emerald-400 transition-transform duration-300 group-hover:translate-x-1"></i>
                                <span>Toutes les éditions</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('about')); ?>" class="flex items-center space-x-3 hover:text-emerald-400 transition-colors duration-300 group">
                                <i class="fas fa-angle-right text-emerald-400 transition-transform duration-300 group-hover:translate-x-1"></i>
                                <span>À Propos</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center space-x-3 hover:text-emerald-400 transition-colors duration-300 group">
                                <i class="fas fa-angle-right text-emerald-400 transition-transform duration-300 group-hover:translate-x-1"></i>
                                <span>Contact</span>
                            </a>
                        </li>
                    </ul>
                </div>

                
                <div>
                    <h3 class="text-lg font-semibold text-white mb-5">Nous Contacter</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-emerald-400 mt-1"></i>
                            <span>123 Rue de la Rédaction, 75001 Paris, France</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-phone-alt text-emerald-400 mt-1"></i>
                            <span>+237 651 80 32 49</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <i class="fas fa-envelope text-emerald-400 mt-1"></i>
                            <span>contact@nkulfong.cm</span>
                        </li>
                    </ul>
                </div>

                
                <div class="col-span-1 md:col-span-2 lg:col-span-1">
                    <h3 class="text-lg font-semibold text-white mb-5">Newsletter</h3>
                    <p class="text-sm">
                        Recevez les dernières mises à jour directement dans votre boîte de réception.
                    </p>
                    <form action="#" method="POST" class="mt-4">
                        <?php echo csrf_field(); ?>
                        <div class="flex rounded-full overflow-hidden shadow-lg">
                            <input type="email" name="email" placeholder="Votre email" class="w-full px-5 py-3 text-gray-900 border-none focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all" required>
                            <button type="submit" class="bg-emerald-600 text-white px-6 py-3 font-semibold hover:bg-emerald-700 transition-colors duration-300 flex items-center justify-center">
                                <i class="fas fa-paper-plane mr-2"></i>
                                
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="bg-gray-950 py-4 text-center text-sm">
            &copy; <?php echo e(date('Y')); ?> Nkulfong Journal. Tous droits réservés.
        </div>
    </footer>
</body>
</html>
<?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/layouts/app.blade.php ENDPATH**/ ?>