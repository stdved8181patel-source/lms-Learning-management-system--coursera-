<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Student LMS - Master Your Future</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .gradient-text { 
                background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); 
                -webkit-background-clip: text; 
                -webkit-text-fill-color: transparent; 
            }
            .glass-panel {
                background: rgba(15, 15, 30, 0.7);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            }
        </style>
    </head>
    <body class="bg-[#0a0a1a] text-white antialiased overflow-x-hidden selection:bg-indigo-500 selection:text-white">

        <!-- Animated Background Effects -->
        <div class="auth-bg"></div>
        <div class="grid-overlay"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <!-- Floating particles -->
        <?php for($i = 0; $i < 15; $i++): ?>
        <div class="particle" style="left: <?php echo e(rand(5, 95)); ?>%; animation-delay: <?php echo e($i * -1.3); ?>s; animation-duration: <?php echo e(rand(15, 25)); ?>s; width: <?php echo e(rand(2, 4)); ?>px; height: <?php echo e(rand(2, 4)); ?>px;"></div>
        <?php endfor; ?>

        <!-- Floating Navbar -->
        <nav class="fixed top-6 left-1/2 -translate-x-1/2 w-[90%] max-w-7xl glass-panel rounded-3xl z-50 px-8 py-5 flex items-center justify-between transition-all duration-300">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                    <span class="text-white font-black italic text-lg">S</span>
                </div>
                <span class="text-xl font-black tracking-tight text-white">STUDENT<span class="text-indigo-400">LMS</span></span>
            </div>

            <div class="flex items-center space-x-6">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="px-6 py-3 bg-indigo-600/90 hover:bg-indigo-500 text-white rounded-2xl font-black uppercase tracking-widest text-[11px] shadow-lg shadow-indigo-600/20 transition-all active:scale-95 border border-indigo-500/50">Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-xs font-black uppercase tracking-[0.2em] text-white/70 hover:text-white transition-colors">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="px-7 py-3.5 bg-white text-gray-900 rounded-2xl font-black uppercase tracking-[0.2em] text-[11px] hover:bg-gray-200 transition-all active:scale-95 shadow-[0_0_20px_rgba(255,255,255,0.3)]">Join Free</a>
                <?php endif; ?>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative pt-48 pb-32 px-6 flex flex-col items-center justify-center min-h-[90vh]">
            <div class="max-w-5xl mx-auto relative z-10 text-center">
                <div class="inline-flex items-center space-x-2 px-5 py-2 glass-panel rounded-full mb-10 border border-white/5">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] text-white/80 font-black uppercase tracking-[0.3em]">Over 1,000+ Students Joined</span>
                </div>
                
                <h1 class="text-6xl md:text-8xl lg:text-[7rem] font-black text-white leading-[0.9] mb-10 tracking-tighter drop-shadow-2xl translate-y-2 opacity-100 transition-all">
                    Unlock Your Potential <br> 
                    <span class="gradient-text italic opacity-90 block mt-2">Master New Skills.</span>
                </h1>
                
                <p class="max-w-2xl mx-auto text-lg md:text-xl text-white/50 font-medium leading-relaxed mb-14">
                    The world's most robust learning platform for modern professionals. Learn from industry experts, upgrade your skills, and get certified today.
                </p>
                
                <div class="flex flex-col md:flex-row items-center justify-center space-y-4 md:space-y-0 md:space-x-6">
                    <a href="<?php echo e(route('courses.index')); ?>" class="w-full md:w-auto px-10 py-5 bg-indigo-600 text-white rounded-2xl font-black uppercase tracking-[0.2em] text-xs shadow-[0_0_30px_rgba(99,102,241,0.4)] hover:shadow-[0_0_40px_rgba(99,102,241,0.6)] hover:bg-indigo-500 hover:-translate-y-1 transition-all duration-300 border border-indigo-500">
                        Explore All Courses
                    </a>
                    <a href="<?php echo e(route('register', ['role' => 'instructor'])); ?>" class="w-full md:w-auto px-10 py-5 bg-transparent text-white rounded-2xl font-black uppercase tracking-[0.2em] text-xs shadow-xl border-2 border-white/20 hover:border-white/50 hover:bg-white/5 transition-all duration-300">
                        Become an Instructor
                    </a>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <div class="relative max-w-7xl mx-auto px-6 py-24 mb-20 z-10 border-t border-white/10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12 text-center">
                <div class="glass-panel p-8 rounded-3xl group hover:-translate-y-2 transition-transform duration-300">
                    <p class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-br from-white to-gray-500 mb-3 italic group-hover:from-indigo-400 group-hover:to-purple-400 transition-all duration-300">10k+</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-white/40">Total Students</p>
                </div>
                <div class="glass-panel p-8 rounded-3xl group hover:-translate-y-2 transition-transform duration-300">
                    <p class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-br from-white to-gray-500 mb-3 italic group-hover:from-indigo-400 group-hover:to-purple-400 transition-all duration-300">150+</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-white/40">Expert Instructors</p>
                </div>
                <div class="glass-panel p-8 rounded-3xl group hover:-translate-y-2 transition-transform duration-300">
                    <p class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-br from-white to-gray-500 mb-3 italic group-hover:from-indigo-400 group-hover:to-purple-400 transition-all duration-300">450+</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-white/40">Premium Courses</p>
                </div>
                <div class="glass-panel p-8 rounded-3xl group hover:-translate-y-2 transition-transform duration-300">
                    <p class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-br from-white to-gray-500 mb-3 italic group-hover:from-indigo-400 group-hover:to-purple-400 transition-all duration-300">4.9/5</p>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-white/40">Satisfaction Rate</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="relative z-10 border-t border-white/10 bg-[#05050f]/80 backdrop-blur-xl py-12">
            <div class="max-w-7xl mx-auto px-6 flex flex-col items-center justify-center">
                <div class="flex items-center space-x-2 mb-8 opacity-50">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-black italic text-xs">S</span>
                    </div>
                    <span class="text-lg font-black tracking-tight text-white">STUDENT<span class="text-indigo-400">LMS</span></span>
                </div>
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-white/30">&copy; <?php echo e(date('Y')); ?> STUDENT LMS. ALL RIGHTS RESERVED.</p>
            </div>
        </footer>
    </body>
</html>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/welcome.blade.php ENDPATH**/ ?>