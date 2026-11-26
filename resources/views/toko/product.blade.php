@extends('layouts.shop')

@section('title', $show->name . ' — Stemanika Olshop')

@section('content')
    @php
        $categoryLabel = $categoryName->first()?->category ?? 'Koleksi';
        $ratingAvg = $ratings->avg('stars');
        $ratingCount = $ratings->count();
        $prices = $variants->pluck('price');
        $galleryImages = $variants->pluck('image')->filter()->prepend($show->image)->unique()->values();
        $firstAvailable = $variants->firstWhere('stok', '>', 0) ?? $variants->first();
        $related = $product->where('id', '!=', $show->id)->take(4);
    @endphp

    <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('gallery', 1) }}">Koleksi</a>
            <span>/</span>
            <a href="{{ route('search', ['query' => $categoryLabel]) }}">{{ $categoryLabel }}</a>
            <span>/</span>
            <span>{{ $show->name }}</span>
        </nav>

        <div class="product-detail">
            <div class="gallery">
                <div class="gallery__main">
                    <img id="productImage" src="{{ asset('/storage/image/' . ($firstAvailable?->image ?: $show->image)) }}" alt="{{ $show->name }}">
                </div>
                @if($galleryImages->count() > 1)
                    <div class="gallery__thumbs" aria-label="Gambar produk">
                        @foreach($galleryImages as $image)
                            <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" data-image="{{ asset('/storage/image/' . $image) }}" aria-label="Lihat gambar {{ $loop->iteration }}">
                                <img src="{{ asset('/storage/image/' . $image) }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="product-info">
                <div class="eyebrow">{{ $categoryLabel }}</div>
                <h1>{{ $show->name }}</h1>
                <div class="product-info__rating">
                    <x-stars :rating="$ratingAvg" :size="14" />
                    <span>{{ $ratingCount ? number_format($ratingAvg, 1) . ' dari 5 · ' . $ratingCount . ' ulasan' : 'Belum ada ulasan' }}</span>
                </div>

                <div class="product-info__price" id="productPrice">
                    @if($firstAvailable)
                        Rp {{ number_format($firstAvailable->price, 0, ',', '.') }}
                    @else
                        Harga belum tersedia
                    @endif
                </div>
                <p class="product-info__desc">{{ $show->desc }}</p>

                @if($variants->isEmpty())
                    <div class="alert" style="margin-top:24px">Produk ini belum memiliki varian. Silakan hubungi admin untuk ketersediaan.</div>
                @else
                    @guest
                        <form action="{{ route('login') }}" method="get">
                    @else
                        <form action="{{ route('cart.add') }}" method="post">
                    @endguest
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $show->id }}">
                        <input type="hidden" name="user_id" value="{{ session('id') }}">
                        <input type="hidden" name="url" value="{{ URL::current() }}">

                        <div class="option-group">
                            <div class="option-group__label">
                                <span>Ukuran</span>
                                <span id="stockNote">{{ $firstAvailable ? 'Stok ' . $firstAvailable->stok : 'Stok habis' }}</span>
                            </div>
                            <div class="variant-options">
                                @foreach($variants as $variant)
                                    <input type="radio" id="variant-{{ $variant->variant_id }}" name="variant_id"
                                           value="{{ $variant->variant_id }}" required
                                           data-price="{{ $variant->price }}" data-stock="{{ $variant->stok }}"
                                           data-image="{{ asset('/storage/image/' . ($variant->image ?: $show->image)) }}"
                                           @checked($firstAvailable && $variant->variant_id === $firstAvailable->variant_id)
                                           @disabled($variant->stok < 1)>
                                    <label for="variant-{{ $variant->variant_id }}">{{ $variant->name }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="option-group">
                            <div class="option-group__label"><span>Jumlah</span></div>
                            <div class="qty">
                                <button type="button" onclick="stepQty(-1)" aria-label="Kurangi jumlah"><x-icon name="minus" :size="16" /></button>
                                <input id="quantity" name="quantity" type="number" min="1" max="{{ $firstAvailable->stok ?? 1 }}" value="1" aria-label="Jumlah">
                                <button type="button" onclick="stepQty(1)" aria-label="Tambah jumlah"><x-icon name="plus" :size="16" /></button>
                            </div>
                        </div>

                        <div class="buy-row">
                            @guest
                                <button class="btn btn--gold" type="submit">Masuk untuk membeli</button>
                            @else
                                <button class="btn btn--gold" type="submit" @disabled(!$firstAvailable || $firstAvailable->stok < 1)>
                                    <x-icon name="shopping-bag" :size="17" />
                                    {{ $firstAvailable && $firstAvailable->stok > 0 ? 'Tambah ke keranjang' : 'Stok habis' }}
                                </button>
                            @endguest
                        </div>
                    </form>
                @endif

                <div class="product-note">
                    <span><x-icon name="truck" /> Ongkir dihitung saat checkout</span>
                    <span><x-icon name="credit-card" /> DANA, OVO, atau COD</span>
                    <span><x-icon name="shield" /> Akun aman</span>
                </div>
            </div>
        </div>

        <section class="detail-block">
            <div>
                <div class="eyebrow">Detail</div>
                <h2>Tentang produk</h2>
                <p>{{ $show->desc }}</p>
                <div class="specs">
                    <div><span>Kategori</span><strong>{{ $categoryLabel }}</strong></div>
                    <div><span>Varian</span><strong>{{ $variants->pluck('name')->join(', ') ?: '—' }}</strong></div>
                    <div><span>SKU</span><strong>{{ $variants->pluck('sku')->join(', ') ?: '—' }}</strong></div>
                    <div><span>Total stok</span><strong>{{ $variants->sum('stok') }}</strong></div>
                </div>
            </div>
            <div>
                <div class="eyebrow">Ulasan</div>
                <h2>Kata pelanggan</h2>

                @if($ratings->isEmpty())
                    <p class="muted">Belum ada ulasan untuk produk ini. Jadilah yang pertama setelah membeli.</p>
                @else
                    <div class="review-list">
                        @foreach($ratings->take(3) as $rating)
                            @php($reviewerName = $reviewer->firstWhere('id', $rating->user_id)?->fullname ?? 'Pelanggan')
                            <article class="review">
                                <div class="review__head">
                                    <div>
                                        <strong>{{ $reviewerName }}</strong>
                                        <div class="muted" style="font-size:10.5px">{{ $rating->created_at?->format('d M Y') }}</div>
                                    </div>
                                    <x-stars :rating="$rating->stars" />
                                </div>
                                <p>{{ $rating->review ?: 'Pelanggan memberi nilai tanpa catatan.' }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif

                @auth
                    <form class="review-form" action="{{ route('rating.add') }}" method="post">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                        <input type="hidden" name="product_id" value="{{ $show->id }}">
                        <input type="hidden" name="url" value="{{ URL::current() }}">
                        <div class="field">
                            <span class="label">Nilai produk</span>
                            <div class="star-input">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="star-{{ $i }}" name="stars" value="{{ $i }}" required>
                                    <label for="star-{{ $i }}" aria-label="{{ $i }} bintang"><x-icon name="star" :size="22" /></label>
                                @endfor
                            </div>
                        </div>
                        <div class="field">
                            <label class="label" for="review">Ulasan</label>
                            <textarea class="textarea" id="review" name="review" placeholder="Ceritakan pengalaman Anda memakai produk ini"></textarea>
                        </div>
                        <button class="btn btn--gold btn--sm" type="submit">Kirim ulasan</button>
                    </form>
                @else
                    <div class="review-form">
                        <p class="muted" style="margin-bottom:12px">Masuk terlebih dahulu untuk menulis ulasan.</p>
                        <a href="{{ route('login') }}" class="btn btn--sm">Masuk</a>
                    </div>
                @endauth
            </div>
        </section>

        @if($related->isNotEmpty())
            <section class="section">
                <div class="section-head">
                    <div>
                        <div class="eyebrow">Lengkapi koleksi</div>
                        <h2>Produk serupa</h2>
                    </div>
                    <a href="{{ route('search', ['query' => $categoryLabel]) }}" class="text-link">Lihat kategori</a>
                </div>
                <div class="product-grid">
                    @foreach($related as $relatedProduct)
                        <x-product-card :product="$relatedProduct" :variants="$recommendVariant" :ratings="$recommendRatings" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    const priceElement = document.getElementById('productPrice');
    const stockNote = document.getElementById('stockNote');
    const quantity = document.getElementById('quantity');
    const mainImage = document.getElementById('productImage');

    function formatRupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function updateVariant(input) {
        if (!input) return;
        priceElement.textContent = formatRupiah(input.dataset.price);
        const stock = Number(input.dataset.stock);
        stockNote.textContent = stock > 0 ? 'Stok ' + stock : 'Stok habis';
        quantity.max = Math.max(stock, 1);
        if (Number(quantity.value) > stock) quantity.value = Math.max(stock, 1);
        if (input.dataset.image) mainImage.src = input.dataset.image;
    }

    document.querySelectorAll('input[name="variant_id"]').forEach(input => {
        input.addEventListener('change', () => updateVariant(input));
    });

    function stepQty(direction) {
        const selected = document.querySelector('input[name="variant_id"]:checked');
        const max = selected ? Number(selected.dataset.stock) : 1;
        const next = Number(quantity.value) + direction;
        if (next >= 1 && next <= max) quantity.value = next;
    }

    document.querySelectorAll('.gallery__thumbs button').forEach(button => {
        button.addEventListener('click', () => {
            mainImage.src = button.dataset.image;
            document.querySelectorAll('.gallery__thumbs button').forEach(b => b.classList.remove('is-active'));
            button.classList.add('is-active');
        });
    });
</script>
@endpush
