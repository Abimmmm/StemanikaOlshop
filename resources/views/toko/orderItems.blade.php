@extends('layouts.shop')

@section('title', 'Detail pesanan — Stemanika Olshop')

@section('content')
    @php
        $orderId = request()->route('id');
        $thisOrder = $order->firstWhere('order_id', $orderId);
        $itemsSubtotal = $item->sum('subtotal');
        $step = match ($thisOrder->order_status ?? '') {
            'Paket telah sampai' => 4,
            'Paket telah dikirim ke kurir', 'Paket sedang diperjalanan' => 3,
            'Paket sedang dikemas' => 2,
            default => 1,
        };
    @endphp

    <div class="wrap">
        <div class="page-head">
            <div>
                <div class="eyebrow">Pesanan #{{ $orderId }}</div>
                <h1>Detail pesanan</h1>
                <p>Rincian produk, pembayaran, dan perjalanan paket Anda.</p>
            </div>
            <a href="{{ route('order') }}" class="text-link"><x-icon name="arrow-left" :size="14" /> Kembali ke pesanan</a>
        </div>

        <div class="order-detail-layout">
            <div class="panel">
                <h2>Produk</h2>
                <div class="line-items">
                    @foreach($item as $line)
                        @php
                            $lineProduct = $product->firstWhere('id', $line->product_id);
                            $lineVariant = $variant->firstWhere('variant_id', $line->variant_id);
                        @endphp
                        <div class="line-item">
                            <img src="{{ asset('/storage/image/' . ($lineProduct->image ?? 'placeholder.jpg')) }}" alt="{{ $lineProduct->name ?? 'Produk' }}">
                            <div>
                                <strong>{{ $lineProduct->name ?? 'Produk tidak tersedia' }}</strong>
                                <span>Ukuran {{ $lineVariant->name ?? '—' }} · {{ $line->quantity }} × Rp {{ number_format($lineVariant->price ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <b>Rp {{ number_format($line->subtotal, 0, ',', '.') }}</b>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:22px" class="summary__row"><span>Subtotal produk</span><strong>Rp {{ number_format($itemsSubtotal, 0, ',', '.') }}</strong></div>
                <div class="summary__row"><span>Pengiriman</span><strong>Rp {{ number_format($thisOrder->shipping_price ?? 0, 0, ',', '.') }}</strong></div>
                <div class="summary__total"><span>Total</span><strong>Rp {{ number_format($thisOrder->total_price ?? $itemsSubtotal, 0, ',', '.') }}</strong></div>

                <div style="margin-top:30px">
                    <h2 style="font-size:24px">Perjalanan paket</h2>
                    <ul class="timeline">
                        <li class="{{ $step >= 1 ? 'is-done' : '' }}"><strong>Pesanan dibuat</strong>Pesanan diterima dan menunggu konfirmasi penjual.</li>
                        <li class="{{ $step >= 2 ? 'is-done' : '' }}"><strong>Sedang dikemas</strong>Produk disiapkan oleh Stemanika Olshop.</li>
                        <li class="{{ $step >= 3 ? 'is-done' : '' }}"><strong>Dalam perjalanan</strong>{{ $thisOrder?->track && $thisOrder->track !== 'None' ? $thisOrder->track : 'Paket menuju alamat pengiriman.' }}</li>
                        <li class="{{ $step >= 4 ? 'is-done' : '' }}"><strong>Paket sampai</strong>Paket diterima di alamat tujuan.</li>
                    </ul>
                </div>
            </div>

            <aside style="display:grid;gap:18px">
                <div class="panel">
                    <h2 style="font-size:24px">Pengiriman</h2>
                    <p><strong>{{ $user->fullname ?? 'Pelanggan' }}</strong></p>
                    <p class="muted" style="font-size:12px">{{ $user->phone ?? '' }}<br>{{ $user->address ?? '' }}</p>
                    <div style="margin-top:16px" class="summary__row"><span>Kurir</span><strong>{{ $thisOrder->shipper ?? '—' }}</strong></div>
                    <div class="summary__row"><span>Lacak</span><strong style="text-align:right">{{ $thisOrder?->track && $thisOrder->track !== 'None' ? $thisOrder->track : 'Belum ada informasi' }}</strong></div>
                    @if($thisOrder?->comments)
                        <div class="summary__row"><span>Catatan</span><strong style="text-align:right">{{ $thisOrder->comments }}</strong></div>
                    @endif
                </div>

                <div class="panel">
                    <h2 style="font-size:24px">Pembayaran</h2>
                    <div class="summary__row"><span>Metode</span><strong>{{ $thisOrder->provider ?? '—' }}</strong></div>
                    <div class="summary__row"><span>Status</span><strong>{{ $thisOrder->payment_status ?? '—' }}</strong></div>
                    @if(($thisOrder->payment_status ?? '') === 'Belum dibayar' && ($thisOrder->order_status ?? '') === 'Paket telah sampai')
                        <a href="{{ route('order.payment', $orderId) }}" class="btn btn--gold btn--block" style="margin-top:14px">Bayar sekarang</a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection
