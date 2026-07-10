<?php $__env->startSection('page-title', 'Serviços'); ?>
<?php $__env->startSection('page-description', 'Gerencie os serviços oferecidos'); ?>

<?php $__env->startSection('content'); ?>
<div class="ml-64 p-8">
    <!-- Alert -->
    <?php if(session('success')): ?>
    <div class="mb-6 p-4 bg-green-50 border-2 border-green-200 rounded-lg">
        <p class="text-green-700 font-600">
            <i class="fas fa-check-circle mr-2"></i><?php echo e(session('success')); ?>

        </p>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Lista de Serviços</h2>
            <a href="/admin/servicos/novo" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition font-600">
                <i class="fas fa-plus mr-2"></i>Novo Serviço
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Imagem</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Nome</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Preço</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Duração</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <?php if($service->image): ?>
                                <img src="<?php echo e(asset($service->image)); ?>" alt="<?php echo e($service->name); ?>" class="w-12 h-12 rounded-lg object-cover">
                            <?php else: ?>
                                <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-600 text-gray-900"><?php echo e($service->name); ?></p>
                            <p class="text-xs text-gray-600"><?php echo e(Str::limit($service->description, 50)); ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-lg font-bold text-amber-600">R$ <?php echo e(number_format($service->price, 2, ',', '.')); ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900 font-500"><?php echo e($service->duration_minutes); ?> min</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?php echo e($service->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?>">
                                <?php echo e($service->is_active ? '✓ Ativo' : '✗ Inativo'); ?>

                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="/admin/servicos/<?php echo e($service->id); ?>/editar" class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition font-600">
                                    <i class="fas fa-edit mr-1"></i>Editar
                                </a>
                                <button onclick="deleteService(<?php echo e($service->id); ?>)" class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 transition font-600">
                                    <i class="fas fa-trash mr-1"></i>Deletar
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 block text-gray-300"></i>
                            Nenhum serviço cadastrado
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($services->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-200">
            <?php echo e($services->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function deleteService(id) {
        if (confirm('Tem certeza que deseja deletar este serviço?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/servicos/${id}`;
            form.innerHTML = `
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/admin/services/index.blade.php ENDPATH**/ ?>