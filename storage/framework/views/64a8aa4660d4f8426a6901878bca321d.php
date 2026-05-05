
<?php $__env->startSection('content'); ?>
<h3>Edit User</h3>
<form method="POST" action="<?php echo e(route('users.update', $user->id)); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?php echo e($user->name); ?>" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?php echo e($user->email); ?>" required>
    </div>
    <div class="mb-3">
        <label>CNIC</label>
        <input type="text" name="cnic" class="form-control" value="<?php echo e($user->cnic); ?>" required>
    </div>
    <div class="mb-3">
        <label>Telephone</label>
        <input type="text" name="telephone" class="form-control" value="<?php echo e($user->telephone); ?>" required>
    </div>
    <div class="mb-3">
        <label>Comments</label>
        <textarea name="comments" class="form-control"><?php echo e($user->comments); ?></textarea>
    </div>
    <div class="mb-3">
        <label>Profile Picture</label><br>
        <?php if($user->profile_picture): ?>
            <img src="<?php echo e(asset('uploads/'.$user->profile_picture)); ?>" width="60" class="mb-2 rounded">
        <?php endif; ?>
        <input type="file" name="profile_picture" class="form-control" accept="image/*">
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary">Cancel</a>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('users.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\x\htdocs\UserManagement\resources\views/users/edit.blade.php ENDPATH**/ ?>