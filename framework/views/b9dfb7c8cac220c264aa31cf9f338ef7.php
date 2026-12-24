<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans antialiased bg-[#0a0a1a] text-white overflow-x-hidden" style="font-family: 'Outfit', sans-serif;">
        <div class="auth-bg"></div>
        <div class="grid-overlay"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <!-- Floating particles -->
        <?php for($i = 0; $i < 15; $i++): ?>
        <div class="particle" style="left: <?php echo e(rand(5, 95)); ?>%; animation-delay: <?php echo e($i * -1.3); ?>s; animation-duration: <?php echo e(rand(15, 25)); ?>s; width: <?php echo e(rand(2, 4)); ?>px; height: <?php echo e(rand(2, 4)); ?>px;"></div>
        <?php endfor; ?>

        <div class="min-h-screen bg-transparent">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Page Heading -->
            <?php if(isset($header)): ?>
                <header class="bg-[#0f0f1e]/90 backdrop-blur-xl border border-white/10 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <?php echo e($header); ?>

                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main>
                <?php echo e($slot); ?>

            </main>
        </div>
    </body>
</html>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/layouts/app.blade.php ENDPATH**/ ?>