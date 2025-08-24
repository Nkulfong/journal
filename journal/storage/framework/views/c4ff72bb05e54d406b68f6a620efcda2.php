<?php $__env->startSection('content'); ?>
<!-- Conteneur principal avec une mise en page flexible -->
<div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
    <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight mb-4 md:mb-0">Gérer les journaux</h1>
    <a href="<?php echo e(route('admin.editions.create')); ?>" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl shadow-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
        <i class="fas fa-plus-circle mr-2"></i> Ajouter un journal
    </a>
</div>

<!-- Conteneur des journaux avec un style de carte moderne -->
<div class="bg-white p-8 rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
    <?php if(session('success')): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-xl relative mb-6 font-medium flex items-center space-x-3">
            <i class="fas fa-check-circle text-2xl text-green-600"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Titre</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                <?php $__currentLoopData = $editions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-5 whitespace-nowrap text-sm font-semibold text-gray-900"><?php echo e($edition->title); ?></td>
                        <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-500"><?php echo e(Str::limit($edition->description, 80)); ?></td>
                        <td class="px-6 py-5 whitespace-nowrap text-right text-sm font-medium">
                            <a href="<?php echo e(route('admin.editions.edit', $edition)); ?>" class="text-indigo-600 hover:text-indigo-900 mr-4 transition-colors">
                                <i class="fas fa-edit mr-1"></i> Modifier
                            </a>
                            <button type="button" class="text-red-600 hover:text-red-900 transition-colors" onclick="showDeleteModal('<?php echo e(route('admin.editions.destroy', $edition)); ?>')">
                                <i class="fas fa-trash-alt mr-1"></i> Supprimer
                            </button>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modale de Confirmation de Suppression -->
<div id="deleteModal" class="fixed inset-0 z-50 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen px-4">
        <!-- Fond de la modale -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="hideDeleteModal()"></div>

        <!-- Contenu de la modale -->
        <div class="bg-white rounded-lg p-8 shadow-xl transform transition-all sm:my-8 sm:w-full sm:max-w-lg z-50">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-2xl font-bold text-gray-900">Confirmation de Suppression</h3>
                <button type="button" class="text-gray-400 hover:text-gray-500" onclick="hideDeleteModal()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="mt-2">
                <p class="text-gray-600">Êtes-vous sûr de vouloir supprimer ce journal ? Cette action est irréversible.</p>
            </div>
            <div class="mt-6 flex justify-end space-x-4">
                <button type="button" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100 transition-colors" onclick="hideDeleteModal()">
                    Annuler
                </button>
                <form id="deleteForm" method="POST" class="inline-block">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript pour la modale -->
<script>
    function showDeleteModal(actionUrl) {
        document.getElementById('deleteForm').action = actionUrl;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function hideDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>

<!-- Font Awesome pour les icônes -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/admin/editions/index.blade.php ENDPATH**/ ?>