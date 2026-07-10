@extends('layouts.admin')

@section('page-title', 'Serviços')
@section('page-description', 'Gerencie os serviços oferecidos')

@section('content')
<div class="ml-64 p-8">
    <!-- Alert -->
    @if (session('success'))
    <div class="mb-6 p-4 bg-green-50 border-2 border-green-200 rounded-lg">
        <p class="text-green-700 font-600">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </p>
    </div>
    @endif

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
                    @forelse($services as $service)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            @if($service->image)
                                <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" class="w-12 h-12 rounded-lg object-cover">
                            @else
                                <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-600 text-gray-900">{{ $service->name }}</p>
                            <p class="text-xs text-gray-600">{{ Str::limit($service->description, 50) }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-lg font-bold text-amber-600">R$ {{ number_format($service->price, 2, ',', '.') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900 font-500">{{ $service->duration_minutes }} min</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $service->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $service->is_active ? '✓ Ativo' : '✗ Inativo' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="/admin/servicos/{{ $service->id }}/editar" class="px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition font-600">
                                    <i class="fas fa-edit mr-1"></i>Editar
                                </a>
                                <button onclick="deleteService({{ $service->id }})" class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 transition font-600">
                                    <i class="fas fa-trash mr-1"></i>Deletar
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 block text-gray-300"></i>
                            Nenhum serviço cadastrado
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($services->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $services->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    function deleteService(id) {
        if (confirm('Tem certeza que deseja deletar este serviço?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/servicos/${id}`;
            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endsection