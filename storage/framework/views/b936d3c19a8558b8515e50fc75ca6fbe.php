<?php $__env->startSection('title', __('messages.client_subsystem') . ' - ' . __('messages.conference_list')); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-calendar-event me-2"></i>
            <?php echo e(__('messages.conference_list')); ?>

        </h2>
        <p class="text-muted mb-0"><?php echo e(__('messages.client_subsystem')); ?></p>
    </div>
    <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        <?php echo e(__('messages.back')); ?>

    </a>
</div>

<?php if($conferences->isEmpty()): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        <?php echo e(__('messages.no_upcoming_conferences')); ?>

    </div>
<?php else: ?>
    <div class="row g-4">
        <?php $__currentLoopData = $conferences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conference): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-check me-2"></i>
                            <?php echo e($conference->title); ?>

                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?php echo e(Str::limit($conference->description, 150)); ?></p>

                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-person-video3 text-primary me-2"></i>
                                <strong><?php echo e(__('messages.lecturers')); ?>:</strong> <?php echo e($conference->lecturers); ?>

                            </li>
                            <li class="mb-2">
                                <i class="bi bi-calendar text-primary me-2"></i>
                                <strong><?php echo e(__('messages.date')); ?>:</strong> <?php echo e($conference->date); ?>

                            </li>
                            <li class="mb-2">
                                <i class="bi bi-clock text-primary me-2"></i>
                                <strong><?php echo e(__('messages.time')); ?>:</strong> <?php echo e($conference->time); ?>

                            </li>
                            <li class="mb-2">
                                <i class="bi bi-geo-alt text-primary me-2"></i>
                                <strong><?php echo e(__('messages.address')); ?>:</strong> <?php echo e($conference->address); ?>

                            </li>
                            <li>
                                <i class="bi bi-people text-primary me-2"></i>
                                <strong><?php echo e(__('messages.registered_count')); ?>:</strong>
                                <?php echo e($conference->registered); ?> / <?php echo e($conference->max_participants); ?>

                            </li>
                        </ul>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-flex gap-2">
                            <a href="<?php echo e(route('client.conferences.show', $conference->id)); ?>"
                               class="btn btn-outline-primary flex-grow-1">
                                <i class="bi bi-eye me-1"></i>
                                <?php echo e(__('messages.view_conference')); ?>

                            </a>
                            <?php if(!Auth::user()->conferences()->where('conference_id', $conference->id)->exists()): ?>
                                <?php if($conference->registered < $conference->max_participants): ?>
                                    <form action="<?php echo e(route('client.conferences.register', $conference->id)); ?>" method="POST" class="flex-grow-1">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="bi bi-check-circle me-1"></i>
                                            <?php echo e(__('messages.register_conference')); ?>

                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary flex-grow-1" disabled>
                                        <i class="bi bi-x-circle me-1"></i>
                                        <?php echo e(__('messages.conference_full')); ?>

                                    </button>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="btn btn-outline-success flex-grow-1" disabled>
                                    <i class="bi bi-check2-circle me-1"></i>
                                    <?php echo e(__('messages.registered')); ?>

                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/client/conferences/index.blade.php ENDPATH**/ ?>