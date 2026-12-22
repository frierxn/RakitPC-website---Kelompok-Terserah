<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin RakitPC')</title>
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body>
<div class="adm">
    <aside class="sd">
        <div class="lg"><b>Rakit</b>PC <span class="tag">Admin</span></div>
        <nav>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">Dashboard</a>
            <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'on' : '' }}">Produk</a>
            <a href="{{ route('admin.pesanan.index') }}" class="{{ request()->routeIs('admin.pesanan.*') ? 'on' : '' }}">Pesanan</a>
        </nav>
        <div class="sdf">
            <div class="mu sm">{{ auth()->user()->email }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn o s">Keluar</button>
            </form>
        </div>
    </aside>
    <section class="ct">
        @if(session('success'))
            <div class="toast success" style="background:#15803d;color:white;padding:10px;border-radius:8px;margin-bottom:20px;">{{ session('success') }}</div>
        @endif
        @yield('content')
    </section>
</div>
</body>
</html>