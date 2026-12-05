<?php $__env->startSection('title', 'Tambah Biodata'); ?>

<?php $__env->startSection('content'); ?>
<p class="cap"><a href="<?php echo e(route('biodata.index')); ?>">Daftar biodata</a> / Tambah biodata</p>
<form class="card form-card" method="POST" action="<?php echo e(route('biodata.store')); ?>" enctype="multipart/form-data" novalidate>
    <h1 class="h2">Tambah biodata</h1>
    <?php echo $__env->make('biodata._form', ['method' => 'POST'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ppm-biodata\resources\views/biodata/create.blade.php ENDPATH**/ ?>