<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ?? 'Admin Panel'); ?> - <?php echo e(config('app.name')); ?></title>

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
            --sidebar-bg: #1a1d2e;
            --sidebar-hover: #2a2d42;
            --sidebar-active: #4f46e5;
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --body-bg: #f1f5f9;
            --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--body-bg);
            min-height: 100vh;
        }

        /* ============================
           SIDEBAR STYLES
        ============================ */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: #fff;
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-brand .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
            font-size: 1rem;
            line-height: 1.3;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,0.5);
            font-size: 0.7rem;
            font-weight: 400;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .sidebar-label {
            padding: 0.5rem 1.25rem;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35);
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1.25rem;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-link:hover {
            color: #fff;
            background: var(--sidebar-hover);
        }

        .sidebar-link.active {
            color: #fff;
            background: rgba(79, 70, 229, 0.15);
            border-left-color: var(--sidebar-active);
        }

        .sidebar-link i {
            font-size: 1.1rem;
            width: 22px;
            text-align: center;
        }

        /* ============================
           MAIN CONTENT
        ============================ */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background: #fff;
            padding: 0.75rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .top-navbar .page-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
        }

        .top-navbar .user-menu {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .top-navbar .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Content area */
        .content-wrapper {
            padding: 1.5rem;
        }

        /* ============================
           CARD STYLES
        ============================ */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
        }

        .card-custom {
            background: #fff;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            border: 1px solid #e2e8f0;
        }

        .card-custom .card-header {
            background: transparent;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 1.25rem;
            font-weight: 600;
            color: #1e293b;
        }

        /* ============================
           TABLE STYLES
        ============================ */
        .table-custom {
            font-size: 0.875rem;
        }

        .table-custom thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
            padding: 0.75rem;
        }

        .table-custom td {
            padding: 0.75rem;
            vertical-align: middle;
            color: #334155;
        }

        /* Status badges */
        .badge-present {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            font-weight: 600;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        .badge-absent {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            font-weight: 600;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        /* ============================
           BUTTON STYLES
        ============================ */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border: none;
            color: #fff;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #4338ca, #4f46e5);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(79, 70, 229, 0.3);
        }

        /* ============================
           FORM STYLES
        ============================ */
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
        }

        /* ============================
           RESPONSIVE
        ============================ */
        .sidebar-toggle {
            display: none;
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: inline-flex;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }

        /* ============================
           FLASH MESSAGES
        ============================ */
        .flash-message {
            border-radius: 10px;
            border: none;
            font-size: 0.875rem;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- ============================
         SIDEBAR
    ============================ -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div>
                <h5>SMS Admin</h5>
                <small>Student Management</small>
            </div>
        </div>

        <div class="sidebar-nav">
            <div class="sidebar-label">Main Menu</div>
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <div class="sidebar-label">Management</div>
            <a href="<?php echo e(route('admin.students.index')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('admin.students.*') ? 'active' : ''); ?>">
                <i class="bi bi-people-fill"></i>
                <span>Students</span>
            </a>
            <a href="<?php echo e(route('admin.subjects.index')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('admin.subjects.*') ? 'active' : ''); ?>">
                <i class="bi bi-book-fill"></i>
                <span>Subjects</span>
            </a>

            <div class="sidebar-label">Attendance</div>
            <a href="<?php echo e(route('admin.attendance.index')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('admin.attendance.index') || request()->routeIs('admin.attendance.create') || request()->routeIs('admin.attendance.edit') ? 'active' : ''); ?>">
                <i class="bi bi-calendar-check-fill"></i>
                <span>Mark / View</span>
            </a>
            <a href="<?php echo e(route('admin.attendance.report')); ?>"
               class="sidebar-link <?php echo e(request()->routeIs('admin.attendance.report') ? 'active' : ''); ?>">
                <i class="bi bi-bar-chart-fill"></i>
                <span>Reports & Charts</span>
            </a>
        </div>
    </nav>

    <!-- ============================
         MAIN CONTENT
    ============================ -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <span class="page-title"><?php echo e($title ?? 'Dashboard'); ?></span>
            </div>
            <div class="user-menu">
                <span class="d-none d-md-inline text-muted" style="font-size: 0.85rem;">
                    <?php echo e(auth()->user()->name); ?>

                </span>
                <div class="user-avatar">
                    <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                </div>
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Content -->
        <div class="content-wrapper">
            
            <?php if(session('success')): ?>
                <div class="alert alert-success flash-message alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger flash-message alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger flash-message alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }

        // Auto-dismiss flash messages after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(el => {
                const alert = bootstrap.Alert.getOrCreateInstance(el);
                alert.close();
            });
        }, 5000);
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Ved Patel\Desktop\my laravel learning managment system\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>