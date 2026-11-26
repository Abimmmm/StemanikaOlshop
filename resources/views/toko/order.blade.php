@extends('layouts.shop')

@section('title', 'Pesanan — Stemanika Olshop')

@section('content')
    <div class="wrap">
        <div class="page-head">
            <div>
                <div class="eyebrow">Akun</div>
                <h1>Pesanan saya</h1>
                <p>{{ $order->count() }} pesanan tercatat di akun Anda.</p>
            </div>
            <a href="{{ route('gallery', 1) }}" class="text-link">Lanjut belanja <x-icon name="arrow-right" :size="14" /></a>
        </div>

        @if($order->isEmpty())
            <div class="empty" style="margin:40px 0 72px">
                <x-icon name="package" :size="42" />
                <h2>Belum ada pesanan</h2>
                <p>Setelah checkout, pesanan Anda akan muncul di halaman ini beserta status pengirimannya.</p>
                <a href="{{ route('gallery', 1) }}" class="btn">Mulai belanja</a>
            </div>
        @else
            <div class="order-list">
                @foreach($order as $orders)
                    @php
                        $statusClass = match ($orders->order_status) {
                            'Paket telah sampai' => 'status--done',
                            'Paket sedang dikemas', 'Paket telah dikirim ke kurir', 'Paket sedang diperjalanan' => 'status--ship',
                            default => 'status--wait',
                        };
                        $paymentClass = $orders->payment_status === 'Sudah dibayar' ? 'status--done' : 'status--unpaid';
                    @endphp
                    <article class="order-card">
                        <div class="order-card__top">
                            <div>
                                <div class="eyebrow" style="margin-bottom:6px">Pesanan #{{ $orders->order_id }}</div>
                                <h2>{{ \Illuminate\Support\Carbon::parse($orders->order_date)->format('d M Y') }}</h2>
                                <div class="muted" style="font-size:12px;margin-top:6px">Pembayaran {{ $orders->provider }} · {{ $orders->shipper }}</div>
                            </div>
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                <span class="status {{ $statusClass }}">{{ $orders->order_status }}</span>
                                <span class="status {{ $paymentClass }}">{{ $orders->payment_status }}</span>
                            </div>
                        </div>

                        <div class="order-card__meta">
                            <div><span>Total</span><strong>Rp {{ number_format($orders->total_price, 0, ',', '.') }}</strong></div>
                            <div><span>Ongkir</span><strong>Rp {{ number_format($orders->shipping_price, 0, ',', '.') }}</strong></div>
                            <div style="flex:1;min-width:220px"><span>Lacak</span><strong>{{ $orders->track && $orders->track !== 'None' ? $orders->track : 'Belum ada informasi' }}</strong></div>
                        </div>

                        <div class="order-card__actions">
                            <a href="{{ route('orderDetails', $orders->order_id) }}" class="btn btn--ghost btn--sm">Lihat detail</a>
                            @if($orders->payment_status === 'Belum dibayar' && $orders->order_status === 'Paket telah sampai')
                                <a href="{{ route('order.payment', $orders->order_id) }}" class="btn btn--gold btn--sm">Bayar sekarang</a>
                            @endif
                            @if($orders->payment_status === 'Sudah dibayar' && $orders->order_status === 'Paket telah sampai')
                                <a href="{{ route('order.delete', $orders->order_id) }}" class="btn btn--danger btn--sm">Hapus</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
