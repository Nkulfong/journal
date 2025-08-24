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
    <?php $__env->startSection('title', 'Toutes les éditions'); ?>

    
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">
                Découvrez toutes nos éditions
            </h1>
            <p class="mt-4 text-xl text-gray-600">
                Parcourez notre collection et plongez dans nos publications.
            </p>
        </div>
    </div>

    
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            
            <div class="bg-white p-6 rounded-lg shadow-xl mb-12">
                <form action="<?php echo e(url()->current()); ?>" method="GET" class="flex flex-col md:flex-row items-center justify-center space-y-4 md:space-y-0 md:space-x-4">
                    <p class="text-base font-semibold text-gray-700">Filtrer par date :</p>
                    <div class="flex-grow">
                        <label for="start_date" class="sr-only">Date de début</label>
                        <input type="date" id="start_date" name="start_date" value="<?php echo e(request('start_date')); ?>" class="w-full rounded-full border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex-grow">
                        <label for="end_date" class="sr-only">Date de fin</label>
                        <input type="date" id="end_date" name="end_date" value="<?php echo e(request('end_date')); ?>" class="w-full rounded-full border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="w-full md:w-auto">
                        <button type="submit" class="w-full md:w-auto px-6 py-2 bg-green-600 text-white font-semibold rounded-full shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-300">
                            Filtrer
                        </button>
                    </div>
                </form>
            </div>

            <?php if(!$editions->isEmpty()): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php $__currentLoopData = $editions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $edition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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

                
                <div class="mt-8">
                    <?php echo e($editions->links()); ?>

                </div>
            <?php else: ?>
                <p class="text-center text-xl text-gray-500 mt-8">Aucune édition n'est disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </div>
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
<?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/editions/index.blade.php ENDPATH**/ ?>