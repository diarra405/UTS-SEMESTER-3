<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Biodata') · Politeknik Prasetiya Mandiri</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="top">
    <a class="brand" href="{{ route('biodata.index') }}"><span class="mark">PPM</span> Portal Biodata</a>
    <span class="grow"></span>
    <span class="muted">{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
    </form>
</header>
<main class="page">
    @if (session('success'))
        <div class="alert alert-ok" role="status">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>
@stack('scripts')
</body>
</html>
