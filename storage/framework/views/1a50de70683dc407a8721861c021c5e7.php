<?php $__env->startSection('content'); ?>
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
            <?php if($errors->any()): ?>
            <div class="mb-6 p-4 bg-red-50 border-2 border-red-200 rounded-lg">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p class="text-red-700 text-sm font-600">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo e($error); ?>

                </p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>

            <?php if(session('success')): ?>
            <div class="mb-6 p-4 bg-green-50 border-2 border-green-200 rounded-lg">
                <p class="text-green-700 text-sm font-600">
                    <i class="fas fa-check-circle mr-2"></i><?php echo e(session('success')); ?>

                </p>
            </div>
            <?php endif; ?>

            <form action="/login" method="POST" class="space-y-6">
                <?php echo csrf_field(); ?>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-envelope text-amber-600 mr-2"></i>Email
                    </label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                        placeholder="admin@gmail.com">
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Senha -->
                <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                        <i class="fas fa-lock text-amber-600 mr-2"></i>Senha
                    </label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:outline-none transition"
                        placeholder="••••••••">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Para lembrar neste pc -->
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

        </div>

        <!-- Back Link -->
        <div class="text-center mt-8">
            <a href="/" class="text-amber-600 font-bold hover:text-amber-700 transition inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Voltar ao Site
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/auth/login.blade.php ENDPATH**/ ?>