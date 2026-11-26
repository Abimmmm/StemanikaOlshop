@extends('layouts.auth')

@section('title', 'Masuk — Stemanika Olshop')
@section('form-title', 'Masuk')
@section('form-subtitle', 'Lanjutkan belanja dan pantau pesanan Anda.')
@section('aside-title', 'Kembali ke koleksi yang Anda suka.')
@section('aside-copy', 'Masuk untuk melihat keranjang, riwayat pesanan, dan alamat pengiriman yang tersimpan.')

@section('form')
    @if(isset($error))
        <div class="alert alert--error">{{ $error }}</div>
    @endif

    <form action="{{ route('customLogin') }}" method="post">
        @csrf
        <div class="field">
            <label class="label" for="email">Email</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div class="field">
            <label class="label" for="password">Password</label>
            <input class="input" id="password" type="password" name="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn--gold btn--block" type="submit">Masuk</button>
    </form>
@endsection

@section('footer')
    Belum punya akun? <a href="{{ route('register') }}">Buat akun</a>
@endsection
