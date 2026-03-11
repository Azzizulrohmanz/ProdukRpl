@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')

<section class="panel hero">
    <div>
        <h1>Katalog Produk Lokal</h1>
        <p>Temukan produk pilihan, baca komentar pengguna, dan kelola katalog dengan alur kerja yang lebih rapi.</p>
        <form method="GET" action="{{ route('produk.index') }}" class="search-bar">
            <input type="text" name="q" class="input" value="{{ $q }}" placeholder="Cari nama atau deskripsi produk...">
            <button class="button button-primary" type="submit">Cari</button>
            @if($q !== '')
                <a href="{{ route('produk.index') }}" class="button button-outline">Reset</a>
            @endif
        </form>
        @auth
            @if(auth()->user()->role === 'admin')
                <div class="admin-tools">
                    <a href="{{ route('produk.create') }}" class="button button-primary">Tambah Produk</a>
                    <a href="{{ route('admin.index') }}" class="button button-outline">Ke Dashboard Admin</a>
                </div>
            @endif
        @endauth
    </div>
    <div class="hero-stat">
        <span>Total Produk</span>
        <strong>{{ $produks->total() }}</strong>
        <span>Tersedia hari ini</span>
    </div>
</section>

<section class="grid">
    @forelse($produks as $p)
        <article class="panel product-card" style="--delay: {{ $loop->index }}" data-reveal>
            <img src="{{ asset('storage/' . $p->foto) }}" class="product-cover" alt="{{ $p->nama_produk }}">

            <div class="product-body">
                <h3 class="product-title">{{ $p->nama_produk }}</h3>
                <p class="product-meta">Oleh {{ $p->user->name ?? 'Admin' }} • {{ $p->tanggal_upload }}</p>
                <p>{{ $p->deskripsi ?: 'Belum ada deskripsi produk.' }}</p>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <div class="admin-tools">
                            <a href="{{ route('produk.edit', $p->id_produk) }}" class="button button-soft">Edit</a>
                            <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="button button-danger" type="submit" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</button>
                            </form>
                        </div>
                    @endif
                @endauth

                <h4>Komentar</h4>
                <ul class="comment-list">
                    @forelse($p->komentar as $k)
                        <li><strong>{{ $k->user->name ?? 'User' }}:</strong> {{ $k->komentar }}</li>
                    @empty
                        <li>Belum ada komentar untuk produk ini.</li>
                    @endforelse
                </ul>

                @auth
                    <form action="{{ route('komentar.store') }}" method="POST" class="comment-form">
                        @csrf
                        <input type="hidden" name="id_produk" value="{{ $p->id_produk }}">
                        <input type="text" name="komentar" class="input" placeholder="Tulis komentar..." required>
                        <button class="button button-accent" type="submit">Kirim Komentar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="button button-outline">Login untuk berkomentar</a>
                @endauth
            </div>
        </article>
    @empty
        <article class="panel product-body">
            <h3 class="product-title">Belum Ada Produk</h3>
            <p>Data katalog masih kosong. Tambahkan produk pertama dari dashboard admin.</p>
        </article>
    @endforelse
</section>

@if($produks->hasPages())
    <nav class="pagination-wrap" aria-label="Pagination produk">
        @if($produks->onFirstPage())
            <span class="button button-outline is-disabled">Sebelumnya</span>
        @else
            <a href="{{ $produks->previousPageUrl() }}" class="button button-outline">Sebelumnya</a>
        @endif

        <span class="pagination-meta">Halaman {{ $produks->currentPage() }} dari {{ $produks->lastPage() }}</span>

        @if($produks->hasMorePages())
            <a href="{{ $produks->nextPageUrl() }}" class="button button-outline">Berikutnya</a>
        @else
            <span class="button button-outline is-disabled">Berikutnya</span>
        @endif
    </nav>
@endif

@endsection