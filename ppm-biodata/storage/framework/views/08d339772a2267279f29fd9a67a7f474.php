<?php $__env->startSection('title', 'Edit Biodata'); ?>

<?php $__env->startSection('content'); ?>
<p class="cap"><a href="<?php echo e(route('biodata.index')); ?>">Daftar biodata</a> / Edit biodata</p>
<form class="card form-card" method="POST" action="<?php echo e(route('biodata.update', $biodata)); ?>" enctype="multipart/form-data" novalidate>
    <h1 class="h2">Edit biodata</h1>
    <?php echo $__env->make('biodata._form', ['method' => 'PUT'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ppm-biodata\resources\views/biodata/edit.blade.php ENDPATH**/ ?>