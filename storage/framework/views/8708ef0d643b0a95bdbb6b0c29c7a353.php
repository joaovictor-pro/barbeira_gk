<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="pt-32 pb-20 bg-gradient-to-br from-gray-50 via-white to-amber-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="space-y-8">
                <div class="inline-block">
                    <span class="px-4 py-2 bg-amber-100 text-amber-700 font-bold text-sm rounded-full">✨ DESDE 2020</span>
                </div>

                <h1 class="text-5xl lg:text-6xl font-900 leading-tight text-gray-900">
                    GK
                    <br>
                    <span class="bg-gradient-to-r from-amber-500 to-amber-700 bg-clip-text text-transparent">Barbearia</span>
                </h1>

                <p class="text-lg text-gray-600 leading-relaxed max-w-lg">
                    Experiência premium em cuidados masculinos com profissionais especializados e ambiente de classe mundial.
                </p>

                <div class="flex gap-4 flex-wrap">
                    <a href="/agendar" class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold rounded-lg hover:shadow-lg hover:shadow-amber-500/30 transition-all hover:scale-105">
                        <i class="fas fa-calendar-check"></i>
                        Agendar Agora
                    </a>
                    <a href="/#servicos" class="inline-flex items-center gap-2 px-8 py-3 border-2 border-amber-600 text-amber-600 font-bold rounded-lg hover:bg-amber-50 transition">
                        <i class="fas fa-arrow-down"></i>
                        Ver Serviços
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div>
                        <p class="text-3xl font-900 text-amber-600">4+</p>
                        <p class="text-sm text-gray-600">Anos de Tradição</p>
                    </div>
                    <div>
                        <p class="text-3xl font-900 text-amber-600">1k+</p>
                        <p class="text-sm text-gray-600">Clientes Felizes</p>
                    </div>
                    <div>
                        <p class="text-3xl font-900 text-amber-600">5★</p>
                        <p class="text-sm text-gray-600">Avaliação</p>
                    </div>
                </div>
            </div>

            <!-- Right Image -->
            <div class="relative hidden lg:block">
                <div class="relative overflow-hidden rounded-3xl shadow-2xl h-96">
                    <img src="images/Karol.jpg"
                        alt="GK Barbearia Premium"
                        class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                </div>

                <!-- Floating Card -->
                <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-xl p-6 border border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center text-white font-bold">
                            ⭐
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">4.9/5</p>
                            <p class="text-xs text-gray-600">500+ Avaliações</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="sobre" class="py-20 bg-white">
    <!-- About Section -->
    <section id="sobre" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-12 items-center">

                <!-- Video -->
                <div class="relative hidden lg:block order-2">
                    <div class="aspect-video rounded-2xl overflow-hidden shadow-2xl">

                        <video
                            class="w-full h-full object-cover"
                            autoplay
                            muted
                            loop
                            playsinline>

                            <source src="<?php echo e(asset('videos/barbearia.mp4')); ?>" type="video/mp4">

                            Seu navegador não suporta vídeo.
                        </video>

                    </div>
                </div>

                <!-- Content -->
                <div class="space-y-6">
                    <div>
                        <span class="text-amber-600 font-bold uppercase text-sm">CONHEÇA GK</span>
                        <h2 class="text-4xl lg:text-5xl font-900 text-gray-900 mt-2">4 Anos de Excelência</h2>
                    </div>

                    <p class="text-lg text-gray-600 leading-relaxed">
                        Somos a barbearia mais inovadora da região, dedicada a oferecer os melhores serviços de cuidados com barba e cabelo masculino desde 2020. Nossa equipe é altamente qualificada e sempre atenta às tendências.
                    </p>

                    <!-- Features -->
                    <div class="space-y-4">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-crown text-amber-600 text-lg"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">Profissionais Especializados</p>
                                <p class="text-sm text-gray-600">Equipe com cursos contínuos e certificações</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-gem text-amber-600 text-lg"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">Ambiente Premium</p>
                                <p class="text-sm text-gray-600">Espaço moderno, aconchegante e bem equipado</p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-handshake text-amber-600 text-lg"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">Atendimento Premium</p>
                                <p class="text-sm text-gray-600">Cada cliente recebe atenção personalizada</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="servicos" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-amber-600 font-bold uppercase text-sm">NOSSOS SERVIÇOS</span>
                <h2 class="text-4xl lg:text-5xl font-900 text-gray-900 mt-2 mb-4">Cuidados Premium para Você</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Oferecemos serviços especializados com acabamento profissional</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-amber-200">

                    <!-- Icon/Image -->
                    <div class="w-64 h-64 bg-gradient-to-br from-amber-100 to-amber-50 rounded-2xl flex items-center justify-center mb-6 group-hover:from-amber-200 transition-all overflow-hidden shadow-lg">
                        <?php if($service->image): ?>
                        <img src="<?php echo e(asset($service->image)); ?>" alt="<?php echo e($service->name); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                        <i class="fas fa-scissors text-amber-600 text-5xl"></i>
                        <?php endif; ?>
                    </div>

                    <!-- Content -->
                    <h3 class="text-xl font-bold text-gray-900 mb-3"><?php echo e($service->name); ?></h3>
                    <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                        <?php echo e($service->description ?? 'Serviço profissional com os melhores acabamentos'); ?>

                    </p>

                    <!-- Footer -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="text-2xl font-bold text-amber-600">
                            R$ <?php echo e(number_format($service->price, 2, ',', '.')); ?>

                        </div>
                        <a href="/agendar?service=<?php echo e($service->id); ?>" class="w-10 h-10 bg-amber-600 text-white rounded-lg flex items-center justify-center group-hover:bg-amber-700 transition">
                            <i class="fas fa-arrow-right text-sm"></i>
                        </a>
                    </div>

                    <!-- Duration -->
                    <div class="mt-4 text-xs text-gray-500">
                        <i class="fas fa-clock text-amber-600 mr-1"></i><?php echo e($service->duration_minutes); ?> minutos
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Seção da Galeria-->
    <section id="galeria" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-amber-600 font-bold uppercase text-sm">PORTFOLIO</span>
                <h2 class="text-4xl lg:text-5xl font-900 text-gray-900 mt-2">Nossos Trabalhos</h2>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php
                $imagens = [
                'Corte.png',
                'Luzes.png',
                'Nevou.png',
                'pigmentação.png',
                'pretin.png',
                'Reflexo.png',
                'serviços_nevou.png',
                'Vermelhão.png',
                ];
                ?>

                <?php $__currentLoopData = $imagens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $imagem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="group relative rounded-2xl overflow-hidden bg-gray-200 h-80 cursor-pointer shadow-md hover:shadow-2xl transition-all duration-300">
                    <img src="<?php echo e(asset('images/' . $imagem)); ?>"
                        alt="Corte <?php echo e($index + 1); ?>"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 brightness-90 group-hover:brightness-100">

                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-6">
                        <div>
                            <p class="text-amber-400 font-bold">Corte Premium</p>
                            <p class="text-white text-sm">Trabalho especializado</p>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


            </div>

            <div class="text-center mt-12">
                <a href="#" class="inline-flex items-center gap-2 px-8 py-3 border-2 border-amber-600 text-amber-600 font-bold rounded-lg hover:bg-amber-50 transition">
                    <i class="fas fa-images"></i>VER MAIS TRABALHOS
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-amber-600 to-amber-700 text-white">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-4xl lg:text-5xl font-900 mb-6">Pronto para transformar seu visual?</h2>
            <p class="text-lg mb-8 text-amber-50">Agende seu horário agora e experimente o melhor em cuidados masculinos</p>
            <a href="/agendar" class="inline-flex items-center gap-2 px-10 py-4 bg-white text-amber-600 font-bold rounded-lg hover:shadow-lg hover:shadow-white/20 transition-all hover:scale-105">
                <i class="fas fa-calendar-check"></i>AGENDAR HORÁRIO
            </a>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contato" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Phone -->
                <div class="bg-white rounded-2xl p-8 shadow-md text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-amber-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Telefone</h3>
                    <p class="text-gray-600">(31) 982502604</p>
                </div>

                <!-- Email -->
                <div class="bg-white rounded-2xl p-8 shadow-md text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-amber-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Email</h3>
                    <p class="text-gray-600">contato@gkbarbearia.com</p>
                </div>

                <!-- Location -->
                <div class="bg-white rounded-2xl p-8 shadow-md text-center hover:shadow-lg transition">
                    <div class="w-14 h-14 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-amber-600 text-xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Localização</h3>
                    <p class="text-gray-600">Rua das Flores, 123 - SP</p>
                </div>
            </div>
        </div>
    </section>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Montserrat', sans-serif;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\laragon\www\Barbearia_GK-main\resources\views/home/index.blade.php ENDPATH**/ ?>