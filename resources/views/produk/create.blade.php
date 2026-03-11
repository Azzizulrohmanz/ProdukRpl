@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<section class="panel form-panel form-panel-sm">
    <h2 class="product-title">Tambah Produk Baru</h2>
    <p class="product-meta">Lengkapi informasi produk dan unggah gambar terbaik.</p>

    @if($errors->any())
        <div class="flash flash-error">
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="stack">
        @csrf

        <label class="field">
            <span class="label">Nama Produk</span>
            <input type="text" name="nama_produk" class="input" value="{{ old('nama_produk') }}" required>
        </label>

        <label class="field">
            <span class="label">Deskripsi</span>
            <textarea name="deskripsi" class="textarea" placeholder="Tulis deskripsi singkat produk...">{{ old('deskripsi') }}</textarea>
        </label>

        <label class="field">
            <span class="label">Foto Produk</span>
            <input type="file" name="foto" class="file" accept="image/*" required>
        </label>

        <div class="admin-tools">
            <button class="button button-primary" type="submit">Simpan Produk</button>
            <a href="{{ route('admin.index') }}" class="button button-outline">Batal</a>
        </div>
    </form>
</section>

@endsection