@extends('layouts.admin')

@section('title', 'Pesanan — Stemanika Admin')
@section('heading', 'Pesanan')
@section('subheading', 'Proses pesanan dan perbarui status pengiriman.')

@section('content')
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($order as $item)
                    @php($customer = $user->firstWhere('id', $item->user_id))
                    <tr>
                        <td>
                            <span class="table-title">#{{ $item->order_id }}</span>
                            <span class="table-sub">{{ $item->order_date }} · {{ $item->provider }}</span>
                        </td>
                        <td>{{ $customer->fullname ?? 'Pelanggan' }}<span class="table-sub">{{ $customer->phone ?? '' }}</span></td>
                        <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                        <td><span class="status {{ $item->payment_status === 'Sudah dibayar' ? 'status--done' : 'status--unpaid' }}">{{ $item->payment_status }}</span></td>
                        <td><span class="status {{ $item->order_status === 'Paket telah sampai' ? 'status--done' : ($item->order_status === 'Menunggu respon penjual' ? 'status--wait' : 'status--ship') }}">{{ $item->order_status }}</span></td>
                        <td>
                            <div class="table-actions">
                                @if($item->order_status === 'Menunggu respon penjual')
                                    <a class="btn btn--gold btn--sm" href="{{ route('adminOrder.update', $item->order_id) }}">Terima pesanan</a>
                                @elseif($item->order_status === 'Paket sedang dikemas')
                                    <a class="btn btn--gold btn--sm" href="{{ route('adminOrder.update2', $item->order_id) }}">Kirim ke kurir</a>
                                @elseif($item->order_status === 'Paket telah dikirim ke kurir')
                                    <a class="btn btn--gold btn--sm" href="{{ route('adminOrder.update3', $item->order_id) }}">Kirim ke tujuan</a>
                                @elseif($item->order_status === 'Paket sedang diperjalanan')
                                    <a class="btn btn--gold btn--sm" href="{{ route('adminOrder.update4', $item->order_id) }}">Tandai sampai</a>
                                @else
                                    <span class="table-sub">Selesai</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="admin-empty">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
