<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Stemanika Olshop')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-rail">
        <a href="{{ route('admin') }}" class="admin-brand">
            <span class="brand-mark">S</span>
            <span class="brand-text">
                <span class="brand__name">Stemanika</span>
                <span class="brand__sub">Admin</span>
            </span>
        </a>

        <nav class="admin-nav" aria-label="Navigasi admin">
            <a href="{{ route('admin') }}" @class(['is-active' => request()->routeIs('admin')])><x-icon name="home" /> Dashboard</a>
            <a href="{{ route('viewAllProduct') }}" @class(['is-active' => request()->routeIs('viewAllProduct') || request()->routeIs('viewAllProductVariant')])><x-icon name="shopping-bag" /> Produk</a>
            <a href="{{ route('viewCategories') }}" @class(['is-active' => request()->routeIs('viewCategories')])><x-icon name="tag" /> Kategori</a>
            <a href="{{ route('viewAllRating') }}" @class(['is-active' => request()->routeIs('viewAllRating')])><x-icon name="star" /> Rating</a>
            <a href="{{ route('viewAllOrders') }}" @class(['is-active' => request()->routeIs('viewAllOrders')])><x-icon name="list" /> Pesanan</a>
            <a href="{{ route('viewCustomers') }}" @class(['is-active' => request()->routeIs('viewCustomers')])><x-icon name="users" /> Pelanggan</a>
        </nav>

        <div class="admin-rail__foot">
            Masuk sebagai admin
            <a href="{{ route('home') }}"><x-icon name="arrow-left" :size="14" /> Lihat toko</a>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-top">
            <div>
                <h1>@yield('heading')</h1>
                <p>@yield('subheading')</p>
            </div>
            <div class="admin-user">
                <img src="{{ asset('images/avatar.svg') }}" alt="">
                <span>Market Admin</span>
            </div>
        </div>

        @if(session('message') || session('success') || session('error') || $errors->any())
            @if(session('message'))<div class="alert alert--success">{{ session('message') }}</div>@endif
            @if(session('success'))<div class="alert alert--success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert--error">{{ session('error') }}</div>@endif
            @if($errors->any())
                <div class="alert alert--error">
                    <strong>Periksa kembali data.</strong>
                    <ul style="margin:6px 0 0 18px">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
