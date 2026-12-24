<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Forgot Password - <?php echo e(config('app.name', 'StudentLMS')); ?></title>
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
            background: radial-gradient(circle at 30% 40%, rgba(99, 102, 241, 0.12) 0%, transparent 50%),
                        radial-gradient(circle at 70% 60%, rgba(168, 85, 247, 0.1) 0%, transparent 50%);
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
            opacity: 0.25;
            animation: float 15s ease-in-out infinite;
            z-index: 1;
        }

        .orb-1 {
            width: 350px; height: 350px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            top: 20%; right: 10%;
        }

        .orb-2 {
            width: 250px; height: 250px;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            bottom: 10%; left: 10%;
            animation-delay: -7s;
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
                linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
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

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: rgba(15, 15, 30, 0.9);
            backdrop-filter: blur(40px);
            border-radius: 2rem;
            padding: 3rem;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
            animation: cardEnter 0.8s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(40px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
        }

        .brand-logo-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-style: italic;
            color: white;
            font-size: 1.15rem;
        }

        .brand-logo-text {
            font-size: 1.2rem;
            font-weight: 900;
            color: white;
        }

        .brand-logo-text span { opacity: 0.5; }

        .lock-icon {
            width: 60px; height: 60px;
            background: rgba(99, 102, 241, 0.1);
            border: 1px solid rgba(99, 102, 241, 0.15);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-header h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.75rem;
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.88rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .session-status {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            color: #4ade80;
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.85rem;
            margin-bottom: 1.25rem;
        }

        .form-group { margin-bottom: 1.25rem; }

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

        .form-input::placeholder { color: rgba(255, 255, 255, 0.2); }

        .form-input:focus {
            border-color: rgba(99, 102, 241, 0.5);
            background: rgba(99, 102, 241, 0.06);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .form-error {
            color: #f87171;
            font-size: 0.8rem;
            margin-top: 0.4rem;
        }

        .btn-submit {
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
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            color: #818cf8;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-link:hover { color: #a5b4fc; }

        .particle {
            position: fixed;
            width: 3px; height: 3px;
            background: rgba(99, 102, 241, 0.4);
            border-radius: 50%;
            z-index: 2;
            animation: particleFloat 20s linear infinite;
        }

        @keyframes particleFloat {
            0% { transform: translateY(100vh); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100vh); opacity: 0; }
        }

        @media (max-width: 480px) {
            .auth-container { padding: 1rem; }
            .auth-card { padding: 2rem; }
        }
    </style>
</head>
<body>
    <div class="auth-bg"></div>
    <div class="grid-overlay"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <?php for($i = 0; $i < 10; $i++): ?>
    <div class="particle" style="left: <?php echo e(rand(5, 95)); ?>%; animation-delay: <?php echo e($i * -2); ?>s; animation-duration: <?php echo e(rand(15, 25)); ?>s;"></div>
    <?php endfor; ?>

    <div class="auth-container">
        <div class="auth-card">
            <div class="brand-logo">
                <div class="brand-logo-icon">S</div>
                <div class="brand-logo-text">STUDENT<span>LMS</span></div>
            </div>

            <div class="lock-icon">🔒</div>

            <div class="form-header">
                <h1>Forgot Password?</h1>
                <p>No worries! Enter your email address and we'll send you a link to reset your password.</p>
            </div>

            <?php if(session('status')): ?>
                <div class="session-status"><?php echo e(session('status')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('password.email')); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-input" id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="you@example.com">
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

                <button type="submit" class="btn-submit">
                    Send Reset Link
                </button>
            </form>

            <a class="back-link" href="<?php echo e(route('login')); ?>">← Back to Sign In</a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>