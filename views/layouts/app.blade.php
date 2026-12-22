<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RakitPC')</title>
    @vite(['resources/css/app.css'])
</head>
<body>
    <header>
        <nav id="nav">
            <a class="lg" href="{{ route('home') }}"><b>Rakit</b>PC</a>
            <div class="nl">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('katalog') }}">Produk</a>
                @auth
                    <a href="{{ route('history.index') }}">Riwayat</a>
                @endauth
            </div>
            <div class="nr">
                <a href="{{ route('cart.index') }}">Keranjang
                    <span class="bd">{{ auth()->check() ? auth()->user()->cartItems()->sum('qty') : 0 }}</span>
                </a>
                @auth
                    <a href="{{ route('profile.edit') }}">{{ explode(' ', auth()->user()->nama ?? auth()->user()->name)[0] }}</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button class="btn o s">Keluar</button>
                    </form>
                @else
                    <a class="btn o s" href="{{ route('login') }}">Masuk</a>
                    <a class="btn s" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main id="app">
        @if(session('success'))
            <div class="toast success" style="background:#15803d;color:white;padding:10px;border-radius:8px;margin-bottom:20px;">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="toast error" style="background:#b91c1c;color:white;padding:10px;border-radius:8px;margin-bottom:20px;">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="fo">© 2026 RakitPC – Toko komponen PC</footer>
    @stack('scripts')
</body>
</html>