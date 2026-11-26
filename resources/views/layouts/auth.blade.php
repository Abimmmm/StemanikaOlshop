<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Akun — Stemanika Olshop')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<div class="auth-page">
    <aside class="auth-aside">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand__name">STEMANIKA</span>
            <span class="brand__sub">Olshop</span>
        </a>

        <div>
            <div class="eyebrow" style="color:#d9b87a">@yield('aside-eyebrow', 'Koleksi Stemanika')</div>
            <h2>@yield('aside-title', 'Busana yang tenang untuk hari yang panjang.')</h2>
            <p>@yield('aside-copy', 'Potongan nyaman, warna yang mudah dipadukan, dan detail yang tidak berlebihan.')</p>
        </div>

        <div style="font-size:10px;letter-spacing:0.16em;text-transform:uppercase;color:rgba(248,243,234,0.55)">
            &copy; {{ date('Y') }} Stemanika Olshop
        </div>
    </aside>

    <main class="auth-panel">
        <div class="auth-card">
            <a href="{{ route('home') }}" class="auth-back"><x-icon name="arrow-left" :size="14" /> Kembali ke toko</a>

            @if(session('message'))
                <div class="alert alert--success">{{ session('message') }}</div>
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

            <h1>@yield('form-title')</h1>
            <p>@yield('form-subtitle')</p>

            @yield('form')

            <p class="auth-foot">@yield('footer')</p>
        </div>
    </main>
</div>
</body>
</html>
