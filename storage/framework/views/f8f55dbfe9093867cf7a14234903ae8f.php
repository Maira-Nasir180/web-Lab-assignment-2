
<?php $__env->startSection('content'); ?>
<h3>All Users</h3>

<form method="GET" action="<?php echo e(route('users.index')); ?>" class="d-flex mb-3">
    <input type="text" name="search" class="form-control me-2" placeholder="Search by email..." value="<?php echo e($search ?? ''); ?>">
    <button class="btn btn-primary">Search</button>
    <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary ms-2">Reset</a>
</form>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>#</th><th>Photo</th><th>Name</th><th>Email</th>
            <th>CNIC</th><th>Telephone</th><th>Comments</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($loop->iteration); ?></td>
            <td>
                <?php if($user->profile_picture): ?>
                    <img src="<?php echo e(asset('uploads/'.$user->profile_picture)); ?>" width="50" height="50" class="rounded-circle">
                <?php else: ?>
                    <span class="text-muted">No photo</span>
                <?php endif; ?>
            </td>
            <td><?php echo e($user->name); ?></td>
            <td><?php echo e($user->email); ?></td>
            <td><?php echo e($user->cnic); ?></td>
            <td><?php echo e($user->telephone); ?></td>
            <td><?php echo e($user->comments); ?></td>
            <td>
                <a href="<?php echo e(route('users.edit', $user->id)); ?>" class="btn btn-warning btn-sm">Edit</a>
                <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo e($user->id); ?>)">Delete</button>
                <form id="delete-<?php echo e($user->id); ?>" action="<?php echo e(route('users.destroy', $user->id)); ?>" method="POST" style="display:none">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                </form>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="8" class="text-center">No users found.</td></tr>
    <?php endif; ?>
    </tbody>
</table>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this user?')) {
        document.getElementById('delete-' + id).submit();
    }
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('users.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\x\htdocs\UserManagement\resources\views/users/index.blade.php ENDPATH**/ ?>