<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Hotel Management'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a3c5e;
            --accent:  #c9a84c;
            --light:   #f8f5ef;
        }
        body { background: var(--light); font-family: 'Segoe UI', sans-serif; }

        /* Navbar */
        .navbar { background: var(--primary) !important; padding: 0.9rem 2rem; }
        .navbar-brand { font-size: 1.4rem; font-weight: 700; color: var(--accent) !important; letter-spacing: 1px; }
        .navbar-brand i { margin-right: 8px; }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; transition: color .2s; }
        .nav-link:hover, .nav-link.active { color: var(--accent) !important; }
        .btn-gold { background: var(--accent); color: #fff; border: none; font-weight: 600; }
        .btn-gold:hover { background: #b8933e; color: #fff; }

        /* Flash messages */
        .flash-wrap { position: fixed; top: 75px; right: 20px; z-index: 9999; min-width: 320px; }

        /* Footer */
        footer { background: var(--primary); color: rgba(255,255,255,0.7); padding: 2rem; margin-top: 4rem; }
        footer a { color: var(--accent); text-decoration: none; }

        /* Cards */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.08); }
        .card-header { border-radius: 12px 12px 0 0 !important; }

        /* Badges */
        .badge-pending   { background: #ffc107; color: #000; }
        .badge-confirmed { background: #198754; color: #fff; }
        .badge-cancelled { background: #dc3545; color: #fff; }
        .badge-completed { background: #0dcaf0; color: #000; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
            <i class="fas fa-hotel"></i> LuxStay Hotel
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <?php if(auth()->guard()->check()): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('bookings.*') ? 'active' : ''); ?>" href="<?php echo e(route('bookings.create')); ?>">
                        <i class="fas fa-calendar-plus me-1"></i>Book a Room
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('bookings.my') ? 'active' : ''); ?>" href="<?php echo e(route('bookings.my')); ?>">
                        <i class="fas fa-list me-1"></i>My Bookings
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if(auth()->guard()->guest()): ?>
                    <li class="nav-item me-2">
                        <a class="nav-link" href="<?php echo e(route('login')); ?>"><i class="fas fa-sign-in-alt me-1"></i>Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-gold btn-sm px-3" href="<?php echo e(route('register')); ?>">
                            <i class="fas fa-user-plus me-1"></i>Register
                        </a>
                    </li>
                <?php endif; ?>
                <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?php echo e(Auth::user()->name); ?>

                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-muted small"><?php echo e(Auth::user()->email); ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="<?php echo e(route('logout')); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>


<div class="flash-wrap">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>


<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>


<footer class="text-center">
    <p class="mb-1"><strong class="text-white">LuxStay Hotel Management</strong></p>
    <p class="small mb-0">Built with <a href="https://laravel.com">Laravel 12</a> &bull; PHP 8.2 &bull; MySQL</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Hotel_Management_Upgraded\Hotel_Management_Upgraded\resources\views/layouts/app.blade.php ENDPATH**/ ?>