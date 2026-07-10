<aside class="w-64 bg-gray-900 text-white shadow-xl fixed left-0 top-0 bottom-0 overflow-y-auto">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-lg flex items-center justify-center">
                <i class="fas fa-scissors text-white text-lg"></i>
            </div>
            <div>
                <p class="text-lg font-900">GK</p>
                <p class="text-xs font-bold text-amber-400 -mt-1">ADMIN</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="p-6 space-y-2">
        <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-amber-600' : ''); ?>">
            <i class="fas fa-chart-line w-5"></i>
            <span class="font-600">Dashboard</span>
        </a>

        <a href="/admin/agendamentos" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition <?php echo e(request()->routeIs('admin.appointments') ? 'bg-amber-600' : ''); ?>">
            <i class="fas fa-calendar-check w-5"></i>
            <span class="font-600">Agendamentos</span>
        </a>

        <?php if(auth()->user()->isAdmin()): ?>
        <a href="/admin/servicos" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition <?php echo e(request()->routeIs('admin.services*') ? 'bg-amber-600' : ''); ?>">
            <i class="fas fa-scissors w-5"></i>
            <span class="font-600">Serviços</span>
        </a>
        <?php endif; ?>

        

        

        
    </nav>

    <!-- Logout -->
    <div class="absolute bottom-0 left-0 right-0 p-6 border-t border-gray-800">
        <form action="/logout" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-600">
                <i class="fas fa-sign-out-alt w-5"></i>
                <span>Sair</span>
            </button>
        </form>
    </div>
</aside><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/layouts/admin-sidebar.blade.php ENDPATH**/ ?>