<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Akun — Stemanika Olshop')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<div class="auth-page">
    <aside class="auth-aside">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark">S</span>
            <span class="brand-text">
                <span class="brand__name">Stemanika</span>
                <span class="brand__sub">Olshop</span>
            </span>
        </a>

        <div>
            <div class="eyebrow">@yield('aside-eyebrow', 'Koleksi Stemanika')</div>
            <h2>@yield('aside-title', 'Busana yang tenang untuk hari yang panjang.')</h2>
            <p>@yield('aside-copy', 'Potongan nyaman, warna yang mudah dipadukan, dan detail yang tidak berlebihan.')</p>
        </div>

        <div style="font-family:var(--mono);font-size:9px;letter-spacing:0.12em;text-transform:uppercase;color:rgba(255,255,255,0.6)">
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
