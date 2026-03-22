@extends('layouts.admin')

@section('page-title', 'Agendamentos')
@section('page-description', 'Gerencie todos os agendamentos')

@section('content')
<div class="ml-64 p-8">
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Lista de Agendamentos</h2>
            <a href="/agendar" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition font-600">
                <i class="fas fa-plus mr-2"></i>Novo Agendamento
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Cliente</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Serviço</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Data</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Hora</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-bold text-gray-700">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($appointments as $appointment)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <p class="font-600 text-gray-900">{{ $appointment->customer->name }}</p>
                            <p class="text-xs text-gray-600">{{ $appointment->customer->phone }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900">{{ $appointment->service->name }}</p>
                            <p class="text-xs text-gray-600">R$ {{ number_format($appointment->price, 2, ',', '.') }}</p>
                        </td>
                        <td class="px-6 py-4">{{ $appointment->appointment_date->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">{{ $appointment->start_time }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                @if($appointment->status == 'pending') bg-yellow-100 text-yellow-700
                                @elseif($appointment->status == 'confirmed') bg-blue-100 text-blue-700
                                @elseif($appointment->status == 'completed') bg-green-100 text-green-700
                                @elseif($appointment->status == 'cancelled') bg-red-100 text-red-700
                                @endif
                            ">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <button class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition font-600">
                                    Editar
                                </button>
                                <button class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 transition font-600">
                                    Cancelar
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 block text-gray-300"></i>
                            Nenhum agendamento encontrado
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $appointments->links() }}
        </div>
    </div>
</div>
@endsection