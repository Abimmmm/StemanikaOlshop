@extends('layouts.auth')

@section('title', 'Admin — Stemanika Olshop')
@section('form-title', 'Admin')
@section('form-subtitle', 'Masuk ke panel pengelolaan toko.')
@section('aside-eyebrow', 'Panel toko')
@section('aside-title', 'Kelola katalog dengan tenang.')
@section('aside-copy', 'Perbarui produk, varian, pesanan, dan ulasan pelanggan dari satu tempat.')

@section('form')
    <form action="{{ route('adminVerify') }}" method="post">
        @csrf
        <div class="field">
            <label class="label" for="username">Username</label>
            <input class="input" id="username" type="text" name="username" autocomplete="username" required>
        </div>
        <div class="field">
            <label class="label" for="password">Password</label>
            <input class="input" id="password" type="password" name="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn--gold btn--block" type="submit">Masuk ke panel</button>
    </form>
@endsection

@section('footer')
    <a href="{{ route('home') }}">Kembali ke toko</a>
@endsection
