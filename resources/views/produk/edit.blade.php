@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

<section class="panel form-panel">
    <h2 class="product-title">Edit Produk</h2>
    <p class="product-meta">Perbarui detail produk sesuai informasi terbaru.</p>

    @if($errors->any())
        <div class="flash flash-error">
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data" class="stack">
        @csrf
        @method('PUT')

        <label class="field">
            <span class="label">Nama Produk</span>
            <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" class="input" required>
        </label>

        <label class="field">
            <span class="label">Deskripsi</span>
            <textarea name="deskripsi" class="textarea">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        </label>

        <label class="field">
            <span class="label">Foto Produk (opsional)</span>
            <input type="file" name="foto" class="file" accept="image/*">
        </label>

        @if($produk->foto)
            <div>
                <span class="label">Foto saat ini</span>
                <div>
                    <img src="{{ asset('storage/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}" class="thumb">
                </div>
            </div>
        @endif

        <div class="admin-tools">
            <button class="button button-primary" type="submit">Update Produk</button>
            <a href="{{ route('admin.index') }}" class="button button-outline">Batal</a>
        </div>
    </form>
</section>

@endsection