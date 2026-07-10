<?php $__env->startSection('page-title', 'Agendamentos'); ?>
<?php $__env->startSection('page-description', 'Gerencie todos os agendamentos'); ?>

<?php $__env->startSection('content'); ?>
<div class="ml-64 p-8">
    <!-- Alert Container -->
    <div id="alertContainer" class="mb-6"></div>

    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Lista de Agendamentos</h2>
            <a href="/agendar" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition font-600">
                <i class="fas fa-plus mr-2"></i>Novo Agendamento
            </a>
        </div>

        <!-- Filters -->
        <div class="p-6 border-b border-gray-100 bg-gray-50 flex gap-4">
            <select id="statusFilter" onchange="filterByStatus()" class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500">
                <option value="">Todos os Status</option>
                <option value="pending">Pendente</option>
                <option value="confirmed">Confirmado</option>
                <option value="in_progress">Em Andamento</option>
                <option value="completed">Concluído</option>
                <option value="cancelled">Cancelado</option>
            </select>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Cliente</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Serviço</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Valor</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Data</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Hora</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Barbeiro</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="appointmentsTable">
                    <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition" data-status="<?php echo e($appointment->status); ?>" data-id="<?php echo e($appointment->id); ?>">
                        <td class="px-6 py-4">
                            <p class="font-600 text-gray-900"><?php echo e($appointment->customer->name); ?></p>
                            <p class="text-xs text-gray-600"><?php echo e($appointment->customer->phone); ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900 font-500"><?php echo e($appointment->service->name); ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-lg font-bold text-amber-600">R$ <?php echo e(number_format($appointment->price, 2, ',', '.')); ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <?php echo e(\Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y')); ?>

                        </td>
                        <td class="px-6 py-4 font-600"><?php echo e($appointment->start_time); ?></td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900"><?php echo e($appointment->barber->name); ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                <?php if($appointment->status == 'pending'): ?> bg-yellow-100 text-yellow-700
                                <?php elseif($appointment->status == 'confirmed'): ?> bg-blue-100 text-blue-700
                                <?php elseif($appointment->status == 'in_progress'): ?> bg-purple-100 text-purple-700
                                <?php elseif($appointment->status == 'completed'): ?> bg-green-100 text-green-700
                                <?php elseif($appointment->status == 'cancelled'): ?> bg-red-100 text-red-700
                                <?php endif; ?>
                            ">
                                <?php if($appointment->status == 'pending'): ?>
                                    ⏳ Pendente
                                <?php elseif($appointment->status == 'confirmed'): ?>
                                    ✓ Confirmado
                                <?php elseif($appointment->status == 'in_progress'): ?>
                                    ⚙️ Em Andamento
                                <?php elseif($appointment->status == 'completed'): ?>
                                    ✅ Concluído
                                <?php elseif($appointment->status == 'cancelled'): ?>
                                    ✗ Cancelado
                                <?php endif; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <?php if($appointment->status != 'completed' && $appointment->status != 'cancelled'): ?>
                                    <button onclick="confirmAppointment(<?php echo e($appointment->id); ?>, <?php echo e($appointment->price); ?>)" class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded hover:bg-green-200 transition font-600 whitespace-nowrap">
                                        <i class="fas fa-check mr-1"></i>Concluir
                                    </button>
                                <?php endif; ?>
                                
                                <?php if($appointment->status != 'cancelled' && $appointment->status != 'completed'): ?>
                                    <button onclick="cancelAppointment(<?php echo e($appointment->id); ?>)" class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 transition font-600">
                                        <i class="fas fa-times mr-1"></i>Cancelar
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 block text-gray-300"></i>
                            Nenhum agendamento encontrado
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($appointments->hasPages()): ?>
        <div class="px-6 py-4 border-t border-gray-200">
            <?php echo e($appointments->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function showAlert(type, message, duration = 5000) {
        const alertContainer = document.getElementById('alertContainer');
        
        let bgColor, borderColor, textColor, icon;
        
        if (type === 'success') {
            bgColor = 'bg-green-50';
            borderColor = 'border-green-200';
            textColor = 'text-green-700';
            icon = 'fas fa-check-circle';
        } else if (type === 'error') {
            bgColor = 'bg-red-50';
            borderColor = 'border-red-200';
            textColor = 'text-red-700';
            icon = 'fas fa-exclamation-circle';
        } else {
            bgColor = 'bg-blue-50';
            borderColor = 'border-blue-200';
            textColor = 'text-blue-700';
            icon = 'fas fa-info-circle';
        }
        
        const alert = document.createElement('div');
        alert.className = `p-4 ${bgColor} border-2 ${borderColor} rounded-lg animate-slideInDown`;
        alert.innerHTML = `
            <p class="${textColor} font-600">
                <i class="${icon} mr-2"></i>${message}
            </p>
        `;
        
        alertContainer.appendChild(alert);
        
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            setTimeout(() => alert.remove(), 300);
        }, duration);
    }

    async function confirmAppointment(appointmentId, price) {
        if (confirm(`Confirmar que o atendamento foi realizado?\n\nValor: R$ ${(price).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`)) {
            try {
                const response = await fetch(`/admin/agendamentos/${appointmentId}/confirm`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('success', `✅ ${data.message}`, 3000);
                    
                    // Atualizar linha da tabela
                    const row = document.querySelector(`tr[data-id="${appointmentId}"]`);
                    if (row) {
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    }
                } else {
                    showAlert('error', `❌ ${data.message}`);
                }
            } catch (error) {
                console.error('Erro:', error);
                showAlert('error', '❌ Erro ao processar requisição');
            }
        }
    }

    async function cancelAppointment(appointmentId) {
        if (confirm('Tem certeza que deseja cancelar este agendamento?')) {
            try {
                const response = await fetch(`/admin/agendamentos/${appointmentId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({ status: 'cancelled' })
                });

                const data = await response.json();
                if (data.success) {
                    showAlert('success', '✅ Agendamento cancelado.');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showAlert('error', '❌ Erro ao cancelar');
                }
            } catch (error) {
                console.error('Erro:', error);
                showAlert('error', '❌ Erro ao processar requisição');
            }
        }
    }

    function filterByStatus() {
        const status = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('#appointmentsTable tr');
        
        rows.forEach(row => {
            if (!status || row.getAttribute('data-status') === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>

<style>
    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-slideInDown {
        animation: slideInDown 0.3s ease-out;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/admin/appointments.blade.php ENDPATH**/ ?>