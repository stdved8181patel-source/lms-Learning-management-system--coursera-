<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Register - <?php echo e(config('app.name', 'StudentLMS')); ?></title>
    <meta name="description" content="Create your free StudentLMS account. Join thousands of learners and start mastering new skills today.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            background: #0a0a1a;
            overflow-x: hidden;
        }

        .auth-bg {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #0a0a1a 0%, #1a1040 30%, #0d1f3c 60%, #0a0a1a 100%);
            z-index: 0;
        }

        .auth-bg::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 40%, rgba(168, 85, 247, 0.12) 0%, transparent 50%),
                        radial-gradient(circle at 70% 60%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 50% 80%, rgba(236, 72, 153, 0.08) 0%, transparent 40%);
            animation: bgShift 20s ease-in-out infinite;
        }

        @keyframes bgShift {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(-3%, 3%) rotate(1deg); }
            66% { transform: translate(3%, -2%) rotate(-1deg); }
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: float 15s ease-in-out infinite;
            z-index: 1;
        }

        .orb-1 {
            width: 400px; height: 400px;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            top: -100px; left: -100px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 300px; height: 300px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            bottom: -80px; right: -80px;
            animation-delay: -5s;
        }

        .orb-3 {
            width: 200px; height: 200px;
            background: linear-gradient(135deg, #06b6d4, #6366f1);
            top: 40%; right: 30%;
            animation-delay: -10s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }

        .grid-overlay {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(168, 85, 247, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(168, 85, 247, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: 1;
        }

        .auth-container {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .auth-wrapper {
            display: flex;
            width: 100%;
            max-width: 1050px;
            border-radius: 2rem;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
            animation: cardEnter 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(40px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Left panel - Form */
        .form-panel {
            flex: 1.15;
            background: rgba(15, 15, 30, 0.95);
            backdrop-filter: blur(40px);
            padding: 2.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 1.75rem;
        }

        .form-header h1 {
            font-size: 1.75rem;
            font-weight: 800;
            color: white;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.9rem;
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
            flex: 1;
        }

        .form-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.4rem;
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 0.8rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0.85rem;
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-select {
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23888' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            padding-right: 2.5rem;
        }

        .form-select option {
            background: #1a1a2e;
            color: white;
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .form-input:focus,
        .form-select:focus {
            border-color: rgba(168, 85, 247, 0.5);
            background: rgba(168, 85, 247, 0.06);
            box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.1), 0 0 20px rgba(168, 85, 247, 0.05);
        }

        .form-error {
            color: #f87171;
            font-size: 0.78rem;
            margin-top: 0.3rem;
            font-weight: 500;
        }

        .btn-register {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 50%, #7c3aed 100%);
            color: white;
            border: none;
            border-radius: 0.85rem;
            font-family: 'Outfit', sans-serif;
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);
        }

        .btn-register:hover::before {
            opacity: 1;
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-register span {
            position: relative;
            z-index: 2;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.25rem 0;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.06);
        }

        .auth-divider span {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.25);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .login-link {
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.4);
        }

        .login-link a {
            color: #c084fc;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
        }

        .login-link a:hover {
            color: #e9d5ff;
        }

        /* Right panel - Branding */
        .brand-panel {
            flex: 0.85;
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 40%, #8b5cf6 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 2;
        }

        .brand-logo-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-style: italic;
            color: white;
            font-size: 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-logo-text {
            font-size: 1.3rem;
            font-weight: 900;
            color: white;
            letter-spacing: -0.02em;
        }

        .brand-logo-text span {
            opacity: 0.7;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-content h2 {
            font-size: 2rem;
            font-weight: 900;
            color: white;
            line-height: 1.15;
            margin-bottom: 1rem;
            letter-spacing: -0.03em;
        }

        .brand-content p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            line-height: 1.7;
            font-weight: 400;
        }

        /* Feature list */
        .features-list {
            margin-top: 2rem;
            position: relative;
            z-index: 2;
            list-style: none;
        }

        .features-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.85rem;
        }

        .feature-icon {
            width: 28px;
            height: 28px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .auth-container { padding: 1rem; }
            .auth-wrapper { flex-direction: column-reverse; max-width: 480px; }
            .brand-panel { padding: 2rem; }
            .brand-content h2 { font-size: 1.5rem; }
            .form-panel { padding: 2rem; }
            .form-row { flex-direction: column; gap: 0; }
        }

        /* Floating particles */
        .particle {
            position: fixed;
            width: 3px;
            height: 3px;
            background: rgba(168, 85, 247, 0.4);
            border-radius: 50%;
            z-index: 2;
            animation: particleFloat 20s linear infinite;
        }

        @keyframes particleFloat {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100vh) rotate(720deg); opacity: 0; }
        }

        /* Password strength indicator */
        .password-strength {
            display: flex;
            gap: 4px;
            margin-top: 0.5rem;
        }

        .strength-bar {
            flex: 1;
            height: 3px;
            border-radius: 2px;
            background: rgba(255, 255, 255, 0.08);
            transition: background 0.3s;
        }

        .strength-bar.active.weak { background: #f87171; }
        .strength-bar.active.medium { background: #fbbf24; }
        .strength-bar.active.strong { background: #34d399; }
    </style>
</head>
<body>
    <div class="auth-bg"></div>
    <div class="grid-overlay"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <?php for($i = 0; $i < 15; $i++): ?>
    <div class="particle" style="left: <?php echo e(rand(5, 95)); ?>%; animation-delay: <?php echo e($i * -1.3); ?>s; animation-duration: <?php echo e(rand(15, 25)); ?>s; width: <?php echo e(rand(2, 4)); ?>px; height: <?php echo e(rand(2, 4)); ?>px;"></div>
    <?php endfor; ?>

    <div class="auth-container">
        <div class="auth-wrapper">
            <!-- Left Form Panel -->
            <div class="form-panel">
                <div class="form-header">
                    <h1>Create Account ✨</h1>
                    <p>Start your learning journey for free</p>
                </div>

                <form method="POST" action="<?php echo e(route('register')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <input class="form-input" id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus autocomplete="name" placeholder="John Doe">
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input class="form-input" id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="username" placeholder="you@example.com">
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="password">Password</label>
                            <input class="form-input" id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
                            <div class="password-strength">
                                <div class="strength-bar" id="str1"></div>
                                <div class="strength-bar" id="str2"></div>
                                <div class="strength-bar" id="str3"></div>
                                <div class="strength-bar" id="str4"></div>
                            </div>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="form-error"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                            <input class="form-input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                            <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="form-error"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="role">Register As</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="student" <?php echo e(old('role', request('role')) == 'student' ? 'selected' : ''); ?>>🎓 Student</option>
                            <option value="instructor" <?php echo e(old('role', request('role')) == 'instructor' ? 'selected' : ''); ?>>👨‍🏫 Instructor</option>
                        </select>
                        <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="form-error"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit" class="btn-register">
                        <span>Create Account</span>
                    </button>
                </form>

                <div class="auth-divider"><span>or</span></div>

                <div class="login-link">
                    Already have an account? <a href="<?php echo e(route('login')); ?>">Sign In</a>
                </div>
            </div>

            <!-- Right Branding Panel -->
            <div class="brand-panel">
                <div class="brand-logo">
                    <div class="brand-logo-icon">S</div>
                    <div class="brand-logo-text">STUDENT<span>LMS</span></div>
                </div>

                <div class="brand-content">
                    <h2>Begin Your<br>Learning<br>Adventure 🚀</h2>
                    <p>Join our community of passionate learners and unlock your full potential.</p>
                </div>

                <ul class="features-list">
                    <li>
                        <div class="feature-icon">📚</div>
                        Access 450+ premium courses
                    </li>
                    <li>
                        <div class="feature-icon">🏆</div>
                        Earn verified certificates
                    </li>
                    <li>
                        <div class="feature-icon">👥</div>
                        Learn from expert instructors
                    </li>
                    <li>
                        <div class="feature-icon">⚡</div>
                        Track your progress in real-time
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const bars = [
            document.getElementById('str1'),
            document.getElementById('str2'),
            document.getElementById('str3'),
            document.getElementById('str4')
        ];

        passwordInput.addEventListener('input', function() {
            const val = this.value;
            let score = 0;

            if (val.length >= 4) score++;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
            if (/[0-9]/.test(val) || /[^A-Za-z0-9]/.test(val)) score++;

            const levels = ['weak', 'weak', 'medium', 'strong', 'strong'];

            bars.forEach((bar, i) => {
                bar.classList.remove('active', 'weak', 'medium', 'strong');
                if (i < score) {
                    bar.classList.add('active', levels[score]);
                }
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/auth/register.blade.php ENDPATH**/ ?>