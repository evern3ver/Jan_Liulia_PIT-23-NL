<?php $__env->startSection('title', $conference->title); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <a href="<?php echo e(route('admin.conferences.index')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> <?php echo e(__('messages.back')); ?>

    </a>
</div>

<div class="row">
    
    <div class="col-md-7">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-calendar-event me-2"></i>
                    <?php echo e($conference->title); ?>

                </h4>
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('admin.conferences.edit', $conference->id)); ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil me-1"></i>
                        <?php echo e(__('messages.edit')); ?>

                    </a>
                    <?php if(!$conference->is_past): ?>
                    <form action="<?php echo e(route('admin.conferences.destroy', $conference->id)); ?>" method="POST"
                          onsubmit="return confirm('<?php echo e(__('messages.confirm_delete')); ?>')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>
                            <?php echo e(__('messages.delete')); ?>

                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <span class="badge <?php echo e($conference->is_past ? 'bg-secondary' : 'bg-success'); ?>">
                        <?php echo e($conference->is_past ? __('messages.past_conference') : __('messages.upcoming_conference')); ?>

                    </span>
                </div>

                <h5><?php echo e(__('messages.description')); ?></h5>
                <p class="text-muted mb-4"><?php echo e($conference->description); ?></p>

                <hr>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <p class="mb-3">
                            <i class="bi bi-person-video3 text-primary me-2"></i>
                            <strong><?php echo e(__('messages.lecturers')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->lecturers); ?></span>
                        </p>
                        <p class="mb-3">
                            <i class="bi bi-calendar text-primary me-2"></i>
                            <strong><?php echo e(__('messages.date')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->date); ?></span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-3">
                            <i class="bi bi-clock text-primary me-2"></i>
                            <strong><?php echo e(__('messages.time')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->time); ?></span>
                        </p>
                        <p class="mb-3">
                            <i class="bi bi-geo-alt text-primary me-2"></i>
                            <strong><?php echo e(__('messages.address')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->address); ?></span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 d-flex align-items-center justify-content-between">
                    <span>
                        <i class="bi bi-people me-2"></i>
                        <?php echo e(__('messages.participants_list')); ?>

                    </span>
                    <span class="badge bg-light text-dark">
                        <?php echo e($conference->users->count()); ?>

                    </span>
                </h5>
            </div>

            <div class="card-body">
                <?php if($conference->users->count() > 0): ?>
                <div class="list-group list-group-flush">
                    <?php $__currentLoopData = $conference->users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $participant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="list-group-item d-flex align-items-center">
                        <i class="bi bi-person-circle text-muted me-3 fs-4"></i>
                        <div class="text-truncate">
                            <strong><?php echo e($participant->full_name); ?></strong><br>
                            <small class="text-muted"><?php echo e($participant->email); ?></small>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php else: ?>
                <div class="text-center text-muted py-4">
                    <i class="bi bi-people display-4 mb-3"></i>
                    <p class="mb-0"><?php echo e(__('messages.no_participants')); ?></p>
                </div>
                <?php endif; ?>
            </div>

            <div class="card-footer bg-light">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    <?php echo e(__('messages.registered_count')); ?>: <?php echo e($conference->registered); ?> / <?php echo e($conference->max_participants); ?>

                </small>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/admin/conferences/show.blade.php ENDPATH**/ ?>