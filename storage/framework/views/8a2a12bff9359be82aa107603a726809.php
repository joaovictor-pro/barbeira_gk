<header class="fixed top-0 left-0 right-0 z-50 bg-white shadow-sm border-b border-gray-100">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Logo -->
        <a href="/" class="flex items-center gap-2 group">
                <div class="relative">
                    <div class="w-12 h-12 bg-black rounded-lg flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow overflow-hidden border border-black">
                        <img src="<?php echo e(asset('images/Karol.jpg')); ?>" alt="GK Barbearia Logo" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="flex flex-col">
                    <span class="text-lg font-900 text-black">GK</span>
                     <span class="text-xs font-bold text-amber-600 -mt-1">BARBEARIA</span>
                </div>
</a>

        <!-- Desktop Navigation -->
        <div class="hidden lg:flex items-center gap-8">
            <a href="/" class="text-gray-700 font-500 hover:text-amber-600 transition relative group">
                Home
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-600 group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="/#servicos" class="text-gray-700 font-500 hover:text-amber-600 transition relative group">
                Serviços
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-600 group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="/#galeria" class="text-gray-700 font-500 hover:text-amber-600 transition relative group">
                Galeria
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-600 group-hover:w-full transition-all duration-300"></span>
            </a>
            <a href="/#contato" class="text-gray-700 font-500 hover:text-amber-600 transition relative group">
                Contato
                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-amber-600 group-hover:w-full transition-all duration-300"></span>
            </a>
        </div>

        <!-- Right Actions -->
        <div class="flex items-center gap-3">
            <!-- Book Button -->
            <a href="/agendar" class="hidden sm:inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold rounded-lg hover:shadow-lg hover:shadow-amber-500/30 transition-all duration-300 hover:scale-105">
                <i class="fas fa-calendar-check"></i>
                AGENDAR
            </a>

            <!-- User Menu or Login Button -->
            <?php if(auth()->guard()->check()): ?>
                <div class="relative group">
                    <button class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-500 to-amber-600 text-white flex items-center justify-center font-bold hover:shadow-lg transition">
                        <?php echo e(substr(auth()->user()->name, 0, 1)); ?>

                    </button>
                    <div class="absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-xl shadow-xl hidden group-hover:block">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-sm font-600 text-gray-900"><?php echo e(auth()->user()->name); ?></p>
                            <p class="text-xs text-gray-500"><?php echo e(auth()->user()->isAdmin() ? 'Administrador' : 'Barbeiro'); ?></p>
                        </div>
                        <?php if(auth()->user()->isBarber() || auth()->user()->isAdmin()): ?>
                            <a href="/admin/dashboard" class="block px-4 py-3 text-gray-700 hover:bg-amber-50 transition font-medium">
                                <i class="fas fa-chart-line mr-2 text-amber-600"></i>Dashboard
                            </a>
                        <?php endif; ?>
                        <form action="/logout" method="POST" class="border-t border-gray-100">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full text-left px-4 py-3 text-gray-700 hover:bg-red-50 transition font-medium">
                                <i class="fas fa-sign-out-alt mr-2 text-red-600"></i>Sair
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a href="/login" class="hidden sm:inline-flex items-center gap-2 px-6 py-2.5 border-2 border-amber-600 text-amber-600 font-bold rounded-lg hover:bg-amber-50 transition-all duration-300">
                    <i class="fas fa-sign-in-alt"></i>
                    LOGIN
                </a>
            <?php endif; ?>

            <!-- Mobile Menu -->
            <button id="mobileMenuBtn" class="lg:hidden w-10 h-10 flex items-center justify-center">
                <i class="fas fa-bars text-gray-900 text-xl"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden lg:hidden bg-white border-t border-gray-100 px-6 py-4 space-y-3">
        <a href="/" class="block text-gray-700 font-500 hover:text-amber-600">Home</a>
        <a href="/#servicos" class="block text-gray-700 font-500 hover:text-amber-600">Serviços</a>
        <a href="/#galeria" class="block text-gray-700 font-500 hover:text-amber-600">Galeria</a>
        <a href="/#contato" class="block text-gray-700 font-500 hover:text-amber-600">Contato</a>
        <a href="/agendar" class="block w-full px-6 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold rounded-lg text-center">AGENDAR</a>
        
        <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->isBarber() || auth()->user()->isAdmin()): ?>
                <a href="/admin/dashboard" class="block w-full px-6 py-2.5 border-2 border-amber-600 text-amber-600 font-bold rounded-lg text-center">DASHBOARD</a>
            <?php endif; ?>
            <form action="/logout" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="block w-full px-6 py-2.5 bg-red-600 text-white font-bold rounded-lg">SAIR</button>
            </form>
        <?php else: ?>
            <a href="/login" class="block w-full px-6 py-2.5 border-2 border-amber-600 text-amber-600 font-bold rounded-lg text-center">LOGIN</a>
        <?php endif; ?>
    </div>
</header>

<script>
    document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
</script><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>