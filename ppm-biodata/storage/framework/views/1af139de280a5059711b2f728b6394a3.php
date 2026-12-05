<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Portal Biodata'); ?> · Politeknik Prasetiya Mandiri</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<header class="top">
    <a class="brand" href="<?php echo e(route('biodata.index')); ?>"><span class="mark">PPM</span> Portal Biodata</a>
    <span class="grow"></span>
    <span class="muted"><?php echo e(auth()->user()->name); ?></span>
    <form method="POST" action="<?php echo e(route('logout')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
    </form>
</header>
<main class="page">
    <?php if(session('success')): ?>
        <div class="alert alert-ok" role="status"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\ppm-biodata\resources\views/layouts/app.blade.php ENDPATH**/ ?>