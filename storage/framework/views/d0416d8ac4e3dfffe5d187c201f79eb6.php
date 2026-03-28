<?php $__env->startSection('title', $conference->title); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-4">
    <a href="<?php echo e(route('client.conferences.index')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        <?php echo e(__('messages.back')); ?>

    </a>
</div>

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h3 class="mb-0">
            <i class="bi bi-calendar-event me-2"></i>
            <?php echo e($conference->title); ?>

        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h5><?php echo e(__('messages.description')); ?></h5>
                <p class="text-muted"><?php echo e($conference->description); ?></p>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <p>
                            <i class="bi bi-person-video3 text-primary me-2"></i>
                            <strong><?php echo e(__('messages.lecturers')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->lecturers); ?></span>
                        </p>
                        <p>
                            <i class="bi bi-calendar text-primary me-2"></i>
                            <strong><?php echo e(__('messages.date')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->date); ?></span>
                        </p>
                        <p>
                            <i class="bi bi-clock text-primary me-2"></i>
                            <strong><?php echo e(__('messages.time')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->time); ?></span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p>
                            <i class="bi bi-geo-alt text-primary me-2"></i>
                            <strong><?php echo e(__('messages.address')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->address); ?></span>
                        </p>
                        <p>
                            <i class="bi bi-people text-primary me-2"></i>
                            <strong><?php echo e(__('messages.max_participants')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->max_participants); ?></span>
                        </p>
                        <p>
                            <i class="bi bi-person-check text-primary me-2"></i>
                            <strong><?php echo e(__('messages.registered_count')); ?>:</strong><br>
                            <span class="text-muted"><?php echo e($conference->registered); ?> / <?php echo e($conference->max_participants); ?></span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check display-4 text-success mb-3"></i>
                        <h5><?php echo e(__('messages.register_conference')); ?></h5>
                        <p class="text-muted small">Užsiregistruokite ir dalyvaukite konferencijoje</p>
                        
                        <?php if(!$conference->is_past): ?>
                            <?php if(!Auth::user()->conferences()->where('conference_id', $conference->id)->exists()): ?>
                                <?php if($conference->registered < $conference->max_participants): ?>
                                    <form action="<?php echo e(route('client.conferences.register', $conference->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-success btn-lg w-100">
                                            <i class="bi bi-check-circle me-1"></i>
                                            <?php echo e(__('messages.register_conference')); ?>

                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-lg w-100" disabled>
                                        <i class="bi bi-x-circle me-1"></i>
                                        <?php echo e(__('messages.conference_full')); ?>

                                    </button>
                                <?php endif; ?>
                            <?php else: ?>
                                <button class="btn btn-outline-success btn-lg w-100" disabled>
                                    <i class="bi bi-check2-circle me-1"></i>
                                    Užsiregistruota
                                </button>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg w-100" disabled>
                                <?php echo e(__('messages.past_conference')); ?>

                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/client/conferences/show.blade.php ENDPATH**/ ?>