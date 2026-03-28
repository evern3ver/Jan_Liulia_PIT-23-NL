<?php $__env->startSection('title', __('messages.user_management')); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-people me-2"></i>
            <?php echo e(__('messages.user_management')); ?>

        </h2>
        <p class="text-muted mb-0"><?php echo e(__('messages.admin_subsystem')); ?></p>
    </div>
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        <?php echo e(__('messages.back')); ?>

    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="usersTable">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th><?php echo e(__('messages.first_name')); ?></th>
                        <th><?php echo e(__('messages.last_name')); ?></th>
                        <th><?php echo e(__('messages.email')); ?></th>
                        <th><?php echo e(__('messages.role')); ?></th>
                        <th><?php echo e(__('messages.actions')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($user->id); ?></td>
                            <td><?php echo e($user->first_name); ?></td>
                            <td><?php echo e($user->last_name); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td>
                                <?php if($user->isAdmin()): ?>
                                    <span class="badge bg-danger"><?php echo e(__('messages.role_admin')); ?></span>
                                <?php elseif($user->isEmployee()): ?>
                                    <span class="badge bg-info"><?php echo e(__('messages.role_employee')); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?php echo e(__('messages.role_client')); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(route('admin.users.edit', $user->id)); ?>" 
                                   class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil me-1"></i>
                                    <?php echo e(__('messages.edit')); ?>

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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\janli\Desktop\Jan_Liulia_PIT-23-NL\resources\views/admin/users/index.blade.php ENDPATH**/ ?>