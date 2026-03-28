<?php $__env->startSection('title', __('messages.conference_management')); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>
                <i class="bi bi-calendar-event me-2"></i>
                <?php echo e(__('messages.conference_management')); ?>

            </h2>
            <p class="text-muted mb-0"><?php echo e(__('messages.admin_subsystem')); ?></p>
        </div>
        <div>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left me-1"></i>
                <?php echo e(__('messages.back')); ?>

            </a>
            <a href="<?php echo e(route('admin.conferences.create')); ?>" class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i>
                <?php echo e(__('messages.create_conference')); ?>

            </a>
        </div>
    </div>

    <div class="row g-3">
        <?php $__currentLoopData = $conferences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conference): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $percent = $conference->max_participants > 0
                    ? round(($conference->registered / $conference->max_participants) * 100)
                    : 0;
            ?>
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 hover-shadow">
                    <div class="card-body d-flex flex-column gap-3">

                        
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="text-muted small">#<?php echo e($conference->id); ?></span>
                                <h6 class="mb-0 mt-1 fw-semibold"><?php echo e($conference->title); ?></h6>
                            </div>
                            <?php if($conference->is_past): ?>
                                <span class="badge bg-secondary"><?php echo e(__('messages.past_conference')); ?></span>
                            <?php else: ?>
                                <span class="badge bg-success"><?php echo e(__('messages.upcoming_conference')); ?></span>
                            <?php endif; ?>
                        </div>

                        
                        <div class="d-flex gap-3">
                        <span class="small text-muted">
                            <i class="bi bi-calendar3 me-1"></i><?php echo e($conference->date); ?>

                        </span>
                            <span class="small text-muted">
                            <i class="bi bi-clock me-1"></i><?php echo e($conference->time); ?>

                        </span>
                        </div>

                        
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted"><?php echo e(__('messages.registered_count')); ?></span>
                                <span class="fw-semibold"><?php echo e($conference->registered); ?> / <?php echo e($conference->max_participants); ?></span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar <?php if($percent >= 90): ?> bg-danger <?php elseif($percent >= 60): ?> bg-warning <?php else: ?> bg-success <?php endif; ?>"
                                     style="width: <?php echo e($percent); ?>%"></div>
                            </div>
                            <div class="text-end small text-muted mt-1"><?php echo e($percent); ?>%</div>
                        </div>

                        
                        <div class="d-flex gap-2 mt-auto">
                            <a href="<?php echo e(route('admin.conferences.show', $conference->id)); ?>"
                               class="btn btn-sm btn-outline-info flex-fill" title="<?php echo e(__('messages.view_conference')); ?>">
                                <i class="bi bi-eye me-1"></i><?php echo e(__('messages.view_conference')); ?>

                            </a>
                            <a href="<?php echo e(route('admin.conferences.edit', $conference->id)); ?>"
                               class="btn btn-sm btn-outline-warning" title="<?php echo e(__('messages.edit')); ?>">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if(!$conference->is_past): ?>
                                <form action="<?php echo e(route('admin.conferences.destroy', $conference->id)); ?>"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Ar tikrai norite ištrinti šią konferenciją?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="<?php echo e(__('messages.delete')); ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/admin/conferences/index.blade.php ENDPATH**/ ?>