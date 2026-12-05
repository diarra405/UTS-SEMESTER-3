<?php $__env->startSection('title', 'Daftar Biodata'); ?>

<?php $__env->startSection('content'); ?>
<div class="bar">
    <div>
        <h1 class="h2">Daftar biodata mahasiswa</h1>
        <p class="muted"><?php echo e($biodatas->count()); ?> mahasiswa terdaftar</p>
    </div>
    <div class="tools">
        <form method="GET" action="<?php echo e(route('biodata.index')); ?>">
            <input class="in" style="width:240px" type="search" name="q" value="<?php echo e($q); ?>" placeholder="Cari nama atau NIM" aria-label="Cari">
        </form>
        <a class="btn btn-primary" href="<?php echo e(route('biodata.create')); ?>">+ Tambah Biodata</a>
    </div>
</div>

<div class="tbl-wrap">
    <table>
        <thead>
        <tr><th>Mahasiswa</th><th>NIM</th><th>Program Studi</th><th>Jenis Kelamin</th><th>Nomor HP</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $biodatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td>
                    <div class="who">
                        <?php if($b->foto_url): ?>
                            <img class="av" src="<?php echo e($b->foto_url); ?>" alt="Foto <?php echo e($b->nama_lengkap); ?>">
                        <?php else: ?>
                            <span class="av"><?php echo e($b->inisial); ?></span>
                        <?php endif; ?>
                        <?php echo e($b->nama_lengkap); ?>

                    </div>
                </td>
                <td><?php echo e($b->nim); ?></td>
                <td><span class="badge b-<?php echo e($b->program_studi); ?>"><?php echo e($b->prodi_label); ?></span></td>
                <td><?php echo e($b->jenis_kelamin_label); ?></td>
                <td><?php echo e($b->no_hp); ?></td>
                <td>
                    <div class="acts">
                        <a class="btn btn-secondary btn-sm" href="<?php echo e(route('biodata.show', $b)); ?>">Detail</a>
                        <a class="btn btn-secondary btn-sm" href="<?php echo e(route('biodata.edit', $b)); ?>">Edit</a>
                        <button type="button" class="btn btn-danger btn-sm" data-delete
                                data-action="<?php echo e(route('biodata.destroy', $b)); ?>" data-name="<?php echo e($b->nama_lengkap); ?>">Hapus</button>
                    </div>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="empty">Belum ada data. Klik “+ Tambah Biodata” untuk mulai.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>


<dialog id="dlg">
    <form method="POST" id="delForm">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <div>
            <h3 class="h2" style="font-size:18px">Hapus biodata?</h3>
            <p class="muted">Data <strong id="delName"></strong> akan dihapus permanen.</p>
        </div>
        <div class="foot" style="border:0;padding:0">
            <button type="button" class="btn btn-secondary" id="delCancel">Batal</button>
            <button type="submit" class="btn btn-danger">Ya, hapus</button>
        </div>
    </form>
</dialog>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const dlg = document.getElementById('dlg');
    document.querySelectorAll('[data-delete]').forEach(btn => btn.addEventListener('click', () => {
        document.getElementById('delForm').action = btn.dataset.action;
        document.getElementById('delName').textContent = btn.dataset.name;
        dlg.showModal();
    }));
    document.getElementById('delCancel').addEventListener('click', () => dlg.close());
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ppm-biodata\resources\views/biodata/index.blade.php ENDPATH**/ ?>