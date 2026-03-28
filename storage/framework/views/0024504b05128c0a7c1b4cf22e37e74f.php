<?php $__env->startSection('title', __('messages.employee_subsystem') . ' - ' . __('messages.conference_list')); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-calendar-event me-2"></i>
            <?php echo e(__('messages.conference_list')); ?>

        </h2>
        <p class="text-muted mb-0">
            <?php echo e(__('messages.employee_subsystem')); ?> - <?php echo e(__('messages.all_conferences')); ?></p>
    </div>
    <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        <?php echo e(__('messages.back')); ?>

    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="conferencesTable">
                <thead class="table-dark">
                    <tr>
                        <th><?php echo e(__('messages.title')); ?></th>
                        <th><?php echo e(__('messages.date')); ?></th>
                        <th><?php echo e(__('messages.time')); ?></th>
                        <th><?php echo e(__('messages.address')); ?></th>
                        <th><?php echo e(__('messages.registered_count')); ?></th>
                        <th><?php echo e(__('messages.status')); ?></th>
                        <th><?php echo e(__('messages.actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $conferences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conference): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <strong><?php echo e($conference->title); ?></strong>
                            </td>
                            <td><?php echo e($conference->date); ?></td>
                            <td><?php echo e($conference->time); ?></td>
                            <td><?php echo e($conference->address); ?></td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo e($conference->registered); ?> / <?php echo e($conference->max_participants); ?>

                                </span>
                            </td>
                            <td>
                                <?php if($conference->is_past): ?>
                                    <span class="badge bg-secondary"><?php echo e(__('messages.past_conference')); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?php echo e(__('messages.upcoming_conference')); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('employee.conferences.show', $conference->id)); ?>"
                                   class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye me-1"></i>
                                    <?php echo e(__('messages.view_conference')); ?>

                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/employee/conferences/index.blade.php ENDPATH**/ ?>