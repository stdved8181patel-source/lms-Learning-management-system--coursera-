<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login - <?php echo e(config('app.name', 'StudentLMS')); ?></title>
    <meta name="description" content="Sign in to your StudentLMS account to access courses, track progress, and continue learning.">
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

        /* Animated gradient background */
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
            background: radial-gradient(circle at 30% 40%, rgba(99, 102, 241, 0.12) 0%, transparent 50%),
                        radial-gradient(circle at 70% 60%, rgba(168, 85, 247, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 50% 80%, rgba(59, 130, 246, 0.08) 0%, transparent 40%);
            animation: bgShift 20s ease-in-out infinite;
        }

        @keyframes bgShift {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(-3%, 3%) rotate(1deg); }
            66% { transform: translate(3%, -2%) rotate(-1deg); }
        }

        /* Floating orbs */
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
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            top: -100px; right: -100px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 300px; height: 300px;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            bottom: -80px; left: -80px;
            animation-delay: -5s;
        }

        .orb-3 {
            width: 200px; height: 200px;
            background: linear-gradient(135deg, #a855f7, #ec4899);
            top: 50%; left: 50%;
            animation-delay: -10s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }

        /* Grid lines */
        .grid-overlay {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: 1;
        }

        /* Main container */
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
            max-width: 1000px;
            border-radius: 2rem;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
            animation: cardEnter 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(40px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* Left panel - Branding */
        .brand-panel {
            flex: 1;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #6366f1 100%);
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
            bottom: -50px;
            right: -50px;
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
            font-size: 2.2rem;
            font-weight: 900;
            color: white;
            line-height: 1.15;
            margin-bottom: 1rem;
            letter-spacing: -0.03em;
        }

        .brand-content p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            line-height: 1.7;
            font-weight: 400;
        }

        .brand-stats {
            display: flex;
            gap: 2rem;
            margin-top: 2.5rem;
            position: relative;
            z-index: 2;
        }

        .brand-stat {
            text-align: left;
        }

        .brand-stat-value {
            font-size: 1.5rem;
            font-weight: 900;
            color: white;
            font-style: italic;
        }

        .brand-stat-label {
            font-size: 0.65rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 0.15em;
            margin-top: 0.15rem;
        }

        /* Right panel - Form */
        .form-panel {
            flex: 1;
            background: rgba(15, 15, 30, 0.95);
            backdrop-filter: blur(40px);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 2rem;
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

        /* Session status */
        .session-status {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            color: #4ade80;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
        }

        /* Form styles */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.85rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0.85rem;
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 500;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .form-input:focus {
            border-color: rgba(99, 102, 241, 0.5);
            background: rgba(99, 102, 241, 0.06);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1), 0 0 20px rgba(99, 102, 241, 0.05);
        }

        .form-error {
            color: #f87171;
            font-size: 0.8rem;
            margin-top: 0.4rem;
            font-weight: 500;
        }

        /* Remember & Forgot row */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .remember-checkbox {
            width: 18px;
            height: 18px;
            accent-color: #6366f1;
            border-radius: 4px;
            cursor: pointer;
        }

        .remember-text {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
            font-weight: 500;
        }

        .forgot-link {
            font-size: 0.85rem;
            color: #818cf8;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #a5b4fc;
        }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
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
        }

        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
        }

        .btn-login:hover::before {
            opacity: 1;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login span {
            position: relative;
            z-index: 2;
        }

        /* Divider */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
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

        /* Register link */
        .register-link {
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.4);
        }

        .register-link a {
            color: #818cf8;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s;
        }

        .register-link a:hover {
            color: #a5b4fc;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .auth-container { padding: 1rem; }
            .auth-wrapper { flex-direction: column; max-width: 480px; }
            .brand-panel { padding: 2rem; }
            .brand-content h2 { font-size: 1.6rem; }
            .brand-stats { gap: 1.5rem; }
            .form-panel { padding: 2rem; }
        }

        /* Floating particles */
        .particle {
            position: fixed;
            width: 3px;
            height: 3px;
            background: rgba(99, 102, 241, 0.4);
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
    </style>
</head>
<body>
    <div class="auth-bg"></div>
    <div class="grid-overlay"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <!-- Floating particles -->
    <?php for($i = 0; $i < 15; $i++): ?>
    <div class="particle" style="left: <?php echo e(rand(5, 95)); ?>%; animation-delay: <?php echo e($i * -1.3); ?>s; animation-duration: <?php echo e(rand(15, 25)); ?>s; width: <?php echo e(rand(2, 4)); ?>px; height: <?php echo e(rand(2, 4)); ?>px;"></div>
    <?php endfor; ?>

    <div class="auth-container">
        <div class="auth-wrapper">
            <!-- Left Branding Panel -->
            <div class="brand-panel">
                <div class="brand-logo">
                    <div class="brand-logo-icon">S</div>
                    <div class="brand-logo-text">STUDENT<span>LMS</span></div>
                </div>

                <div class="brand-content">
                    <h2>Welcome Back,<br>Learner! 🎓</h2>
                    <p>Continue your learning journey. Access hundreds of courses, track your progress, and achieve your goals with our expert-led platform.</p>
                </div>

                <div class="brand-stats">
                    <div class="brand-stat">
                        <div class="brand-stat-value">10k+</div>
                        <div class="brand-stat-label">Students</div>
                    </div>
                    <div class="brand-stat">
                        <div class="brand-stat-value">450+</div>
                        <div class="brand-stat-label">Courses</div>
                    </div>
                    <div class="brand-stat">
                        <div class="brand-stat-value">4.9★</div>
                        <div class="brand-stat-label">Rating</div>
                    </div>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="form-panel">
                <div class="form-header">
                    <h1>Sign In</h1>
                    <p>Enter your credentials to access your account</p>
                </div>

                <?php if(session('status')): ?>
                    <div class="session-status"><?php echo e(session('status')); ?></div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input class="form-input" id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus autocomplete="username" placeholder="you@example.com">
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

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-input" id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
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

                    <div class="form-options">
                        <label class="remember-label" for="remember_me">
                            <input class="remember-checkbox" id="remember_me" type="checkbox" name="remember">
                            <span class="remember-text">Remember me</span>
                        </label>

                        <?php if(Route::has('password.request')): ?>
                            <a class="forgot-link" href="<?php echo e(route('password.request')); ?>">Forgot password?</a>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn-login">
                        <span>Sign In</span>
                    </button>
                </form>

                <div class="auth-divider"><span>or</span></div>

                <div class="register-link">
                    Don't have an account? <a href="<?php echo e(route('register')); ?>">Create Account</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/auth/login.blade.php ENDPATH**/ ?>