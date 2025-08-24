

<?php $__env->startSection('content'); ?>
<!-- Assurez-vous que Font Awesome est bien inclus dans votre layout -->
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> -->

<div class="container mx-auto p-6 sm:p-10">

    <h1 class="text-4xl font-extrabold text-center text-gray-800 mb-2">Paiements en attente</h1>
    <p class="text-center text-gray-500 mb-10">Gérez les demandes d'achat en attente de validation.</p>

    
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Succès !</strong>
            <span class="block sm:inline"><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Erreur !</strong>
            <span class="block sm:inline"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>

    <?php if($pendingPurchases->isEmpty()): ?>
        <div class="flex items-center justify-center h-64 bg-blue-50 rounded-xl shadow-inner text-blue-700">
            <div class="text-center p-6">
                <i class="fas fa-check-circle text-6xl mb-4 text-blue-400"></i>
                <h2 class="font-bold text-2xl mb-2">Tout est en ordre !</h2>
                <p>Aucun paiement en attente pour le moment.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $pendingPurchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-200 hover:shadow-2xl transition-all duration-300">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-user-circle text-3xl text-gray-400 mr-3"></i>
                        <h3 class="text-xl font-bold text-gray-800"><?php echo e($purchase->user->name ?? 'Acheteur inconnu'); ?></h3>
                    </div>

                    <div class="mb-4">
                        <span class="text-sm font-semibold text-gray-500 block">Édition</span>
                        <p class="text-lg text-gray-700 font-medium"><?php echo e($purchase->edition->title ?? 'Édition inconnue'); ?></p>
                    </div>

                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-sm font-semibold text-gray-500 block">Statut</span>
                            <span class="flex items-center px-3 py-1 font-semibold text-sm rounded-full bg-yellow-100 text-yellow-800">
                                <i class="fas fa-hourglass-half mr-2"></i> En attente
                            </span>
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-gray-500 block">WhatsApp</span>
                            <div class="flex items-center mt-1">
                                <i class="fab fa-whatsapp text-green-500 mr-2 text-lg"></i>
                                <p class="text-gray-700"><?php echo e($purchase->whatsapp_number); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mt-4 flex justify-between items-center">
                        <div>
                            <span class="text-sm font-semibold text-gray-500 block">Preuve de paiement</span>
                            <?php if($purchase->payment_screenshot_path): ?>
                                <a href="<?php echo e(asset('/' . $purchase->payment_screenshot_path)); ?>" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                    <i class="fas fa-eye mr-1"></i> Voir la preuve
                                </a>
                            <?php else: ?>
                                <span class="text-gray-400">Non fournie</span>
                            <?php endif; ?>
                        </div>
                        <form action="<?php echo e(route('admin.purchases.markAsPaid', $purchase)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <button type="submit"
                                class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-full shadow-lg transition-all transform hover:scale-105">
                                <i class="fas fa-check-circle mr-2"></i> Valider
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-8 flex justify-center">
            <?php echo e($pendingPurchases->links()); ?>

        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/admin/purchases/index.blade.php ENDPATH**/ ?>