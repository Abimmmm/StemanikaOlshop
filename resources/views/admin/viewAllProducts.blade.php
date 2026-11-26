@extends('layouts.admin')

@section('title', 'Produk — Stemanika Admin')
@section('heading', 'Produk')
@section('subheading', 'Kelola katalog, kategori, dan gambar produk.')

@section('content')
    <details class="panel admin-edit" open>
        <summary>Tambah produk baru</summary>
        <form class="admin-form" action="{{ route('adminProduct.add') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="field">
                <label class="label" for="add-name">Nama produk</label>
                <input class="input" id="add-name" type="text" name="name" required>
            </div>
            <div class="field">
                <label class="label" for="add-category">Kategori</label>
                <select class="select" id="add-category" name="category_id" required>
                    @foreach($category as $item)
                        <option value="{{ $item->category_id }}">{{ $item->category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field field--full">
                <label class="label" for="add-desc">Deskripsi</label>
                <textarea class="textarea" id="add-desc" name="desc" required></textarea>
            </div>
            <div class="field field--full">
                <label class="label" for="add-image">Gambar</label>
                <input class="input input-file" id="add-image" type="file" name="image" accept="image/jpeg,image/png" required>
            </div>
            <button class="btn btn--gold btn--sm" type="submit">Tambah produk</button>
        </form>
    </details>

    <div class="table-wrap" style="margin-top:22px">
        <table class="data">
            <thead>
                <tr><th>Produk</th><th>Kategori</th><th>Deskripsi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($product as $item)
                    <tr>
                        <td>
                            <div style="display:flex;gap:12px;align-items:center">
                                <img class="table-media" src="{{ asset('/storage/image/' . $item->image) }}" alt="{{ $item->name }}">
                                <div>
                                    <span class="table-title">{{ $item->name }}</span>
                                    <span class="table-sub">#{{ $item->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $category->firstWhere('category_id', $item->category_id)?->category ?? '—' }}</td>
                        <td style="max-width:280px">{{ \Illuminate\Support\Str::limit($item->desc, 90) }}</td>
                        <td>
                            <div class="table-actions">
                                <a class="btn btn--ghost btn--sm" href="{{ route('viewAllProductVariant', $item->id) }}">Varian</a>
                                <button class="btn btn--ghost btn--sm" type="button" onclick="toggleEdit({{ $item->id }})">Edit</button>
                                <a class="btn btn--danger btn--sm" href="{{ route('adminProduct.delete', $item->id) }}" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <tr id="edit-{{ $item->id }}" style="display:none">
                        <td colspan="4" style="background:#fcfaf6">
                            <form class="admin-form" action="{{ route('adminProduct.update') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item->id }}">
                                <div class="field">
                                    <label class="label" for="name-{{ $item->id }}">Nama produk</label>
                                    <input class="input" id="name-{{ $item->id }}" type="text" name="name" value="{{ $item->name }}" required>
                                </div>
                                <div class="field">
                                    <label class="label" for="category-{{ $item->id }}">Kategori</label>
                                    <select class="select" id="category-{{ $item->id }}" name="category_id" required>
                                        @foreach($category as $option)
                                            <option value="{{ $option->category_id }}" @selected($option->category_id === $item->category_id)>{{ $option->category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field field--full">
                                    <label class="label" for="desc-{{ $item->id }}">Deskripsi</label>
                                    <textarea class="textarea" id="desc-{{ $item->id }}" name="desc" required>{{ $item->desc }}</textarea>
                                </div>
                                <div class="field field--full">
                                    <label class="label" for="image-{{ $item->id }}">Gambar baru (wajib)</label>
                                    <input class="input input-file" id="image-{{ $item->id }}" type="file" name="image" accept="image/jpeg,image/png" required>
                                </div>
                                <button class="btn btn--gold btn--sm" type="submit">Simpan perubahan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="admin-empty">Belum ada produk. Tambahkan produk pertama di atas.</td></tr>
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
