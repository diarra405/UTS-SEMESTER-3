<?php $__env->startSection('title', 'Detail Biodata'); ?>

<?php $__env->startSection('content'); ?>
<p class="cap"><a href="<?php echo e(route('biodata.index')); ?>">Daftar biodata</a> / Detail</p>
<div class="card form-card">
    <div class="who">
        <?php if($biodata->foto_url): ?>
            <img class="av av-lg" src="<?php echo e($biodata->foto_url); ?>" alt="Foto <?php echo e($biodata->nama_lengkap); ?>">
        <?php else: ?>
            <span class="av av-lg"><?php echo e($biodata->inisial); ?></span>
        <?php endif; ?>
        <div>
            <h1 class="h2"><?php echo e($biodata->nama_lengkap); ?></h1>
            <span class="badge b-<?php echo e($biodata->program_studi); ?>"><?php echo e($biodata->prodi_label); ?></span>
        </div>
    </div>
    <dl class="detail">
        <dt>NIM</dt><dd><?php echo e($biodata->nim); ?></dd>
        <dt>Jenis kelamin</dt><dd><?php echo e($biodata->jenis_kelamin_label); ?></dd>
        <dt>Tanggal lahir</dt><dd><?php echo e($biodata->tanggal_lahir->translatedFormat('d F Y')); ?></dd>
        <dt>Nomor HP</dt><dd><?php echo e($biodata->no_hp); ?></dd>
        <dt>Alamat</dt><dd><?php echo e($biodata->alamat); ?></dd>
    </dl>
    <div class="foot">
        <a class="btn btn-secondary" href="<?php echo e(route('biodata.index')); ?>">Kembali</a>
        <a class="btn btn-primary" href="<?php echo e(route('biodata.edit', $biodata)); ?>">Edit</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ppm-biodata\resources\views/biodata/show.blade.php ENDPATH**/ ?>