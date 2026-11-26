@extends('layouts.admin')

@section('title', 'Varian produk — Stemanika Admin')
@section('heading', 'Varian produk')
@section('subheading', 'Ukuran, SKU, harga, dan stok untuk produk terpilih.')

@section('content')
    @php($currentProduct = $product->first())

    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:18px">
        <div>
            <strong style="font-family:var(--display);font-size:24px">{{ $currentProduct->name ?? 'Produk' }}</strong>
            <div class="muted" style="font-size:11.5px">{{ $variant->count() }} varian terdaftar</div>
        </div>
        <a href="{{ route('viewAllProduct') }}" class="btn btn--ghost btn--sm"><x-icon name="arrow-left" :size="14" /> Kembali ke produk</a>
    </div>

    <details class="panel admin-edit" open>
        <summary>Tambah varian</summary>
        <form class="admin-form" action="{{ route('adminVariant.add') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="product_id" value="{{ $currentProduct->id ?? '' }}">
            <div class="field">
                <label class="label" for="variant-name">Nama / ukuran</label>
                <input class="input" id="variant-name" type="text" name="name" placeholder="S, M, L, XL" required>
            </div>
            <div class="field">
                <label class="label" for="variant-sku">SKU</label>
                <input class="input" id="variant-sku" type="text" name="sku" required>
            </div>
            <div class="field">
                <label class="label" for="variant-price">Harga</label>
                <input class="input" id="variant-price" type="number" name="price" min="0" required>
            </div>
            <div class="field">
                <label class="label" for="variant-stock">Stok</label>
                <input class="input" id="variant-stock" type="number" name="stok" min="0" required>
            </div>
            <div class="field field--full">
                <label class="label" for="variant-image">Gambar</label>
                <input class="input input-file" id="variant-image" type="file" name="image" accept="image/jpeg,image/png" required>
            </div>
            <button class="btn btn--gold btn--sm" type="submit">Tambah varian</button>
        </form>
    </details>

    <div class="table-wrap" style="margin-top:22px">
        <table class="data">
            <thead><tr><th>Varian</th><th>SKU</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($variant as $item)
                    <tr>
                        <td>
                            <div style="display:flex;gap:12px;align-items:center">
                                <img class="table-media" src="{{ asset('/storage/image/' . $item->image) }}" alt="{{ $item->name }}">
                                <span class="table-title">{{ $item->name }}</span>
                            </div>
                        </td>
                        <td>{{ $item->sku }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn--ghost btn--sm" type="button" onclick="toggleEdit({{ $item->variant_id }})">Edit</button>
                                <a class="btn btn--danger btn--sm" href="{{ route('adminVariant.delete', $item->variant_id) }}" onclick="return confirm('Hapus varian ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <tr id="edit-{{ $item->variant_id }}" style="display:none">
                        <td colspan="5" style="background:#fcfaf6">
                            <form class="admin-form" action="{{ route('adminVariant.update') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="variant_id" value="{{ $item->variant_id }}">
                                <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                <div class="field">
                                    <label class="label" for="name-{{ $item->variant_id }}">Nama / ukuran</label>
                                    <input class="input" id="name-{{ $item->variant_id }}" type="text" name="name" value="{{ $item->name }}" required>
                                </div>
                                <div class="field">
                                    <label class="label" for="sku-{{ $item->variant_id }}">SKU</label>
                                    <input class="input" id="sku-{{ $item->variant_id }}" type="text" name="sku" value="{{ $item->sku }}" required>
                                </div>
                                <div class="field">
                                    <label class="label" for="price-{{ $item->variant_id }}">Harga</label>
                                    <input class="input" id="price-{{ $item->variant_id }}" type="number" name="price" value="{{ $item->price }}" min="0" required>
                                </div>
                                <div class="field">
                                    <label class="label" for="stock-{{ $item->variant_id }}">Stok</label>
                                    <input class="input" id="stock-{{ $item->variant_id }}" type="number" name="stok" value="{{ $item->stok }}" min="0" required>
                                </div>
                                <div class="field field--full">
                                    <label class="label" for="image-{{ $item->variant_id }}">Gambar baru (wajib)</label>
                                    <input class="input input-file" id="image-{{ $item->variant_id }}" type="file" name="image" accept="image/jpeg,image/png" required>
                                </div>
                                <button class="btn btn--gold btn--sm" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">Belum ada varian untuk produk ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script>
        function toggleEdit(id) {
            const row = document.getElementById('edit-' + id);
            row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
        }
    </script>
@endpush
