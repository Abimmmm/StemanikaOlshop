@extends('layouts.shop')

@section('title', 'Koleksi — Stemanika Olshop')

@section('content')
    <div class="wrap">
        <div class="page-head">
            <div>
                <div class="eyebrow">Katalog</div>
                <h1>Koleksi</h1>
                <p>{{ $search->count() }} produk ditampilkan pada halaman ini.</p>
            </div>
            <form method="GET" action="{{ route('search') }}" class="search-form" role="search">
                <label class="sr-only" for="gallery-search">Cari produk</label>
                <input id="gallery-search" type="search" name="query" placeholder="Cari nama produk atau kategori">
                <button type="submit" aria-label="Cari"><x-icon name="search" :size="18" /></button>
            </form>
        </div>

        <div class="catalog-bar">
            <div class="chips" aria-label="Filter kategori">
                <a href="{{ route('gallery', 1) }}" class="chip is-active">Semua</a>
                @foreach($category as $categoryItem)
                    <a href="{{ route('search', ['query' => $categoryItem->category]) }}" class="chip">{{ $categoryItem->category }}</a>
                @endforeach
            </div>
            <span class="result-count">Halaman {{ $pages }} dari 5</span>
        </div>

        @if($search->isEmpty())
            <div class="empty">
                <x-icon name="shopping-bag" :size="42" />
                <h2>Belum ada produk</h2>
                <p>Koleksi pada halaman ini belum tersedia. Coba halaman lain atau mulai dari kategori.</p>
                <a href="{{ route('gallery', 1) }}" class="btn">Kembali ke halaman 1</a>
            </div>
        @else
            <div class="product-grid">
                @foreach($search as $product)
                    <x-product-card :product="$product" :variants="$variants" :ratings="$ratings" />
                @endforeach
            </div>
        @endif

        <nav class="pagination" aria-label="Navigasi halaman koleksi">
            @if($pages > 1)
                <a href="{{ route('gallery', $pages - 1) }}" aria-label="Halaman sebelumnya"><x-icon name="arrow-left" :size="16" /></a>
            @else
                <span class="is-disabled" aria-hidden="true"><x-icon name="arrow-left" :size="16" /></span>
            @endif

            @for($i = 1; $i <= 5; $i++)
                @if($i === (int) $pages)
                    <span class="is-active" aria-current="page">{{ $i }}</span>
                @else
                    <a href="{{ route('gallery', $i) }}">{{ $i }}</a>
                @endif
            @endfor

            @if($pages < 5)
                <a href="{{ route('gallery', $pages + 1) }}" aria-label="Halaman berikutnya"><x-icon name="arrow-right" :size="16" /></a>
            @else
                <span class="is-disabled" aria-hidden="true"><x-icon name="arrow-right" :size="16" /></span>
            @endif
        </nav>
    </div>
@endsection
