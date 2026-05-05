<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">User Management System</span>
    <a href="<?php echo e(route('users.index')); ?>" class="btn btn-light btn-sm me-2">All Users</a>
    <a href="<?php echo e(route('users.create')); ?>" class="btn btn-success btn-sm">+ Register</a>
</nav>
<div class="container mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\x\htdocs\UserManagement\resources\views/users/layout.blade.php ENDPATH**/ ?>