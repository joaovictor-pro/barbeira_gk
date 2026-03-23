document.addEventListener('DOMContentLoaded', function() {
    const dateInput = document.getElementById('dateInput');
    const serviceSelect = document.getElementById('serviceSelect');
    const barberSelect = document.getElementById('barberSelect');
    const slotsContainer = document.getElementById('slotsContainer');
    const startTimeInput = document.getElementById('startTimeInput');

    // Função para carregar horários
    async function loadAvailableSlots() {
        const date = dateInput.value;
        const serviceId = serviceSelect.value;
        const barberId = barberSelect.value;

        // Verificar se todos os campos estão preenchidos
        if (!date || !serviceId || !barberId) {
            slotsContainer.innerHTML = '<p class="text-gray-400 col-span-full text-center py-8">Selecione data, serviço e barbeiro</p>';
            return;
        }

        try {
            const response = await fetch('/api/available-slots', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    date: date,
                    service_id: serviceId,
                    barber_id: barberId
                })
            });

            const data = await response.json();

            if (data.slots && data.slots.length > 0) {
                slotsContainer.innerHTML = data.slots.map(slot => `
                    <button type="button" 
                        class="slot-btn px-4 py-2 border-2 border-black text-black rounded-lg hover:bg-black hover:text-white transition font-bold"
                        data-time="${slot}">
                        ${slot}
                    </button>
                `).join('');

                // Adicionar event listeners aos slots
                document.querySelectorAll('.slot-btn').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        document.querySelectorAll('.slot-btn').forEach(b => {
                            b.classList.remove('bg-black', 'text-white');
                        });
                        this.classList.add('bg-black', 'text-white');
                        startTimeInput.value = this.dataset.time;
                    });
                });
            } else {
                slotsContainer.innerHTML = '<p class="text-red-500 col-span-full text-center py-8">Nenhum horário disponível para esta data</p>';
            }
        } catch (error) {
            console.error('Erro ao carregar horários:', error);
            slotsContainer.innerHTML = '<p class="text-red-500 col-span-full text-center py-8">Erro ao carregar horários</p>';
        }
    }

    // Event listeners
    dateInput.addEventListener('change', loadAvailableSlots);
    serviceSelect.addEventListener('change', loadAvailableSlots);
    barberSelect.addEventListener('change', loadAvailableSlots);
});