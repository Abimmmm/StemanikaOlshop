@props(['product', 'variants', 'ratings'])

@php
    $prices = $variants->where('product_id', $product->id)->pluck('price');
    $ratingAvg = $ratings->where('product_id', $product->id)->avg('stars');
    $ratingCount = $ratings->where('product_id', $product->id)->count();
@endphp

<article class="product-card">
    <a href="{{ route('show', $product->id) }}" class="product-card__media" aria-label="Lihat {{ $product->name }}">
        <img src="{{ asset('/storage/image/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
    </a>
    <div class="product-card__meta">{{ $product->category?->category ?? 'Koleksi' }}</div>
    <h3><a href="{{ route('show', $product->id) }}">{{ $product->name }}</a></h3>
    <div class="product-card__price">
        @if($prices->isNotEmpty())
            @if($prices->min() === $prices->max())
                Rp {{ number_format($prices->min(), 0, ',', '.') }}
            @else
                Rp {{ number_format($prices->min(), 0, ',', '.') }} – {{ number_format($prices->max(), 0, ',', '.') }}
            @endif
        @else
            Harga belum tersedia
        @endif
    </div>
    <div class="product-card__rating">
        <x-stars :rating="$ratingAvg" />
        <span>{{ $ratingCount ? number_format($ratingAvg, 1) . ' (' . $ratingCount . ')' : 'Belum ada ulasan' }}</span>
    </div>
</article>
