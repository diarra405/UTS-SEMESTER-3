<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Politeknik Prasetiya Mandiri</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="login">
    <div class="login-side">
        <div class="logo"><span class="mark">PPM</span> Politeknik Prasetiya Mandiri</div>
        <h2>Portal Biodata Mahasiswa</h2>
        <p>Kelola data mahasiswa dalam satu tempat.</p>
    </div>
    <div class="login-form">
        <form class="card" method="POST" action="<?php echo e(route('login.process')); ?>" novalidate>
            <?php echo csrf_field(); ?>
            <div>
                <h1 class="h2">Masuk ke portal</h1>
                <p class="muted">Gunakan email kampus atau NIM Anda.</p>
            </div>

            
            <?php if($errors->any()): ?>
                <div class="alert alert-err" role="alert">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
            <?php if(session('status')): ?>
                <div class="alert alert-ok" role="status"><?php echo e(session('status')); ?></div>
            <?php endif; ?>

            <div class="field">
                <label class="lbl" for="email">Email / NIM</label>
                <input class="in <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> err <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" name="email" type="text"
                       value="<?php echo e(old('email')); ?>" autocomplete="username" placeholder="contoh: 2210512001" autofocus>
            </div>
            <div class="field">
                <label class="lbl" for="password">Kata sandi</label>
                <input class="in <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> err <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password" name="password" type="password"
                       autocomplete="current-password" placeholder="Masukkan kata sandi">
            </div>
            <label class="chk"><input type="checkbox" name="remember" value="1"> Ingat sesi saya</label>
            <button class="btn btn-primary btn-block" type="submit">Masuk</button>
        </form>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\ppm-biodata\resources\views/auth/login.blade.php ENDPATH**/ ?>