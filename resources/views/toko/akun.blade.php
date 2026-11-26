@extends('layouts.shop')

@section('title', 'Akun — Stemanika Olshop')

@section('content')
    <div class="wrap">
        <div class="page-head">
            <div>
                <div class="eyebrow">Akun</div>
                <h1>Profil saya</h1>
                <p>Kelola data pengiriman dan keamanan akun Anda.</p>
            </div>
        </div>

        <div class="account-layout">
            <aside>
                <div class="account-card">
                    @if(empty($akun->image) || $akun->image === 'Unknown')
                        <img src="{{ asset('images/avatar.svg') }}" alt="Avatar {{ $akun->fullname }}">
                    @else
                        <img src="{{ asset('/storage/posts/' . $akun->image) }}" alt="Avatar {{ $akun->fullname }}">
                    @endif
                    <h2>{{ $akun->fullname }}</h2>
                    <p class="muted" style="font-size:12px">{{ '@' . $akun->username }}</p>
                    <p class="muted" style="font-size:12px;margin-top:4px">{{ $akun->email }}</p>

                    <nav class="account-nav" aria-label="Menu akun">
                        <a href="{{ route('order') }}">Pesanan ({{ $order->count() }})</a>
                        <a href="{{ route('cart') }}">Keranjang ({{ $cart->count() }})</a>
                        <a href="{{ route('gallery', 1) }}">Lanjut belanja</a>
                        <a href="{{ route('signOut') }}">Keluar</a>
                    </nav>
                </div>
            </aside>

            <section class="account-panel">
                <h1>Data profil</h1>
                <p>Perbarui nama, kontak, dan alamat pengiriman. Foto profil wajib diunggah ulang setiap menyimpan perubahan.</p>

                <form action="{{ route('akun.update') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $akun->id }}">
                    <input type="hidden" name="url" value="{{ URL::current() }}">

                    <div class="form-grid">
                        <div class="field">
                            <label class="label" for="fullname">Nama lengkap</label>
                            <input class="input" id="fullname" type="text" name="fullname" value="{{ old('fullname', $akun->fullname) }}" required>
                        </div>
                        <div class="field">
                            <label class="label" for="username">Username</label>
                            <input class="input" id="username" type="text" name="username" value="{{ old('username', $akun->username) }}" required>
                        </div>
                        <div class="field">
                            <label class="label" for="birthday">Tanggal lahir</label>
                            <input class="input" id="birthday" type="date" name="birthday" value="{{ old('birthday', $akun->birthday) }}" required>
                        </div>
                        <div class="field">
                            <label class="label" for="gender">Jenis kelamin</label>
                            <select class="select" id="gender" name="gender" required>
                                <option value="" @selected(!$akun->gender)>Pilih</option>
                                <option value="Male" @selected($akun->gender === 'Male')>Laki-laki</option>
                                <option value="Female" @selected($akun->gender === 'Female')>Perempuan</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="label" for="phone">Nomor telepon</label>
                            <input class="input" id="phone" type="tel" name="phone" value="{{ old('phone', $akun->phone) }}" placeholder="62xxxxxxxxxx" required>
                            <span class="form-note">Gunakan format 62 diikuti 10–12 angka.</span>
                        </div>
                        <div class="field">
                            <label class="label" for="email">Email</label>
                            <input class="input" id="email" type="email" value="{{ $akun->email }}" disabled>
                            <span class="form-note">Email tidak dapat diubah dari halaman ini.</span>
                        </div>
                        <div class="field" style="grid-column:1/-1">
                            <label class="label" for="address">Alamat pengiriman</label>
                            <textarea class="textarea" id="address" name="address" required>{{ old('address', $akun->address) }}</textarea>
                        </div>
                        <div class="field" style="grid-column:1/-1">
                            <label class="label" for="image">Foto profil</label>
                            <input class="input input-file" id="image" type="file" name="image" accept="image/jpeg,image/png" required>
                            <span class="form-note">JPG atau PNG. Foto lama akan diganti.</span>
                        </div>
                    </div>

                    <button class="btn btn--gold" type="submit">Simpan perubahan</button>
                </form>
            </section>
        </div>
    </div>
@endsection
