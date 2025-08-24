<!-- Assurez-vous que Font Awesome est inclus dans votre layout pour les icônes -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> -->

<nav class="bg-green-900 text-white shadow-lg">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <!-- Logo ou titre -->
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center text-2xl font-bold tracking-tight text-white hover:text-yellow-400 transition-colors duration-300">
            <i class="fas fa-gem text-yellow-400 mr-3"></i> Admin Panel
        </a>

        <!-- Liens de navigation -->
        <div class="flex items-center space-x-6">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="flex items-center p-2 rounded-lg transition-colors duration-300
                      <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-yellow-400 text-green-900 font-semibold' : 'hover:bg-yellow-400 hover:text-green-900'); ?>">
                <i class="fas fa-chart-line mr-2"></i> Tableau de Bord
            </a>

            <a href="<?php echo e(route('admin.editions.index')); ?>"
               class="flex items-center p-2 rounded-lg transition-colors duration-300
                      <?php echo e(request()->routeIs('admin.editions.index') ? 'bg-yellow-400 text-green-900 font-semibold' : 'hover:bg-yellow-400 hover:text-green-900'); ?>">
                <i class="fas fa-book-open mr-2"></i> Journaux
            </a>

            <a href="<?php echo e(route('admin.purchases.all')); ?>"
               class="flex items-center p-2 rounded-lg transition-colors duration-300
                      <?php echo e(request()->routeIs('admin.purchases.all') ? 'bg-yellow-400 text-green-900 font-semibold' : 'hover:bg-yellow-400 hover:text-green-900'); ?>">
                <i class="fas fa-credit-card mr-2"></i> Tous les paiements
            </a>

            <a href="<?php echo e(route('admin.purchases.index')); ?>"
               class="flex items-center p-2 rounded-lg transition-colors duration-300
                      <?php echo e(request()->routeIs('admin.purchases.index') ? 'bg-yellow-400 text-green-900 font-semibold' : 'hover:bg-yellow-400 hover:text-green-900'); ?>">
                <i class="fas fa-hourglass-half mr-2"></i> Paiements en attente
            </a>
        </div>

        <!-- Formulaire de déconnexion -->
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline-block">
            <?php echo csrf_field(); ?>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition-colors duration-300">
                <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
            </button>
        </form>
    </div>
</nav>
<?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/layouts/admin-menu.blade.php ENDPATH**/ ?>