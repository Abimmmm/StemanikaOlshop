@extends('layouts.auth')

@section('title', 'Buat akun — Stemanika Olshop')
@section('form-title', 'Buat akun')
@section('form-subtitle', 'Simpan alamat, pantau pesanan, dan lanjutkan koleksi Anda.')
@section('aside-title', 'Satu akun. Satu katalog.')
@section('aside-copy', 'Simpan alamat dan pantau pesanan tanpa mengisi ulang data setiap kali checkout.')

@section('form')
    @if(isset($errorRegister))
        <div class="alert alert--error">{{ $errorRegister }}</div>
    @endif

    <form action="{{ route('customRegistration') }}" method="post">
        @csrf
        <div class="field">
            <label class="label" for="username">Username</label>
            <input class="input" id="username" type="text" name="username" value="{{ old('username') }}" autocomplete="username" required>
        </div>
        <div class="field">
            <label class="label" for="fullname">Nama lengkap</label>
            <input class="input" id="fullname" type="text" name="fullname" value="{{ old('fullname') }}" autocomplete="name" required>
        </div>
        <div class="field">
            <label class="label" for="email">Email</label>
            <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
        </div>
        <div class="field">
            <label class="label" for="password">Password</label>
            <input class="input" id="password" type="password" name="password" autocomplete="new-password" required>
        </div>
        <div class="field">
            <label class="label" for="confirmpassword">Konfirmasi password</label>
            <input class="input" id="confirmpassword" type="password" name="confirmpassword" autocomplete="new-password" required>
        </div>
        <button class="btn btn--gold btn--block" type="submit">Buat akun</button>
    </form>
@endsection

@section('footer')
    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
@endsection
