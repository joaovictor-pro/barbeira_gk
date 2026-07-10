<header class="bg-white shadow-sm border-b border-gray-200 p-6 ml-64">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-900 text-gray-900"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h2>
            <p class="text-sm text-gray-600 mt-1"><?php echo $__env->yieldContent('page-description', ''); ?></p>
        </div>

        <!-- User Info -->
        <div class="flex items-center gap-4">
            <div class="text-right">
                <p class="font-bold text-gray-900"><?php echo e(auth()->user()->name); ?></p>
                <p class="text-xs text-gray-600"><?php echo e(auth()->user()->role == 'admin' ? 'Administrador' : 'Barbeiro'); ?></p>
            </div>
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-white font-bold">
                <?php echo e(substr(auth()->user()->name, 0, 1)); ?>

            </div>
        </div>
    </div>
</header><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/layouts/admin-header.blade.php ENDPATH**/ ?>