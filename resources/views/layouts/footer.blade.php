<footer class="bg-gray-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-12 mb-12">
            <!-- Brand -->
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-scissors text-white text-lg"></i>
                    </div>
                    <div>
                        <p class="text-lg font-900">GK</p>
                        <p class="text-xs font-bold text-amber-400 -mt-1">BARBEARIA</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm">Tradição e excelência desde 2020</p>
            </div>

            <!-- Links -->
            <div>
                <h3 class="font-bold mb-4 text-white">Menu</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="/" class="hover:text-amber-400 transition">Home</a></li>
                    <li><a href="/#servicos" class="hover:text-amber-400 transition">Serviços</a></li>
                    <li><a href="/#galeria" class="hover:text-amber-400 transition">Galeria</a></li>
                    <li><a href="/#contato" class="hover:text-amber-400 transition">Contato</a></li>
                </ul>
            </div>

            <!-- Hours -->
            <div>
                <h3 class="font-bold mb-4 text-white">Horários</h3>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>Seg - Sex: 09:00 - 20:00</li>
                    <li>Sábado: 08:00 - 18:00</li>
                    <li>Domingo: 09:00 - 14:00</li>
                </ul>
            </div>

            <!-- Social -->
            <div>
                <h3 class="font-bold mb-4 text-white">Acesso</h3>
                <ul class="space-y-2">
                    @auth
                        @if(auth()->user()->isBarber() || auth()->user()->isAdmin())
                            <li><a href="/admin/dashboard" class="text-gray-400 hover:text-amber-400 transition text-sm flex items-center gap-2">
                                <i class="fas fa-chart-line"></i>Dashboard Admin
                            </a></li>
                        @endif
                        <li><form action="/logout" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-400 hover:text-amber-400 transition text-sm flex items-center gap-2">
                                <i class="fas fa-sign-out-alt"></i>Sair
                            </button>
                        </form></li>
                    @else
                        <li><a href="/login" class="text-gray-400 hover:text-amber-400 transition text-sm flex items-center gap-2">
                            <i class="fas fa-sign-in-alt"></i>Login Admin
                        </a></li>
                    @endauth
                    <li><a href="/agendar" class="text-amber-400 hover:text-amber-300 transition text-sm font-bold flex items-center gap-2">
                        <i class="fas fa-calendar-check"></i>Agendar
                    </a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom -->
        <div class="border-t border-gray-800 pt-8">
            <p class="text-center text-gray-500 text-sm">
                &copy; 2024 <span class="text-amber-400 font-bold">GK BARBEARIA</span>. Todos os direitos reservados.
            </p>
        </div>
    </div>
</footer>