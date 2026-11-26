@extends('layouts.admin')

@section('title', 'Rating — Stemanika Admin')
@section('heading', 'Rating & ulasan')
@section('subheading', 'Umpan balik pelanggan untuk produk yang dibeli.')

@section('content')
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Pelanggan</th><th>Produk</th><th>Nilai</th><th>Ulasan</th><th>Tanggal</th></tr></thead>
            <tbody>
                @forelse($rating as $item)
                    <tr>
                        <td>
                            <span class="table-title">{{ $user->firstWhere('id', $item->user_id)?->fullname ?? 'Pelanggan' }}</span>
                            <span class="table-sub">{{ $user->firstWhere('id', $item->user_id)?->email }}</span>
                        </td>
                        <td>{{ $product->firstWhere('id', $item->product_id)?->name ?? 'Produk' }}</td>
                        <td><x-stars :rating="$item->stars" :size="13" /></td>
                        <td style="max-width:340px">{{ $item->review ?: '—' }}</td>
                        <td class="table-sub">{{ $item->created_at?->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada rating.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
