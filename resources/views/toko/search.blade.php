@extends('layouts.shop')

@section('title', 'Pencarian — Stemanika Olshop')

@section('content')
    <div class="wrap">
        <div class="page-head">
            <div>
                <div class="eyebrow">Pencarian</div>
                <h1>{{ $query ? '“' . $query . '”' : 'Cari koleksi' }}</h1>
                <p>{{ $search->count() }} produk ditemukan{{ $query ? ' untuk pencarian ini' : '' }}.</p>
            </div>
            <form method="GET" action="{{ route('search') }}" class="search-form" role="search">
                <label class="sr-only" for="search-query">Cari produk</label>
                <input id="search-query" type="search" name="query" value="{{ $query }}" placeholder="Cari nama produk atau kategori">
                <button type="submit" aria-label="Cari"><x-icon name="search" :size="18" /></button>
            </form>
        </div>

        <div class="catalog-bar">
            <div class="chips" aria-label="Filter kategori">
                <a href="{{ route('gallery', 1) }}" class="chip">Semua</a>
                @foreach($category as $categoryItem)
                    <a href="{{ route('search', ['query' => $categoryItem->category]) }}"
                       @class(['chip', 'is-active' => $query === $categoryItem->category])>{{ $categoryItem->category }}</a>
                @endforeach
            </div>
            @if($search->isNotEmpty())
                <span class="result-count">Halaman {{ $pages }} dari 5</span>
            @endif
        </div>

        @if($search->isEmpty())
            <div class="empty">
                <x-icon name="search" :size="42" />
                <h2>Produk tidak ditemukan</h2>
                <p>Coba kata kunci lain, atau jelajahi kategori di bawah ini.</p>
                <div class="chips" style="justify-content:center">
                    @foreach($category as $categoryItem)
                        <a href="{{ route('search', ['query' => $categoryItem->category]) }}" class="chip">{{ $categoryItem->category }}</a>
                    @endforeach
                </div>
            </div>
        @else
            <div class="product-grid">
                @foreach($search as $product)
                    <x-product-card :product="$product" :variants="$variants" :ratings="$ratings" />
                @endforeach
            </div>

            <nav class="pagination" aria-label="Navigasi halaman pencarian">
                @if($pages > 1)
                    <a href="{{ route('searchPaginate', $pages - 1) }}" aria-label="Halaman sebelumnya"><x-icon name="arrow-left" :size="16" /></a>
                @else
                    <span class="is-disabled" aria-hidden="true"><x-icon name="arrow-left" :size="16" /></span>
                @endif

                @for($i = 1; $i <= 5; $i++)
                    @if($i === (int) $pages)
                        <span class="is-active" aria-current="page">{{ $i }}</span>
                    @else
                        <a href="{{ route('searchPaginate', $i) }}">{{ $i }}</a>
                    @endif
                @endfor

                @if($pages < 5)
                    <a href="{{ route('searchPaginate', $pages + 1) }}" aria-label="Halaman berikutnya"><x-icon name="arrow-right" :size="16" /></a>
                @else
                    <span class="is-disabled" aria-hidden="true"><x-icon name="arrow-right" :size="16" /></span>
                @endif
            </nav>
        @endif
    </div>
@endsection
