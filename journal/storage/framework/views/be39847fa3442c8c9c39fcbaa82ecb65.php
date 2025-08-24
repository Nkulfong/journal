<?php $__env->startSection('content'); ?>
<h1 class="text-4xl font-extrabold text-gray-800 mb-8 tracking-tight">Tableau de Bord</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Carte 1: Total des journaux -->
    <div class="bg-white p-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 border border-gray-100">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-full">
                <i class="fas fa-newspaper text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Journaux</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e($totalEditions); ?></p>
            </div>
        </div>
    </div>
    <!-- Carte 2: Total des achats -->
    <div class="bg-white p-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 border border-gray-100">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-green-100 text-green-600 rounded-full">
                <i class="fas fa-shopping-cart text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Achats</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e($totalPurchases); ?></p>
            </div>
        </div>
    </div>
    <!-- Carte 3: Achats en attente -->
    <div class="bg-white p-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 border border-gray-100">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-yellow-100 text-yellow-600 rounded-full">
                <i class="fas fa-hourglass-half text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Paiements en attente</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e($totalPending); ?></p>
            </div>
        </div>
    </div>
    <!-- Carte 4: Total des utilisateurs -->
    <div class="bg-white p-6 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 border border-gray-100">
        <div class="flex items-center space-x-4">
            <div class="p-3 bg-purple-100 text-purple-600 rounded-full">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase">Utilisateurs</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e($totalUsers); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <!-- Section du graphique des inscriptions -->
    <div class="bg-white p-6 rounded-2xl shadow-xl md:col-span-2 border border-gray-100" style="height: 320px;">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Inscriptions des utilisateurs (par mois)</h2>
        <canvas id="userRegistrationsChart" class="w-full h-full"></canvas>
    </div>

    <!-- Carte des gains totaux -->
    <div class="bg-white rounded-2xl shadow-xl border-4 border-green-200 p-6 flex flex-col justify-between transition-transform transform hover:scale-105 md:col-span-1">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-gray-500">Gains Totaux</h3>
            <div class="p-3 bg-green-100 text-green-600 rounded-full">
                <i class="fas fa-money-bill-wave text-2xl"></i>
            </div>
        </div>
        <div>
            <p class="text-sm text-gray-400 mt-1">
                <?php if(request('start_date') && request('end_date')): ?>
                    <?php echo e(\Carbon\Carbon::parse(request('start_date'))->format('d/m/Y')); ?> au <?php echo e(\Carbon\Carbon::parse(request('end_date'))->format('d/m/Y')); ?>

                <?php else: ?>
                    Période actuelle
                <?php endif; ?>
            </p>
            <p class="text-5xl font-extrabold text-green-600 mt-2"><?php echo e(number_format($totalEarnings, 2, ',', ' ')); ?> <span class="text-3xl">F CFA</span></p>
        </div>
    </div>
</div>

<!-- Formulaire de filtre -->
<div class="bg-white p-6 rounded-2xl shadow-xl mb-10 border border-gray-100">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Filtrer les données</h2>
    <form action="<?php echo e(route('admin.dashboard')); ?>" method="GET" class="flex flex-col md:flex-row items-end gap-4">
        <div class="flex-1 w-full">
            <label for="start_date" class="block text-sm font-semibold text-gray-600 mb-1">Date de début</label>
            <input type="date" name="start_date" id="start_date"
                   value="<?php echo e(request('start_date')); ?>"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
        </div>
        <div class="flex-1 w-full">
            <label for="end_date" class="block text-sm font-semibold text-gray-600 mb-1">Date de fin</label>
            <input type="date" name="end_date" id="end_date"
                   value="<?php echo e(request('end_date')); ?>"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
        </div>
        <div class="w-full md:w-auto">
            <button type="submit" class="w-full md:w-auto bg-green-600 text-white font-bold py-2.5 px-8 rounded-lg hover:bg-green-700 transition-colors shadow-lg">
                Appliquer le filtre
            </button>
        </div>
    </form>
</div>

<!-- Tableau des derniers achats -->
<div class="bg-white p-6 rounded-2xl shadow-xl mb-10 border border-gray-100">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Derniers Achats</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Acheteur</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Journal</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Date de l'achat</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Date de validation</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php $__currentLoopData = $latestPurchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        <?php echo e($purchase->user->name); ?>

                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo e($purchase->edition->title); ?>

                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo e(\Carbon\Carbon::parse($purchase->created_at)->format('d/m/Y H:i')); ?>

                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <?php if($purchase->paid_at): ?>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                <?php echo e(\Carbon\Carbon::parse($purchase->paid_at)->format('d/m/Y H:i')); ?>

                            </span>
                        <?php else: ?>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                En attente
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tableau de la liste des utilisateurs -->
<div class="bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Liste des utilisateurs</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Numéro WhatsApp</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Achats Effectués</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Inscrit le</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($user->id); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($user->name); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($user->email); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-500">
                        <?php if($user->purchases->first()): ?>
                            <?php
                                $whatsappNumber = str_replace(['+', ' ', '-', '(', ')'], '', $user->purchases->first()->whatsapp_number);
                            ?>
                            <a href="https://wa.me/<?php echo e($whatsappNumber); ?>" target="_blank" class="flex items-center space-x-2 text-green-600 hover:text-green-700 hover:underline transition-colors">
                                <i class="fab fa-whatsapp text-lg"></i>
                                <span><?php echo e($user->purchases->first()->whatsapp_number); ?></span>
                            </a>
                        <?php else: ?>
                            <span class="text-gray-400">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e($user->purchased_editions_count); ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo e(\Carbon\Carbon::parse($user->created_at)->format('d/m/Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Chart for user registrations
        const userRegistrations = <?php echo json_encode($userRegistrations, 15, 512) ?>;
        const labels = userRegistrations.map(item => item.month);
        const data = userRegistrations.map(item => item.count);

        const ctx = document.getElementById('userRegistrationsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: "Nombre d'inscriptions",
                    data: data,
                    backgroundColor: 'rgba(75, 192, 192, 0.8)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(200, 200, 200, 0.2)'
                        },
                        title: {
                            display: true,
                            text: "Nombre d'utilisateurs",
                            color: '#4B5563',
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                        title: {
                            display: true,
                            text: 'Mois',
                            color: '#4B5563',
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false,
                    }
                }
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /htdocs/nkulfong.crea-itvity.com/journal/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>