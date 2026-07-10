<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('page-description', 'Bem-vindo ao painel de controle GK Barbearia'); ?>

<?php $__env->startSection('content'); ?>
<div class="ml-64 p-8">
    <!-- KPI Cards -->
    <div class="grid md:grid-cols-4 gap-6 mb-8" id="kpiCards">
        <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 hover:shadow-lg transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-2">Atendimentos Concluídos</p>
                    <p class="text-3xl font-900 text-amber-600" id="todayCount"><?php echo e(isset($completedToday) ? $completedToday : count($todayAppointments->where('status', 'completed'))); ?></p>
                    <p class="text-xs text-gray-500 mt-1">Hoje</p>
                </div>
                <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-check-circle text-amber-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 hover:shadow-lg transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-2">Ganhos Hoje</p>
                    <p class="text-3xl font-900 text-green-600" id="dailyEarnings">R$ <?php echo e(number_format($dailyEarnings, 2, ',', '.')); ?></p>
                    <p class="text-xs text-gray-500 mt-1" id="lastUpdate">Atualizado agora</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-money-bill-wave text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 hover:shadow-lg transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-2">Ganhos Semana</p>
                    <p class="text-3xl font-900 text-blue-600" id="weeklyEarnings">R$ <?php echo e(number_format($weeklyEarnings, 2, ',', '.')); ?></p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100 hover:shadow-lg transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-2">Ganhos Mês</p>
                    <p class="text-3xl font-900 text-purple-600" id="monthlyEarnings">R$ <?php echo e(number_format($monthlyEarnings, 2, ',', '.')); ?></p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Appointments -->
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Chart -->
        <div class="lg:col-span-2 bg-white rounded-xl p-6 shadow-md border border-gray-100">
            <h3 class="text-xl font-bold text-gray-900 mb-4">Ganhos da Semana</h3>
            <canvas id="earningsChart" height="80"></canvas>
        </div>

        <!-- Appointments -->
        <div class="bg-white rounded-xl p-6 shadow-md border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">Atendimentos Hoje</h3>
                <button onclick="refreshDashboard()" class="w-8 h-8 rounded-lg hover:bg-amber-100 transition flex items-center justify-center" title="Atualizar">
                    <i class="fas fa-sync text-amber-600"></i>
                </button>
            </div>
            <div class="space-y-3 max-h-96 overflow-y-auto" id="appointmentsList">
                <?php
                    $completedAppointments = $todayAppointments->where('status', 'completed');
                ?>
                <?php $__empty_1 = true; $__currentLoopData = $completedAppointments->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border-l-4 border-green-600 hover:shadow-md transition">
                    <p class="font-bold text-gray-900"><?php echo e($appointment->customer->name); ?></p>
                    <p class="text-xs text-gray-600 mt-1">
                        <i class="fas fa-clock text-green-600 mr-1"></i>
                        <?php echo e($appointment->start_time); ?> - <?php echo e($appointment->service->name); ?>

                    </p>
                    <p class="text-xs text-green-700 mt-2 font-bold">
                        <i class="fas fa-money-bill-wave text-green-600 mr-1"></i>
                        R$ <?php echo e(number_format($appointment->price, 2, ',', '.')); ?>

                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-user-circle text-amber-600 mr-1"></i>
                        <?php echo e($appointment->barber->name ?? 'N/A'); ?>

                    </p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                    <p class="text-gray-500 font-500">Nenhum atendimento concluído</p>
                    <p class="text-gray-400 text-xs mt-2">Clique em "Concluir" na área de agendamentos</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    let earningsChart = null;

    // Inicializar gráfico
    const ctx = document.getElementById('earningsChart').getContext('2d');
    earningsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chartData['labels'], 15, 512) ?>,
            datasets: [{
                label: 'Ganhos (R$)',
                data: <?php echo json_encode($chartData['data'], 15, 512) ?>,
                backgroundColor: 'rgba(245, 158, 11, 0.8)',
                borderColor: 'rgba(217, 119, 6, 1)',
                borderWidth: 2,
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(217, 119, 6, 1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { 
                        color: 'rgba(107, 114, 128, 1)',
                        font: { weight: '600' }
                    },
                    grid: {
                        color: 'rgba(229, 231, 235, 0.5)'
                    }
                },
                x: {
                    ticks: { 
                        color: 'rgba(107, 114, 128, 1)',
                        font: { weight: '600' }
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    labels: { 
                        color: 'rgba(55, 65, 81, 1)',
                        font: { weight: '600' }
                    }
                }
            }
        }
    });

    // Auto-refresh a cada 15 segundos
    setInterval(refreshDashboard, 15000);

    async function refreshDashboard() {
        try {
            const response = await fetch('/admin/dashboard-data');
            const data = await response.json();

            // Atualizar KPIs
            updateElement('todayCount', data.todayCount, false);
            updateElement('dailyEarnings', data.dailyEarnings, true);
            updateElement('weeklyEarnings', data.weeklyEarnings, true);
            updateElement('monthlyEarnings', data.monthlyEarnings, true);

            // Atualizar gráfico
            earningsChart.data.labels = data.chartData.labels;
            earningsChart.data.datasets[0].data = data.chartData.data;
            earningsChart.update();

            // Atualizar lista de agendamentos
            updateAppointmentsList(data.appointments);
            
            // Atualizar última atualização
            const now = new Date();
            document.getElementById('lastUpdate').textContent = 'Atualizado às ' + now.toLocaleTimeString('pt-BR');
        } catch (error) {
            console.error('Erro ao atualizar dashboard:', error);
        }
    }

    function updateElement(elementId, value, isMoney = false) {
        const element = document.getElementById(elementId);
        
        if (isMoney) {
            element.textContent = 'R$ ' + parseFloat(value).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } else {
            element.textContent = parseInt(value);
        }
    }

    function updateAppointmentsList(appointments) {
        const container = document.getElementById('appointmentsList');
        
        if (appointments.length === 0) {
            container.innerHTML = `
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-gray-300 text-3xl mb-2 block"></i>
                    <p class="text-gray-500 font-500">Nenhum atendimento concluído</p>
                    <p class="text-gray-400 text-xs mt-2">Clique em "Concluir" na área de agendamentos</p>
                </div>
            `;
            return;
        }

        container.innerHTML = appointments.map(app => `
            <div class="p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border-l-4 border-green-600 hover:shadow-md transition">
                <p class="font-bold text-gray-900">${app.customer_name}</p>
                <p class="text-xs text-gray-600 mt-1">
                    <i class="fas fa-clock text-green-600 mr-1"></i>
                    ${app.start_time} - ${app.service_name}
                </p>
                <p class="text-xs text-green-700 mt-2 font-bold">
                    <i class="fas fa-money-bill-wave text-green-600 mr-1"></i>
                    R$ ${parseFloat(app.price).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
                </p>
                <p class="text-xs text-gray-500 mt-2">
                    <i class="fas fa-user-circle text-amber-600 mr-1"></i>
                    ${app.barber_name}
                </p>
            </div>
        `).join('');
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>