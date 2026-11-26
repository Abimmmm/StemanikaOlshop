<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Stemanika Olshop')</title>
    <meta name="description" content="Stemanika Olshop — koleksi busana dan aksesoris pilihan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>

<div class="topbar"><div class="wrap"><span><b>Baru</b> — koleksi musim ini sudah tersedia</span><span>Stemanika Olshop / Indonesia</span></div></div>

@php
    $navCartCount = auth()->check()
        ? \App\Models\CartItems::where('user_id', auth()->id())->count()
        : 0;
@endphp

<header class="site-header">
    <div class="wrap header-inner">
        <div class="nav nav--left">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('gallery', 1) }}">Koleksi</a>
            <a href="{{ route('search', ['query' => '']) }}">Pencarian</a>
        </div>

        <button class="menu-toggle" type="button" aria-controls="mobileNav" aria-expanded="false" aria-label="Buka menu" onclick="toggleMobileNav(this)">
            <span class="menu-open-icon"><x-icon name="menu" :size="22" /></span>
            <span class="menu-close-icon" hidden><x-icon name="x" :size="22" /></span>
        </button>

        <a href="{{ route('home') }}" class="brand" aria-label="Stemanika Olshop, kembali ke beranda">
            <span class="brand__name">STEMANIKA<sup>®</sup></span>
            <span class="brand__sub">Olshop</span>
        </a>

        <nav class="nav nav--right" aria-label="Menu akun">
            @auth
                <a href="{{ route('order') }}" class="nav-label">Pesanan</a>
                <a href="{{ route('akun', auth()->id()) }}" class="icon-link">
                    <x-icon name="user" :size="19" />
                    <span class="nav-label">Akun</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="nav-label">Masuk</a>
            @endauth
            <a href="{{ route('cart') }}" class="icon-link" aria-label="Keranjang belanja, {{ $navCartCount }} item">
                <x-icon name="shopping-bag" :size="19" />
                <span class="count-badge">{{ $navCartCount }}</span>
            </a>
        </nav>
    </div>

    <nav id="mobileNav" class="wrap mobile-nav" aria-label="Menu utama">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('gallery', 1) }}">Koleksi</a>
        <a href="{{ route('search', ['query' => '']) }}">Pencarian</a>
        @auth
            <a href="{{ route('cart') }}">Keranjang ({{ $navCartCount }})</a>
            <a href="{{ route('order') }}">Pesanan</a>
            <a href="{{ route('akun', auth()->id()) }}">Akun</a>
            <a href="{{ route('signOut') }}">Keluar</a>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Buat akun</a>
        @endauth
    </nav>
</header>

<main id="main">
    @if(session('message') || session('success') || session('error') || $errors->any())
        <div class="wrap flash-wrap">
            @if(session('message'))
                <div class="alert alert--success">{{ session('message') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert--success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert--error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert--error">
                    <strong>Periksa kembali data Anda.</strong>
                    <ul style="margin:6px 0 0 18px">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="footer-wordmark" aria-hidden="true">STEMANIKA</div>
    <div class="wrap footer-grid">
        <div>
            <a href="{{ route('home') }}" class="brand">
                <span class="brand__name">STEMANIKA<sup>®</sup></span>
                <span class="brand__sub">Olshop</span>
            </a>
            <p>Kemeja, gaun, kerudung, dan aksesoris pilihan. Katalog dan stok diperbarui dari toko.</p>
        </div>
        <div class="footer-col">
            <h4>Jelajahi</h4>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('gallery', 1) }}">Semua koleksi</a>
            <a href="{{ route('search', ['query' => 'Kaos']) }}">Kaos</a>
            <a href="{{ route('search', ['query' => 'Gaun']) }}">Gaun</a>
        </div>
        <div class="footer-col">
            <h4>Akun</h4>
            @auth
                <a href="{{ route('akun', auth()->id()) }}">Profil saya</a>
                <a href="{{ route('order') }}">Pesanan saya</a>
                <a href="{{ route('cart') }}">Keranjang</a>
                <a href="{{ route('signOut') }}">Keluar</a>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Buat akun</a>
                <a href="{{ route('cart') }}">Keranjang</a>
            @endauth
        </div>
        <div class="footer-col">
            <h4>Toko</h4>
            <a href="{{ route('adminLogin') }}">Admin</a>
            <a href="{{ route('search', ['query' => 'Kerudung']) }}">Kerudung</a>
            <a href="{{ route('search', ['query' => 'Aksesoris']) }}">Aksesoris</a>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <span>&copy; {{ date('Y') }} Stemanika Olshop</span>
        <span>Dibuat dengan Laravel</span>
    </div>
</footer>

<script>
    function toggleMobileNav(button) {
        const nav = document.getElementById('mobileNav');
        const open = nav.classList.toggle('is-open');
        button.setAttribute('aria-expanded', open ? 'true' : 'false');
        button.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        button.querySelector('.menu-open-icon').hidden = open;
        button.querySelector('.menu-close-icon').hidden = !open;
    }
</script>
@stack('scripts')
</body>
</html>
