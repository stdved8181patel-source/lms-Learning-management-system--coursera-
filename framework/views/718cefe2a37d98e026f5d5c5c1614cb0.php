<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Student Portal'); ?> - <?php echo e(config('app.name')); ?></title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-active: #0ea5e9;
            --primary: #0ea5e9;
            --primary-light: #38bdf8;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --body-bg: #f1f5f9;
        }

        * { font-family: 'Inter', sans-serif; }
        body { background-color: var(--body-bg); min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-width); height: 100vh;
            background: var(--sidebar-bg); color: #fff;
            z-index: 1000; transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 0.75rem;
        }

        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 10px; display: flex;
            align-items: center; justify-content: center; font-size: 1.25rem;
        }

        .sidebar-brand h5 { margin: 0; font-weight: 700; font-size: 1rem; }
        .sidebar-brand small { color: rgba(255,255,255,0.5); font-size: 0.7rem; }

        .sidebar-nav { padding: 1rem 0; }

        .sidebar-label {
            padding: 0.5rem 1.25rem; font-size: 0.65rem;
            text-transform: uppercase; letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35); font-weight: 600; margin-top: 0.5rem;
        }

        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.65rem 1.25rem; color: rgba(255,255,255,0.65);
            text-decoration: none; font-size: 0.875rem; font-weight: 500;
            transition: all 0.2s ease; border-left: 3px solid transparent;
        }
        .sidebar-link:hover { color: #fff; background: var(--sidebar-hover); }
        .sidebar-link.active {
            color: #fff; background: rgba(14, 165, 233, 0.15);
            border-left-color: var(--sidebar-active);
        }
        .sidebar-link i { font-size: 1.1rem; width: 22px; text-align: center; }

        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }

        .top-navbar {
            background: #fff; padding: 0.75rem 1.5rem;
            border-bottom: 1px solid #e2e8f0; display: flex;
            align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 999;
        }
        .top-navbar .page-title { font-size: 1.1rem; font-weight: 600; color: #1e293b; }

        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 600; font-size: 0.85rem;
        }

        .content-wrapper { padding: 1.5rem; }

        /* Cards */
        .stat-card {
            background: #fff; border-radius: 12px; padding: 1.25rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;
            transition: transform 0.2s ease;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 1.25rem;
        }
        .stat-card .stat-value { font-size: 1.75rem; font-weight: 700; color: #1e293b; }
        .stat-card .stat-label { font-size: 0.8rem; color: #64748b; font-weight: 500; }

        .card-custom {
            background: #fff; border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;
        }
        .card-custom .card-header {
            background: transparent; border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.25rem; font-weight: 600; color: #1e293b;
        }

        .table-custom { font-size: 0.875rem; }
        .table-custom thead th {
            background: #f8fafc; color: #64748b; font-weight: 600;
            text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0; padding: 0.75rem;
        }
        .table-custom td { padding: 0.75rem; vertical-align: middle; color: #334155; }

        .badge-present { background: rgba(16,185,129,0.1); color: #059669; font-weight: 600; padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.75rem; }
        .badge-absent { background: rgba(239,68,68,0.1); color: #dc2626; font-weight: 600; padding: 0.35rem 0.75rem; border-radius: 20px; font-size: 0.75rem; }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none; color: #fff; font-weight: 500;
            padding: 0.5rem 1.25rem; border-radius: 8px; font-size: 0.875rem;
        }
        .btn-primary-custom:hover { color: #fff; transform: translateY(-1px); }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.2rem rgba(14,165,233,0.15);
        }

        .sidebar-toggle { display: none; }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .sidebar-toggle { display: inline-flex; }
        }

        .flash-message { border-radius: 10px; border: none; font-size: 0.875rem; font-weight: 500; }
    </style>
</head>
<body>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;"></div>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-person-badge-fill"></i></div>
            <div>
                <h5>Student Portal</h5>
                <small><?php echo e(auth()->user()->name); ?></small>
            </div>
        </div>
        <div class="sidebar-nav">
            <div class="sidebar-label">Main Menu</div>
            <a href="<?php echo e(route('student.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('student.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
            </a>
            <a href="<?php echo e(route('student.profile')); ?>" class="sidebar-link <?php echo e(request()->routeIs('student.profile') ? 'active' : ''); ?>">
                <i class="bi bi-person-fill"></i><span>My Profile</span>
            </a>

            <div class="sidebar-label">Attendance</div>
            <a href="<?php echo e(route('student.subject-attendance')); ?>" class="sidebar-link <?php echo e(request()->routeIs('student.subject-attendance') ? 'active' : ''); ?>">
                <i class="bi bi-book-fill"></i><span>Subject-wise</span>
            </a>
            <a href="<?php echo e(route('student.date-attendance')); ?>" class="sidebar-link <?php echo e(request()->routeIs('student.date-attendance') ? 'active' : ''); ?>">
                <i class="bi bi-calendar3"></i><span>Date-wise</span>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <span class="page-title"><?php echo e($title ?? 'Dashboard'); ?></span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="d-none d-md-inline text-muted" style="font-size:0.85rem;"><?php echo e(auth()->user()->name); ?></span>
                <div class="user-avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </div>
        <div class="content-wrapper">
            <?php if(session('success')): ?>
                <div class="alert alert-success flash-message alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger flash-message alert-dismissible fade show"><i class="bi bi-exclamation-circle-fill me-2"></i><?php echo e(session('error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(el => { bootstrap.Alert.getOrCreateInstance(el).close(); });
        }, 5000);
    </script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/student/layouts/app.blade.php ENDPATH**/ ?>