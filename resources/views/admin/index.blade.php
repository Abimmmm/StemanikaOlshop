@extends('layouts.admin')

@section('title', 'Dashboard — Stemanika Admin')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan katalog dan aktivitas toko.')

@section('content')
    @php
        $stats = [
            ['label' => 'Pelanggan', 'value' => $user->count(), 'icon' => 'users'],
            ['label' => 'Kategori', 'value' => $kategori->count(), 'icon' => 'tag'],
            ['label' => 'Produk', 'value' => $product->count(), 'icon' => 'shopping-bag'],
            ['label' => 'Varian', 'value' => $variant->count(), 'icon' => 'grid'],
            ['label' => 'Rating', 'value' => $rating->count(), 'icon' => 'star'],
            ['label' => 'Pesanan', 'value' => $order->count(), 'icon' => 'list'],
        ];
    @endphp

    <div class="stat-grid">
        @foreach($stats as $stat)
            <div class="stat">
                <div class="stat__icon"><x-icon :name="$stat['icon']" /></div>
                <div>
                    <strong>{{ number_format($stat['value'], 0, ',', '.') }}</strong>
                    <span style="display:block">{{ $stat['label'] }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="admin-grid">
        <section class="table-wrap dashboard-recent">
            <div style="padding:18px 20px;border-bottom:1px solid var(--border)">
                <h2 style="font-size:26px">Pesanan terbaru</h2>
            </div>
            @if($order->isEmpty())
                <p class="admin-empty">Belum ada pesanan.</p>
            @else
                <table class="data">
                    <thead>
                        <tr><th>Pesanan</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->take(6) as $row)
                            <tr>
                                <td><span class="table-title">#{{ $row->order_id }}</span><span class="table-sub">{{ $row->order_date }}</span></td>
                                <td>{{ $user->firstWhere('id', $row->user_id)?->fullname ?? 'Pelanggan' }}</td>
                                <td>Rp {{ number_format($row->total_price, 0, ',', '.') }}</td>
                                <td><span class="status {{ $row->order_status === 'Paket telah sampai' ? 'status--done' : ($row->order_status === 'Menunggu respon penjual' ? 'status--wait' : 'status--ship') }}">{{ $row->order_status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section class="table-wrap">
            <div style="padding:18px 20px;border-bottom:1px solid var(--border)">
                <h2 style="font-size:26px">Stok menipis</h2>
            </div>
            @php($lowStock = $variant->where('stok', '<', 5)->sortBy('stok')->take(6))
            @if($lowStock->isEmpty())
                <p class="admin-empty">Semua varian memiliki stok yang cukup.</p>
            @else
                <table class="data">
                    <thead><tr><th>Produk</th><th>Varian</th><th>Stok</th></tr></thead>
                    <tbody>
                        @foreach($lowStock as $item)
                            <tr>
                                <td class="table-title">{{ $product->firstWhere('id', $item->product_id)?->name ?? 'Produk' }}</td>
                                <td>{{ $item->name }} <span class="table-sub">{{ $item->sku }}</span></td>
                                <td><span class="status {{ $item->stok === 0 ? 'status--unpaid' : 'status--wait' }}">{{ $item->stok }} tersisa</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </div>
@endsection
