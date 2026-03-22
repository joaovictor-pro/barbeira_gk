@extends('layouts.admin')

@section('page-title', 'Detalhes do Agendamento')

@section('content')
<div class="ml-64 p-8">
    <a href="/admin/agendamentos" class="inline-flex items-center gap-2 text-amber-600 hover:text-amber-700 font-600 mb-6">
        <i class="fas fa-arrow-left"></i>Voltar
    </a>

    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Appointment Details -->
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Detalhes do Agendamento</h2>
            
            <div class="space-y-4">
                <div class="pb-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Cliente</p>
                    <p class="text-lg font-bold text-gray-900">{{ $appointment->customer->name }}</p>
                    <p class="text-sm text-gray-600">{{ $appointment->customer->phone }}</p>
                </div>

                <div class="pb-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Barbeiro</p>
                    <p class="text-lg font-bold text-gray-900">{{ $appointment->barber->name }}</p>
                </div>

                <div class="pb-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Serviço</p>
                    <p class="text-lg font-bold text-gray-900">{{ $appointment->service->name }}</p>
                    <p class="text-sm text-gray-600">Duração: {{ $appointment->service->duration_minutes }} minutos</p>
                </div>

                <div class="pb-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Data e Hora</p>
                    <p class="text-lg font-bold text-gray-900">
                        {{ $appointment->appointment_date->format('d/m/Y') }} 
                        às {{ $appointment->start_time }}
                    </p>
                </div>

                <div class="pb-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600 mb-1">Valor</p>
                    <p class="text-2xl font-bold text-amber-600">R$ {{ number_format($appointment->price, 2, ',', '.') }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600 mb-2">Status</p>
                    <select id="statusSelect" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500">
                        <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Pendente</option>
                        <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>Confirmado</option>
                        <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>Concluído</option>
                        <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                </div>
            </div>

            <button onclick="updateStatus()" class="mt-6 w-full px-4 py-3 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition font-bold">
                Atualizar Status
            </button>
        </div>

        <!-- Notes -->
        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Observações</h2>
            <textarea class="w-full h-48 px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500" placeholder="Adicione observações...">{{ $appointment->notes }}</textarea>
            <button class="mt-4 w-full px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-bold">
                Salvar Observações
            </button>
        </div>
    </div>
</div>

<script>
    function updateStatus() {
        const status = document.getElementById('statusSelect').value;
        
        fetch('{{ route("admin.appointments.update-status", $appointment->id) }}', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Status atualizado com sucesso!');
            }
        });
    }
</script>
@endsection