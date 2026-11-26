@extends('layouts.admin')

@section('title', 'Pelanggan — Stemanika Admin')
@section('heading', 'Pelanggan')
@section('subheading', 'Daftar akun yang terdaftar di toko.')

@section('content')
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Pelanggan</th><th>Kontak</th><th>Alamat</th><th>Gender</th><th>Bergabung</th></tr></thead>
            <tbody>
                @forelse($user as $item)
                    <tr>
                        <td>
                            <div style="display:flex;gap:12px;align-items:center">
                                @if(empty($item->image) || $item->image === 'Unknown')
                                    <img class="table-media" src="{{ asset('images/avatar.svg') }}" alt="">
                                @else
                                    <img class="table-media" src="{{ asset('/storage/posts/' . $item->image) }}" alt="">
                                @endif
                                <div>
                                    <span class="table-title">{{ $item->fullname }}</span>
                                    <span class="table-sub">{{ '@' . $item->username }} · #{{ $item->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->email }}<span class="table-sub">{{ $item->phone }}</span></td>
                        <td style="max-width:280px">{{ $item->address }}</td>
                        <td>{{ $item->gender ?: '—' }}</td>
                        <td class="table-sub">{{ $item->created_at?->format('d M Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
