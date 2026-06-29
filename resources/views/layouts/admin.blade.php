<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ASCL Admin')</title>
    <link rel="stylesheet" href="{{ asset('css/ascl.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<header class="admin-header">
    <div class="admin-header-inner">
        <div class="admin-header-brand">
            <img src="{{ asset('images/ascl-logo.png') }}" alt="ASCL Logo" class="admin-logo">
            <div>
                <div class="admin-header-title">ASCL Admin Panel</div>
                <div class="admin-header-sub">Aizawl Smart City Ltd &mdash; Internal Use Only</div>
            </div>
        </div>
        <a href="{{ route('home') }}" class="admin-back-site">← Public Site</a>
    </div>
</header>

<main class="admin-body">
    @if(session('success'))
        <div class="admin-flash admin-flash--success">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

</body>
</html>