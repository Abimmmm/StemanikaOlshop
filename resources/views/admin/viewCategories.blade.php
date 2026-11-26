@extends('layouts.admin')

@section('title', 'Kategori — Stemanika Admin')
@section('heading', 'Kategori')
@section('subheading', 'Atur kelompok produk yang tampil di toko.')

@section('content')
    <details class="panel admin-edit" open>
        <summary>Tambah kategori</summary>
        <form class="admin-form" action="{{ route('adminCategory.add') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="field">
                <label class="label" for="category-name">Nama kategori</label>
                <input class="input" id="category-name" type="text" name="category" required>
            </div>
            <div class="field">
                <label class="label" for="category-image">Gambar</label>
                <input class="input input-file" id="category-image" type="file" name="image" accept="image/jpeg,image/png" required>
            </div>
            <button class="btn btn--gold btn--sm" type="submit">Tambah kategori</button>
        </form>
    </details>

    <div class="table-wrap" style="margin-top:22px">
        <table class="data">
            <thead><tr><th>Kategori</th><th>Gambar</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($category as $item)
                    <tr>
                        <td class="table-title">{{ $item->category }}</td>
                        <td><img class="table-media" src="{{ asset('/storage/image/' . $item->image) }}" alt="{{ $item->category }}"></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn--ghost btn--sm" type="button" onclick="toggleEdit({{ $item->category_id }})">Edit</button>
                                <a class="btn btn--danger btn--sm" href="{{ route('adminCategory.delete', $item->category_id) }}" onclick="return confirm('Hapus kategori ini? Produk di dalamnya juga akan terhapus.')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <tr id="edit-{{ $item->category_id }}" style="display:none">
                        <td colspan="3" style="background:#fcfaf6">
                            <form class="admin-form" action="{{ route('adminCategory.update') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="category_id" value="{{ $item->category_id }}">
                                <div class="field">
                                    <label class="label" for="cat-{{ $item->category_id }}">Nama kategori</label>
                                    <input class="input" id="cat-{{ $item->category_id }}" type="text" name="category" value="{{ $item->category }}" required>
                                </div>
                                <div class="field">
                                    <label class="label" for="cat-image-{{ $item->category_id }}">Gambar baru (wajib)</label>
                                    <input class="input input-file" id="cat-image-{{ $item->category_id }}" type="file" name="image" accept="image/jpeg,image/png" required>
                                </div>
                                <button class="btn btn--gold btn--sm" type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="admin-empty">Belum ada kategori.</td></tr>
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
