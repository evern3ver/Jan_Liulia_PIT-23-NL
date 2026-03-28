<?php $__env->startSection('title', __('messages.admin_dashboard')); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-shield-lock me-2"></i>
            <?php echo e(__('messages.admin_dashboard')); ?>

        </h2>
        <p class="text-muted mb-0"><?php echo e(__('messages.admin_subsystem')); ?></p>
    </div>
    <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        <?php echo e(__('messages.back')); ?>

    </a>
</div>

<div class="row g-4">
    <!-- Conference management -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-primary">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-event display-1 text-primary mb-4"></i>
                <h3 class="card-title"><?php echo e(__('messages.conference_management')); ?></h3>
                <p class="card-text text-muted">
                    <?php echo e(__('messages.manage_conferences_desc')); ?>

                </p>
                <a href="<?php echo e(route('admin.conferences.index')); ?>" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-right me-1"></i>
                    <?php echo e(__('messages.manage_conferences')); ?>

                </a>
            </div>
        </div>
    </div>

    <!-- User management -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-warning">
            <div class="card-body text-center py-5">
                <i class="bi bi-people display-1 text-warning mb-4"></i>
                <h3 class="card-title"><?php echo e(__('messages.user_management')); ?></h3>
                <p class="card-text text-muted">
                    <?php echo e(__('messages.manage_conferences_desc')); ?>

                </p>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-warning btn-lg">
                    <i class="bi bi-arrow-right me-1"></i>
                    <?php echo e(__('messages.manage_users')); ?>

                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>