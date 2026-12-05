<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Politeknik Prasetiya Mandiri</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="login">
    <div class="login-side">
        <div class="logo"><span class="mark">PPM</span> Politeknik Prasetiya Mandiri</div>
        <h2>Portal Biodata Mahasiswa</h2>
        <p>Kelola data mahasiswa dalam satu tempat.</p>
    </div>
    <div class="login-form">
        <form class="card" method="POST" action="{{ route('login.process') }}" novalidate>
            @csrf
            <div>
                <h1 class="h2">Masuk ke portal</h1>
                <p class="muted">Gunakan email kampus atau NIM Anda.</p>
            </div>

            {{-- Area notifikasi validasi / kegagalan login --}}
            @if ($errors->any())
                <div class="alert alert-err" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @if (session('status'))
                <div class="alert alert-ok" role="status">{{ session('status') }}</div>
            @endif

            <div class="field">
                <label class="lbl" for="email">Email / NIM</label>
                <input class="in @error('email') err @enderror" id="email" name="email" type="text"
                       value="{{ old('email') }}" autocomplete="username" placeholder="contoh: 2210512001" autofocus>
            </div>
            <div class="field">
                <label class="lbl" for="password">Kata sandi</label>
                <input class="in @error('password') err @enderror" id="password" name="password" type="password"
                       autocomplete="current-password" placeholder="Masukkan kata sandi">
            </div>
            <label class="chk"><input type="checkbox" name="remember" value="1"> Ingat sesi saya</label>
            <button class="btn btn-primary btn-block" type="submit">Masuk</button>
        </form>
    </div>
</div>
</body>
</html>
