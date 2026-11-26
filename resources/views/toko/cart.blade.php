@extends('layouts.shop')

@section('title', 'Keranjang — Stemanika Olshop')

@section('content')
    @php
        $shipping = 15000;
        $subtotal = 0;
        foreach ($cart as $row) {
            $variantRow = $variants->firstWhere('variant_id', $row->variant_id);
            $subtotal += ($variantRow->price ?? 0) * $row->quantity;
        }
    @endphp

    <div class="wrap">
        <div class="page-head">
            <div>
                <div class="eyebrow">Keranjang</div>
                <h1>Pilihan Anda</h1>
                <p>{{ $cart->count() }} produk siap diperiksa sebelum checkout.</p>
            </div>
            <a href="{{ route('gallery', 1) }}" class="text-link"><x-icon name="arrow-left" :size="14" /> Lanjut belanja</a>
        </div>

        @if($cart->isEmpty())
            <div class="empty" style="margin:40px 0 72px">
                <x-icon name="shopping-bag" :size="42" />
                <h2>Keranjang masih kosong</h2>
                <p>Mulai dari koleksi terbaru, lalu tambahkan produk yang Anda suka.</p>
                <a href="{{ route('gallery', 1) }}" class="btn">Jelajahi koleksi</a>
            </div>
        @else
            <div class="cart-layout">
                <div>
                    <div class="cart-items">
                        @foreach($cart as $row)
                            @php
                                $itemProduct = $product->firstWhere('id', $row->product_id);
                                $itemVariant = $variants->firstWhere('variant_id', $row->variant_id);
                                $itemPrice = $itemVariant->price ?? 0;
                                $itemSubtotal = $itemPrice * $row->quantity;
                            @endphp
                            <article class="cart-item" data-variant="{{ $row->variant_id }}" data-price="{{ $itemPrice }}">
                                <a href="{{ route('show', $row->product_id) }}" class="cart-item__media">
                                    <img src="{{ asset('/storage/image/' . ($itemProduct->image ?? 'placeholder.jpg')) }}"
                                         alt="{{ $itemProduct->name ?? 'Produk' }}" loading="lazy">
                                </a>
                                <div>
                                    <h3><a href="{{ route('show', $row->product_id) }}">{{ $itemProduct->name ?? 'Produk tidak tersedia' }}</a></h3>
                                    <div class="cart-item__meta">
                                        Ukuran {{ $itemVariant->name ?? '—' }} · SKU {{ $row->sku }}
                                    </div>
                                    <div class="cart-item__meta" style="margin-top:8px">Rp {{ number_format($itemPrice, 0, ',', '.') }} per item</div>
                                    <div class="qty" style="margin-top:14px">
                                        <button type="button" onclick="changeQty(this, -1)" aria-label="Kurangi jumlah"><x-icon name="minus" :size="14" /></button>
                                        <input class="qty-input" type="number" min="1" max="{{ $itemVariant->stok ?? 99 }}" value="{{ $row->quantity }}" aria-label="Jumlah {{ $itemProduct->name ?? 'produk' }}">
                                        <button type="button" onclick="changeQty(this, 1)" aria-label="Tambah jumlah"><x-icon name="plus" :size="14" /></button>
                                    </div>
                                </div>
                                <div class="cart-item__end">
                                    <span class="cart-item__price item-subtotal">Rp {{ number_format($itemSubtotal, 0, ',', '.') }}</span>
                                    <form action="{{ route('cart.delete') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="cart_id" value="{{ $row->id }}">
                                        <input type="hidden" name="url" value="{{ URL::current() }}">
                                        <button class="cart-remove" type="submit" aria-label="Hapus {{ $itemProduct->name ?? 'produk' }} dari keranjang">
                                            <x-icon name="trash" :size="18" />
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <aside class="summary">
                    <h2>Ringkasan</h2>
                    <div class="summary__row"><span>Subtotal produk</span><strong id="summarySubtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                    <div class="summary__row"><span>Pengiriman</span><strong>Rp {{ number_format($shipping, 0, ',', '.') }}</strong></div>
                    <div class="summary__total"><span>Total</span><strong id="summaryTotal">Rp {{ number_format($subtotal + $shipping, 0, ',', '.') }}</strong></div>
                    <button class="btn btn--block" type="button" onclick="document.getElementById('checkoutDialog').showModal()">
                        Checkout <x-icon name="arrow-right" :size="16" />
                    </button>
                    <p class="form-note" style="margin-top:12px">Pembayaran dan alamat dikonfirmasi pada langkah berikutnya.</p>
                </aside>
            </div>

            <dialog id="checkoutDialog" class="modal">
                <form id="checkoutForm" action="{{ route('order.add') }}" method="post">
                    @csrf
                    <div class="modal__head">
                        <h2>Checkout</h2>
                        <button class="icon-btn" type="button" onclick="document.getElementById('checkoutDialog').close()" aria-label="Tutup">
                            <x-icon name="x" :size="18" />
                        </button>
                    </div>
                    <div class="modal__body">
                        <div class="field">
                            <span class="label">Alamat pengiriman</span>
                            <div class="review" style="padding:14px">
                                <strong>{{ $user->fullname }}</strong>
                                <p class="muted" style="font-size:12px">{{ $user->phone }} · {{ $user->address }}</p>
                                <a href="{{ route('akun', $user->id) }}" class="text-link" style="margin-top:8px;font-size:9px">Ubah alamat</a>
                            </div>
                        </div>

                        <div class="field">
                            <span class="label">Metode pembayaran</span>
                            <div class="pay-options">
                                <label class="pay-option">
                                    <input type="radio" name="provider" value="DANA" required>
                                    <span>DANA <small>Pembayaran langsung</small></span>
                                </label>
                                <label class="pay-option">
                                    <input type="radio" name="provider" value="OVO" required>
                                    <span>OVO <small>Pembayaran langsung</small></span>
                                </label>
                                <label class="pay-option">
                                    <input type="radio" name="provider" value="COD" required>
                                    <span>COD <small>Bayar saat paket diterima</small></span>
                                </label>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="comment">Catatan untuk penjual</label>
                            <textarea class="textarea" id="comment" name="comment" placeholder="Opsional, misalnya patokan alamat"></textarea>
                        </div>

                        <div class="checkout-items">
                            <div><span>Subtotal produk</span><strong id="modalSubtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
                            <div><span>Pengiriman</span><strong>Rp {{ number_format($shipping, 0, ',', '.') }}</strong></div>
                            <div><span>Total pembayaran</span><strong id="modalTotal">Rp {{ number_format($subtotal + $shipping, 0, ',', '.') }}</strong></div>
                        </div>

                        <input type="hidden" name="user_id" value="{{ session('id') }}">
                        <input type="hidden" name="shipping_price" value="{{ $shipping }}">
                        <input type="hidden" name="variant_ids" id="variantIds">
                        <input type="hidden" name="quantities" id="quantities">
                        <input type="hidden" name="subtotals" id="subtotals">
                        <input type="hidden" name="total" id="orderTotal">
                    </div>
                    <div class="modal__foot">
                        <button class="btn btn--gold btn--block" type="submit">Buat pesanan</button>
                    </div>
                </form>
            </dialog>

            @if($productRandom->isNotEmpty())
                <section class="section--tight">
                    <div class="section-head">
                        <div>
                            <div class="eyebrow">Sebelum pergi</div>
                            <h2>Kesempatan terakhir</h2>
                        </div>
                        <a href="{{ route('gallery', 1) }}" class="text-link">Lihat semua</a>
                    </div>
                    <div class="product-grid">
                        @foreach($productRandom as $randomProduct)
                            <x-product-card :product="$randomProduct" :variants="$variantRandom" :ratings="$ratingsRandom" />
                        @endforeach
                    </div>
                </section>
            @endif
        @endif
    </div>
@endsection

@push('scripts')
<script>
    const shipping = {{ $shipping }};
    const rupiah = value => 'Rp ' + Number(value).toLocaleString('id-ID');

    function recalculateCart() {
        let subtotal = 0;
        document.querySelectorAll('.cart-item').forEach(item => {
            const price = Number(item.dataset.price);
            const qty = Number(item.querySelector('.qty-input').value) || 1;
            const line = price * qty;
            subtotal += line;
            item.querySelector('.item-subtotal').textContent = rupiah(line);
        });
        document.getElementById('summarySubtotal').textContent = rupiah(subtotal);
        document.getElementById('summaryTotal').textContent = rupiah(subtotal + shipping);
        document.getElementById('modalSubtotal').textContent = rupiah(subtotal);
        document.getElementById('modalTotal').textContent = rupiah(subtotal + shipping);
        return subtotal;
    }

    function changeQty(button, direction) {
        const input = button.parentElement.querySelector('.qty-input');
        const next = Number(input.value) + direction;
        if (next >= Number(input.min) && next <= Number(input.max)) {
            input.value = next;
            recalculateCart();
        }
    }

    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', recalculateCart);
    });

    document.getElementById('checkoutForm').addEventListener('submit', function () {
        const subtotal = recalculateCart();
        let variants = '', quantities = '', subtotals = '';
        document.querySelectorAll('.cart-item').forEach(item => {
            const qty = Number(item.querySelector('.qty-input').value) || 1;
            const line = Number(item.dataset.price) * qty;
            variants += item.dataset.variant + '.';
            quantities += qty + '.';
            subtotals += line + '.';
        });
        document.getElementById('variantIds').value = variants;
        document.getElementById('quantities').value = quantities;
        document.getElementById('subtotals').value = subtotals;
        document.getElementById('orderTotal').value = subtotal + shipping;
    });
</script>
@endpush
