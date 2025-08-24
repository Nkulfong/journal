<?php $__env->startSection('content'); ?>
<div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
    <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight mb-4 md:mb-0">
        <?php echo e(isset($edition) ? 'Modifier le journal' : 'Ajouter un nouveau journal'); ?>

    </h1>
    <a href="<?php echo e(route('admin.editions.index')); ?>" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-xl shadow-lg hover:bg-gray-300 transition-all duration-300 transform hover:scale-105 flex items-center justify-center">
        <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
    </a>
</div>

<!-- Conteneur principal du formulaire avec un style de carte moderne -->
<div class="bg-white p-8 rounded-3xl shadow-2xl border border-gray-100">
    <form action="<?php echo e(isset($edition) ? route('admin.editions.update', $edition) : route('admin.editions.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php if(isset($edition)): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Colonne de gauche pour les champs de texte et de date -->
            <div class="space-y-6">
                
                <div>
                    <label for="title" class="block text-sm font-bold text-gray-600 mb-2">Titre :</label>
                    <input type="text" name="title" id="title" value="<?php echo e(old('title', $edition->title ?? '')); ?>"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200 placeholder-gray-400"
                           placeholder="Entrez le titre du journal">
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-500 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="publication_date" class="block text-sm font-bold text-gray-600 mb-2">Date de publication :</label>
                    <input type="date" name="publication_date" id="publication_date" value="<?php echo e(old('publication_date', $edition->publication_date ?? '')); ?>"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200">
                    <?php $__errorArgs = ['publication_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-500 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="price" class="block text-sm font-bold text-gray-600 mb-2">Prix :</label>
                    <div class="relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500">F CFA</span>
                        </div>
                        <input type="number" name="price" id="price" value="<?php echo e(old('price', $edition->price ?? '0.00')); ?>" step="0.01" min="0"
                               class="w-full pl-16 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200">
                    </div>
                    <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-500 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="heyzine_public_link" class="block text-sm font-bold text-gray-600 mb-2">Lien Heyzine Public (extrait) :</label>
                    <input type="url" name="heyzine_public_link" id="heyzine_public_link" value="<?php echo e(old('heyzine_public_link', $edition->heyzine_public_link ?? '')); ?>"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200 placeholder-gray-400"
                           placeholder="Ex : https://heyzine.com/flipbook/abcdefgh">
                    <?php $__errorArgs = ['heyzine_public_link'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-500 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="heyzine_private_link" class="block text-sm font-bold text-gray-600 mb-2">Lien Heyzine Privé (complet) :</label>
                    <input type="url" name="heyzine_private_link" id="heyzine_private_link" value="<?php echo e(old('heyzine_private_link', $edition->heyzine_private_link ?? '')); ?>"
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200 placeholder-gray-400"
                           placeholder="Ex : https://heyzine.com/flipbook/ijklmnop">
                    <?php $__errorArgs = ['heyzine_private_link'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-500 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Colonne de droite pour la description et les images -->
            <div class="space-y-6">
                
                <div>
                    <label for="description" class="block text-sm font-bold text-gray-600 mb-2">Description :</label>
                    <textarea name="description" id="description" rows="5"
                              class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors duration-200 placeholder-gray-400"
                              placeholder="Décrivez brièvement le contenu de ce journal"><?php echo e(old('description', $edition->description ?? '')); ?></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-500 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div>
                    <label for="thumbnail" class="block text-sm font-bold text-gray-600 mb-2">Miniature du journal :</label>
                    <input type="file" name="thumbnail" id="thumbnail"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <?php $__errorArgs = ['thumbnail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-500 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <?php if(isset($edition) && $edition->thumbnail_path): ?>
                        <div class="mt-4 p-2 bg-gray-50 rounded-xl shadow-inner">
                            <h4 class="text-xs font-semibold text-gray-400 mb-2">Miniature actuelle</h4>
                            <img src="<?php echo e(asset('storage/' . $edition->thumbnail_path)); ?>" alt="Miniature actuelle" class="w-48 h-auto rounded-lg shadow-md">
                        </div>
                    <?php endif; ?>
                </div>

                
                <div>
                    <label for="cover" class="block text-sm font-bold text-gray-600 mb-2">Image de couverture :</label>
                    <input type="file" name="cover" id="cover"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <?php $__errorArgs = ['cover'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-500 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <?php if(isset($edition) && $edition->cover_path): ?>
                        <div class="mt-4 p-2 bg-gray-50 rounded-xl shadow-inner">
                            <h4 class="text-xs font-semibold text-gray-400 mb-2">Couverture actuelle</h4>
                            <img src="<?php echo e(asset('storage/' . $edition->cover_path)); ?>" alt="Couverture actuelle" class="w-full h-auto rounded-lg shadow-md">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="mt-10 flex justify-end">
            <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-10 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 font-bold shadow-lg transform hover:scale-105">
                <?php echo e(isset($edition) ? 'Mettre à jour le journal' : 'Créer le journal'); ?>

            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/admin/editions/form.blade.php ENDPATH**/ ?>