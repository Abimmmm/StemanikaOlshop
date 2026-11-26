@extends('layouts.shop')

@section('title', 'Stemanika Olshop — Pakaian untuk dipakai')

@section('content')
    @php
        $heroProduct = $newproduct->first() ?? $product->first();
        $newArrivals = $newproduct2->concat($newproduct3)->take(8);
    @endphp

    <section class="wrap hero">
        <div>
            <div class="eyebrow">Koleksi 01 / 2026</div>
            <h1>Pakaian<br><em>untuk</em><br>dipakai.</h1>
            <p class="lede">Kemeja, gaun, kerudung, dan aksesoris pilihan. Foto apa adanya, ukuran jelas, harga transparan.</p>
            <div class="hero__actions">
                <a href="{{ route('gallery', 1) }}" class="btn btn--gold">Lihat koleksi <x-icon name="arrow-right" :size="16" /></a>
                @if($heroProduct)
                    <a href="{{ route('show', $heroProduct->id) }}" class="text-link">Produk terbaru</a>
                @endif
            </div>
        </div>

        @if($heroProduct)
            <div class="hero__media">
                <a href="{{ route('show', $heroProduct->id) }}">
                    <img src="{{ asset('/storage/image/' . $heroProduct->image) }}" alt="{{ $heroProduct->name }}">
                </a>
                <div class="hero__caption">
                    <span>{{ $heroProduct->category?->category ?? 'Koleksi' }}</span>
                    <strong>{{ $heroProduct->name }}</strong>
                </div>
            </div>
        @endif
    </section>

    <section class="wrap section--tight">
        <div class="section-head">
            <div>
                <div class="eyebrow">Indeks</div>
                <h2>Kategori</h2>
            </div>
            <a href="{{ route('gallery', 1) }}" class="text-link">Semua produk</a>
        </div>
        <div class="category-rail">
            @foreach($category->take(6) as $categoryItem)
                <a class="category-tile" href="{{ route('search', ['query' => $categoryItem->category]) }}">
                    <div class="category-tile__media">
                        <img src="{{ asset('/storage/image/' . $categoryItem->image) }}" alt="{{ $categoryItem->category }}" loading="lazy">
                    </div>
                    <span>{{ $categoryItem->category }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="wrap section">
        <div class="section-head">
            <div>
                <div class="eyebrow">Paling dicari</div>
                <h2>Favorit</h2>
            </div>
            <p>Pilihan yang paling sering dilihat dan disimpan pelanggan.</p>
        </div>
        <div class="product-grid product-grid--three">
            @foreach($newproduct as $favorite)
                <x-product-card :product="$favorite" :variants="$variant" :ratings="$ratings" />
            @endforeach
        </div>
    </section>

    <section class="wrap section--tight">
        <div class="section-head">
            <div>
                <div class="eyebrow">Baru masuk</div>
                <h2>Baru</h2>
            </div>
            <a href="{{ route('gallery', 1) }}" class="text-link">Semua produk</a>
        </div>
        <div class="product-grid">
            @foreach($newArrivals as $arrival)
                <x-product-card :product="$arrival" :variants="$variant" :ratings="$ratings" />
            @endforeach
        </div>
    </section>

    <section class="wrap section">
        <div class="story">
            <div>
                <div class="eyebrow">Tentang toko</div>
                <h2>Bahan nyaman. Potongan aman.</h2>
                <p class="lede">Kami memilih potongan yang mudah dipadukan, bahan yang nyaman dipakai sepanjang hari, dan warna yang tidak cepat membosankan.</p>
            </div>
            <div>
                <div class="story-list">
                    <div>
                        <x-icon name="check-circle" />
                        <div><strong>Pilihan yang terkurasi</strong><span>Setiap produk dipilih untuk melengkapi koleksi, bukan memenuhi rak.</span></div>
                    </div>
                    <div>
                        <x-icon name="truck" />
                        <div><strong>Pengiriman yang jelas</strong><span>Status pesanan dapat dipantau dari halaman pesanan Anda.</span></div>
                    </div>
                    <div>
                        <x-icon name="shield" />
                        <div><strong>Akun yang aman</strong><span>Data profil dan riwayat pesanan tersimpan di akun Anda.</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
