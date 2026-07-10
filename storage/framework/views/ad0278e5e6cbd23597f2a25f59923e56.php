<?php $__env->startSection('content'); ?>
    <div class="pt-32 pb-20 bg-gradient-to-br from-gray-50 via-white to-amber-50">
        <div class="max-w-2xl mx-auto px-6">
            <!-- Header -->
            <div class="text-center mb-12">
                <span class="text-amber-600 font-bold uppercase text-sm">AGENDE SEU HORÁRIO</span>
                <h1 class="text-4xl lg:text-5xl font-900 text-gray-900 mt-2">Marque seu Agendamento</h1>
                <p class="text-lg text-gray-600 max-w-lg mx-auto mt-4">Preencha os dados abaixo para agendar na GK Barbearia
                </p>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                <form id="appointmentForm" class="space-y-6">
                    <?php echo csrf_field(); ?>

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            <i class="fas fa-user text-amber-600 mr-2"></i>Seu Nome
                        </label>
                        <input type="text" name="name" id="nameInput" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                            placeholder="Digite seu nome completo">
                        <span class="text-red-500 text-sm error-message hidden"></span>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            <i class="fas fa-phone text-amber-600 mr-2"></i>Seu Telefone
                        </label>
                        <input type="text" name="phone" id="phoneInput" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                            placeholder="Apenas números: 11999999999">
                        <span class="text-gray-600 text-xs mt-1">Usaremos para contato e WhatsApp</span>
                        <span class="text-red-500 text-sm error-message hidden"></span>
                    </div>

                    <!-- Service -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            <i class="fas fa-scissors text-amber-600 mr-2"></i>Serviço Desejado
                        </label>
                        <select name="service_id" id="serviceSelect" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition">
                            <option value="">Selecione um serviço</option>
                            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($service->id); ?>">
                                    <?php echo e($service->name); ?> - R$ <?php echo e(number_format($service->price, 2, ',', '.')); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <span class="text-red-500 text-sm error-message hidden"></span>
                    </div>

                    <!-- Barber -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            <i class="fas fa-user-tie text-amber-600 mr-2"></i>Barbeiro
                        </label>
                        <select name="barber_id" id="barberSelect" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition">
                            <option value="">Selecione um barbeiro</option>
                            <?php $__currentLoopData = $barbers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barber): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($barber->id); ?>"><?php echo e($barber->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <span class="text-red-500 text-sm error-message hidden"></span>
                    </div>

                    <!-- Date -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-2">
                            <i class="fas fa-calendar text-amber-600 mr-2"></i>Data
                        </label>
                        <input type="date" name="appointment_date" id="dateInput" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition">
                        <span class="text-red-500 text-sm error-message hidden"></span>
                    </div>

                    <!-- Time Slots -->
                    <div>
                        <label class="block text-sm font-bold text-gray-900 mb-3">
                            <i class="fas fa-clock text-amber-600 mr-2"></i>Horário Disponível
                        </label>
                        <div id="slotsContainer" class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                            <p class="text-gray-400 col-span-full text-center py-8">Selecione data, serviço e barbeiro</p>
                        </div>
                        <input type="hidden" name="start_time" id="startTimeInput">
                        <span class="text-red-500 text-sm error-message hidden"></span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full px-6 py-4 bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold rounded-lg hover:shadow-lg hover:shadow-amber-500/30 transition-all duration-300 hover:scale-105">
                        <span id="submitText" class="flex items-center justify-center gap-2">
                            <i class="fas fa-calendar-check"></i>
                            CONFIRMAR AGENDAMENTO
                        </span>
                        <span id="loadingSpinner" class="hidden flex items-center justify-center gap-2">
                            <i class="fas fa-spinner fa-spin"></i>Processando...
                        </span>
                    </button>
                </form>

                <!-- Info Box -->
                <div class="mt-8 p-4 bg-amber-50 border-2 border-amber-200 rounded-lg">
                    <p class="text-sm text-amber-900">
                        <i class="fas fa-info-circle text-amber-600 mr-2"></i>
                        <strong>Confirmaremos seu agendamento por WhatsApp</strong>. Certifique-se de que o número está
                        correto!
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Define data mínima como hoje
        document.addEventListener('DOMContentLoaded', function () {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('dateInput').setAttribute('min', today);
        });

        // Formatar apenas números no telefone
        document.getElementById('phoneInput').addEventListener('input', function (e) {
            this.value = this.value.replace(/\D/g, '');
        });

        // Carregar horários ao mudar data/barbeiro/serviço
        document.getElementById('dateInput').addEventListener('change', loadSlots);
        document.getElementById('barberSelect').addEventListener('change', loadSlots);
        document.getElementById('serviceSelect').addEventListener('change', loadSlots);

        async function loadSlots() {
            const date = document.getElementById('dateInput').value;
            const barberId = document.getElementById('barberSelect').value;
            const serviceId = document.getElementById('serviceSelect').value;
            const container = document.getElementById('slotsContainer');

            if (!date || !barberId || !serviceId) {
                container.innerHTML = '<p class="text-gray-400 col-span-full text-center py-8">Selecione data, serviço e barbeiro</p>';
                return;
            }

            try {
                const response = await fetch(`/api/slots?date=${date}&barber_id=${barberId}&service_id=${serviceId}`);
                const data = await response.json();

                if (data.slots.length === 0) {
                    container.innerHTML = '<p class="text-gray-400 col-span-full text-center py-8">Nenhum horário disponível</p>';
                    return;
                }

                container.innerHTML = data.slots.map(slot => `
                <button type="button" class="px-3 py-2 border-2 border-gray-200 rounded-lg hover:border-amber-500 hover:bg-amber-50 transition slot-btn font-600" data-time="${slot}">
                    ${slot}
                </button>
            `).join('');

                document.querySelectorAll('.slot-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        document.querySelectorAll('.slot-btn').forEach(b => {
                            b.classList.remove('border-amber-500', 'bg-amber-500', 'text-white');
                            b.classList.add('border-gray-200');
                        });
                        btn.classList.remove('border-gray-200');
                        btn.classList.add('border-amber-500', 'bg-amber-500', 'text-white');
                        document.getElementById('startTimeInput').value = btn.dataset.time;
                    });
                });
            } catch (error) {
                console.error('Erro:', error);
                container.innerHTML = '<p class="text-red-500 col-span-full text-center py-8">Erro ao carregar horários</p>';
            }
        }

        // Submeter formulário
        document.getElementById('appointmentForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = e.target.querySelector('button[type="submit"]');
            const submitText = document.getElementById('submitText');
            const loadingSpinner = document.getElementById('loadingSpinner');

            submitBtn.disabled = true;
            submitText.classList.add('hidden');
            loadingSpinner.classList.remove('hidden');

            try {
                const formData = new FormData(e.target);

                // Adicionar email (pode ser obtido do telefone ou deixar vazio)
                formData.append('email', '');
                formData.append('phone_whatsapp', formData.get('phone'));

                const response = await fetch('/agendar', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    // Mostrar mensagem de sucesso
                    alert('✅ Agendamento confirmado! Você será redirecionado para o WhatsApp.');

                    // Redirecionar para WhatsApp
                    window.open(data.whatsapp_link, '_blank');

                    // Limpar formulário
                    e.target.reset();
                    document.getElementById('slotsContainer').innerHTML = '<p class="text-gray-400 col-span-full text-center py-8">Selecione data, serviço e barbeiro</p>';
                } else {
                    alert('❌ Erro ao agendar. Tente novamente.');
                }
            } catch (error) {
                console.error('Erro:', error);
                alert('❌ Erro ao processar agendamento.');
            } finally {
                submitBtn.disabled = false;
                submitText.classList.remove('hidden');
                loadingSpinner.classList.add('hidden');
            }
        });
    </script>

    <style>
        input[type="date"] {
            font-family: 'Inter', sans-serif;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/appointments/create.blade.php ENDPATH**/ ?>