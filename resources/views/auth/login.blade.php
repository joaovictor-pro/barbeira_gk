@extends('layouts.app')

@section('content')
<div class="min-h-screen pt-32 pb-20 bg-gradient-to-br from-gray-50 via-white to-amber-50 flex items-center justify-center">
    <div class="max-w-md w-full">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-amber-700 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-scissors text-white text-2xl"></i>
                </div>
            </div>
            <h1 class="text-4xl font-900 text-gray-900">GK Barbearia</h1>
            <p class="text-gray-600 mt-2 font-bold">Painel Administrativo</p>
            <p class="text-sm text-gray-500 mt-4">Apenas administradores e barbeiros</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
            @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-2 border-red-200 rounded-lg">
                @foreach ($errors->all() as $error)
                <p class="text-red-700 text-sm font-600">
                    <i class="fas fa-exclamation-circle mr-2"></i>{{ $error }}
                </p>
                @endforeach
            </div>
            @endif

            @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-2 border-green-200 rounded-lg">
                <p class="text-green-700 text-sm font-600">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </p>
            </div>
            @endif

            <form action="/login" method="POST" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-envelope text-amber-600 mr-2"></i>Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                        placeholder="admin@gmail.com">
                    @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-lock text-amber-600 mr-2"></i>Senha
                    </label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                        placeholder="••••••••">
                    @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-4 h-4 text-amber-600 rounded border-gray-300">
                    <label for="remember" class="ml-2 text-sm text-gray-600 font-500">
                        Lembrar-me neste computador
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full px-4 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold rounded-lg hover:shadow-lg hover:shadow-amber-500/30 transition-all duration-300 hover:scale-105">
                    <i class="fas fa-sign-in-alt mr-2"></i>Entrar
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 flex items-center">
                <div class="flex-1 border-t-2 border-gray-200"></div>
                <span class="px-3 text-xs text-gray-500 font-bold">CREDENCIAIS DE TESTE</span>
                <div class="flex-1 border-t-2 border-gray-200"></div>
            </div>

            <!-- Demo Info -->
            <div class="p-4 bg-gradient-to-br from-amber-50 to-yellow-50 border-2 border-amber-200 rounded-lg">
                <p class="text-xs font-bold text-amber-900 mb-3">
                    <i class="fas fa-info-circle text-amber-600 mr-2"></i>APENAS PARA TESTE
                </p>
                <div class="space-y-2 text-xs text-amber-800">
                    <div class="flex justify-between p-2 bg-white rounded border border-amber-200">
                        <span class="font-bold">Email:</span>
                        <span class="font-mono">admin@gmail.com</span>
                    </div>
                    <div class="flex justify-between p-2 bg-white rounded border border-amber-200">
                        <span class="font-bold">Senha:</span>
                        <span class="font-mono">12345678</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back Link -->
        <div class="text-center mt-8">
            <a href="/" class="text-amber-600 font-bold hover:text-amber-700 transition inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Voltar ao Site
            </a>
        </div>
    </div>
</div>
@endsection