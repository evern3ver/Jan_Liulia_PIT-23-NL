<?php $__env->startSection('title', __('messages.edit_conference')); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-pencil me-2"></i>
            <?php echo e(__('messages.edit_conference')); ?>

        </h2>
        <p class="text-muted mb-0"><?php echo e($conference->title); ?></p>
    </div>
    <a href="<?php echo e(route('admin.conferences.index')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        <?php echo e(__('messages.back')); ?>

    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="<?php echo e(route('admin.conferences.update', $conference->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <?php echo $__env->make('admin.conferences._form_fields', ['conference' => $conference], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            
            <hr>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="<?php echo e(route('admin.conferences.index')); ?>" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>
                    <?php echo e(__('messages.cancel')); ?>

                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-lg me-1"></i>
                    <?php echo e(__('messages.save')); ?>

                </button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/admin/conferences/edit.blade.php ENDPATH**/ ?>