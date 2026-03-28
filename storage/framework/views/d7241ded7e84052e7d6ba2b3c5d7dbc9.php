<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', __('messages.app_title')); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom Styles -->
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
</head>
<body>
<div id="app">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-xl navbar-dark bg-primary">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                <i class="bi bi-calendar-event me-2"></i>
                <?php echo e(__('messages.app_brand')); ?>

            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse align-items-xl-center" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-xl-0 gap-xl-2">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('home')); ?>">
                            <?php echo e(__('messages.home')); ?>

                        </a>
                    </li>

                    <?php if(auth()->guard()->check()): ?>
                        <?php if(Auth::user()->isClient()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('client.conferences.index')); ?>">
                                    <?php echo e(__('messages.conferences')); ?>

                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if(Auth::user()->isEmployee()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('employee.conferences.index')); ?>">
                                    <?php echo e(__('messages.conferences')); ?>

                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if(Auth::user()->isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">
                                    <?php echo e(__('messages.admin_dashboard')); ?>

                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('admin.conferences.index')); ?>">
                                    <?php echo e(__('messages.conferences')); ?>

                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('admin.users.index')); ?>">
                                    <?php echo e(__('messages.users')); ?>

                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <ul class="navbar-nav ms-auto mb-2 mb-xl-0 align-items-xl-center gap-2">
                    <!-- Language Switcher -->
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-translate me-1"></i>
                            <?php if(App::getLocale() == 'lt'): ?>
                                LT
                            <?php else: ?>
                                EN
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item <?php echo e(App::getLocale() == 'lt' ? 'active' : ''); ?>" href="<?php echo e(route('language.switch', 'lt')); ?>">
                                    Lietuvių
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?php echo e(App::getLocale() == 'en' ? 'active' : ''); ?>" href="<?php echo e(route('language.switch', 'en')); ?>">
                                    English
                                </a>
                            </li>
                        </ul>
                    </li>

                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item">
                            <span class="nav-link text-light d-flex align-items-center gap-2 text-nowrap">
                                <i class="bi bi-person-circle me-1"></i>
                                <?php echo e(Auth::user()->full_name); ?>

                                <span class="badge bg-light text-primary ms-1">
                                    <?php if(Auth::user()->isAdmin()): ?>
                                        <?php echo e(__('messages.admin')); ?>

                                    <?php elseif(Auth::user()->isEmployee()): ?>
                                        <?php echo e(__('messages.employee')); ?>

                                    <?php else: ?>
                                        <?php echo e(__('messages.client')); ?>

                                    <?php endif; ?>
                                </span>
                            </span>
                        </li>
                        <li class="nav-item">
                            <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-outline-light btn-sm ms-2">
                                    <i class="bi bi-box-arrow-right me-1"></i>
                                    <?php echo e(__('messages.logout')); ?>

                                </button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm me-2" href="<?php echo e(route('login')); ?>">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                <?php echo e(__('messages.login')); ?>

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-light btn-sm" href="<?php echo e(route('register')); ?>">
                                <i class="bi bi-person-plus me-1"></i>
                                <?php echo e(__('messages.register')); ?>

                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="pt-4 pb-2">
        <div class="container">
            <!-- Flash Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-3 mt-auto site-footer">
        <div class="container text-center text-muted">
            <small>&copy; <?php echo e(date('Y')); ?> <?php echo e(__('messages.footer_text')); ?></small>
        </div>
    </footer>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/layouts/app.blade.php ENDPATH**/ ?>