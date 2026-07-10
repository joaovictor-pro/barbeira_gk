@extends('layouts.admin')

@section('page-title', 'Editar Serviço')
@section('page-description', 'Edite as informações do serviço')

@section('content')
<div class="ml-64 p-8">
    <div class="max-w-2xl">
        <a href="/admin/servicos" class="inline-flex items-center gap-2 text-amber-600 hover:text-amber-700 font-600 mb-6">
            <i class="fas fa-arrow-left"></i>Voltar
        </a>

        <div class="bg-white rounded-xl shadow-md border border-gray-100 p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Editar Serviço</h2>

            @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-2 border-red-200 rounded-lg">
                @foreach ($errors->all() as $error)
                <p class="text-red-700 text-sm font-600">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $error }}
                </p>
                @endforeach
            </div>
            @endif

            <form action="/admin/servicos/{{ $service->id }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nome -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-scissors text-amber-600 mr-2"></i>Nome do Serviço
                    </label>
                    <input type="text" name="name" value="{{ old('name', $service->name) }}" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                        placeholder="Ex: Corte Normal, Pigmentação, etc">
                </div>

                <!-- Descrição -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-align-left text-amber-600 mr-2"></i>Descrição (Opcional)
                    </label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                        placeholder="Descreva o serviço...">{{ old('description', $service->description) }}</textarea>
                </div>

                <!-- Preço -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-money-bill-wave text-amber-600 mr-2"></i>Preço (R$)
                    </label>
                    <input type="number" name="price" value="{{ old('price', $service->price) }}" step="0.01" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                        placeholder="0.00">
                </div>

                <!-- Duração -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-clock text-amber-600 mr-2"></i>Duração (Minutos)
                    </label>
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                        placeholder="30">
                </div>

                <!-- Imagem -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-image text-amber-600 mr-2"></i>Foto do Serviço (Opcional)
                    </label>
                    
                    @if($service->image)
                    <div class="mb-4">
                        <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" class="w-48 h-48 rounded-lg object-cover">
                        <p class="text-xs text-gray-500 mt-2">Imagem atual</p>
                    </div>
                    @endif

                    <div class="relative">
                        <input type="file" name="image" id="imageInput" accept="image/*"
                            class="hidden"
                            onchange="previewImage(this)">
                        <label for="imageInput" class="block w-full px-4 py-8 border-2 border-dashed border-gray-300 rounded-lg hover:border-amber-500 transition cursor-pointer text-center bg-gray-50 hover:bg-amber-50">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 block"></i>
                            <p class="text-gray-600 font-500">Clique para atualizar a foto</p>
                            <p class="text-xs text-gray-500">Máximo 2MB - JPEG, PNG, GIF</p>
                        </label>
                        <img id="imagePreview" src="" alt="Preview" class="hidden mt-4 w-full max-w-xs rounded-lg">
                    </div>
                </div>

                <!-- Ativo -->
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" {{ $service->is_active ? 'checked' : '' }}
                        class="w-4 h-4 text-amber-600 rounded">
                    <label for="is_active" class="text-sm font-500 text-gray-700">
                        <i class="fas fa-check-circle text-amber-600 mr-1"></i>Serviço ativo
                    </label>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold rounded-lg hover:shadow-lg hover:shadow-amber-500/30 transition-all">
                        <i class="fas fa-save mr-2"></i>Atualizar Serviço
                    </button>
                    <a href="/admin/servicos" class="flex-1 px-6 py-3 border-2 border-gray-200 text-gray-700 font-bold rounded-lg hover:bg-gray-50 transition-all text-center">
                        <i class="fas fa-times mr-2"></i>Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection