<?php $__env->startSection('title', __('messages.home')); ?>

<?php $__env->startSection('content'); ?>
    <div class="row justify-content-center">
        <div class="col-lg-8">

            
            <div class="card border-0 text-center py-5 mb-4">
                <div class="card-body">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10"
                         style="width:64px;height:64px;">
                        <i class="bi bi-calendar-check fs-3 text-primary"></i>
                    </div>
                    <h1 class="h4 fw-semibold mb-2"><?php echo e(__('messages.welcome')); ?></h1>
                    <p class="text-muted mb-0"><?php echo e(__('messages.welcome_subtitle')); ?></p>
                </div>
            </div>

            
            <div class="card border-0 mb-4">
                <div class="card-body">
                    <p class="text-uppercase text-muted small fw-semibold mb-3" style="letter-spacing:.05em">
                        <?php echo e(__('messages.student_info')); ?>

                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="bg-light rounded-3 p-3">
                                <p class="small text-muted mb-1"><?php echo e(__('messages.student_name')); ?></p>
                                <p class="fw-semibold mb-0">Jan Liulia</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light rounded-3 p-3">
                                <p class="small text-muted mb-1"><?php echo e(__('messages.student_group')); ?></p>
                                <p class="fw-semibold mb-0">PIT-23-NL</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <?php if(auth()->guard()->guest()): ?>
                <div class="card border-0 mb-4">
                    <div class="card-body">
                        <p class="text-uppercase text-muted small fw-semibold mb-3" style="letter-spacing:.05em">
                            <?php echo e(__('messages.login')); ?> / <?php echo e(__('messages.register')); ?>

                        </p>
                        <p class="text-muted small mb-3"><?php echo e(__('messages.please_login_or_register')); ?></p>
                        <div class="d-flex gap-2">
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-primary flex-fill">
                                <i class="bi bi-box-arrow-in-right me-1"></i><?php echo e(__('messages.login')); ?>

                            </a>
                            <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-secondary flex-fill">
                                <i class="bi bi-person-plus me-1"></i><?php echo e(__('messages.register')); ?>

                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if(auth()->guard()->check()): ?>
                <div class="card border-0 mb-4">
                    <div class="card-body">
                        <p class="text-uppercase text-muted small fw-semibold mb-3" style="letter-spacing:.05em">
                            <?php echo e(__('messages.quick_actions')); ?>

                        </p>

                        <?php if(Auth::user()->isClient()): ?>
                            <div class="text-center py-3">
                                <i class="bi bi-calendar-event fs-1 text-success mb-2 d-block"></i>
                                <h5 class="fw-semibold"><?php echo e(__('messages.client_subsystem')); ?></h5>
                                <p class="text-muted small mb-3"><?php echo e(__('messages.client_home_desc')); ?></p>
                                <a href="<?php echo e(route('client.conferences.index')); ?>" class="btn btn-success px-4">
                                    <?php echo e(__('messages.view_conferences')); ?>

                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if(Auth::user()->isEmployee()): ?>
                            <div class="text-center py-3">
                                <i class="bi bi-calendar-event fs-1 text-info mb-2 d-block"></i>
                                <h5 class="fw-semibold"><?php echo e(__('messages.employee_subsystem')); ?></h5>
                                <p class="text-muted small mb-3"><?php echo e(__('messages.employee_home_desc')); ?></p>
                                <a href="<?php echo e(route('employee.conferences.index')); ?>" class="btn btn-info text-white px-4">
                                    <?php echo e(__('messages.view_conferences')); ?>

                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if(Auth::user()->isAdmin()): ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3 text-center h-100">
                                        <i class="bi bi-calendar2-event fs-2 text-danger mb-2 d-block"></i>
                                        <h6 class="fw-semibold"><?php echo e(__('messages.manage_conferences')); ?></h6>
                                        <p class="text-muted small mb-3"><?php echo e(__('messages.manage_conferences_desc')); ?></p>
                                        <a href="<?php echo e(route('admin.conferences.index')); ?>" class="btn btn-danger btn-sm px-3">
                                            <?php echo e(__('messages.enter')); ?>

                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3 text-center h-100">
                                        <i class="bi bi-people fs-2 text-warning mb-2 d-block"></i>
                                        <h6 class="fw-semibold"><?php echo e(__('messages.manage_users')); ?></h6>
                                        <p class="text-muted small mb-3"><?php echo e(__('messages.manage_users_desc')); ?></p>
                                        <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-warning btn-sm px-3">
                                            <?php echo e(__('messages.enter')); ?>

                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/home.blade.php ENDPATH**/ ?>