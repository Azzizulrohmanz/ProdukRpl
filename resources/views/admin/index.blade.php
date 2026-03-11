@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<section class="panel hero">
	<div>
		<h1>Dashboard Admin</h1>
		<p>Kelola data produk, perbarui informasi, dan jaga katalog tetap relevan.</p>
		<form method="GET" action="{{ route('admin.index') }}" class="search-bar">
			<input type="text" name="q" class="input" value="{{ $q }}" placeholder="Cari produk di dashboard admin...">
			<button class="button button-primary" type="submit">Cari</button>
			@if($q !== '')
				<a href="{{ route('admin.index') }}" class="button button-outline">Reset</a>
			@endif
		</form>
		<div class="admin-tools">
			<a href="{{ route('produk.create') }}" class="button button-primary">Tambah Produk Baru</a>
			<a href="{{ route('produk.index') }}" class="button button-outline">Lihat Katalog</a>
		</div>
	</div>
	<div class="hero-stat">
		<span>Total Produk Dikelola</span>
		<strong>{{ $produks->total() }}</strong>
		<span>Di akun admin saat ini</span>
	</div>
</section>

<section class="panel product-body table-wrap">
	<table class="table">
		<thead>
			<tr>
				<th>No</th>
				<th>Produk</th>
				<th>Foto</th>
				<th>Pemilik</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			@forelse($produks as $p)
				<tr>
					<td>{{ $loop->iteration }}</td>
					<td>{{ $p->nama_produk }}</td>
					<td><img src="{{ asset('storage/' . $p->foto) }}" class="thumb" alt="{{ $p->nama_produk }}"></td>
					<td>{{ $p->user->name ?? '-' }}</td>
					<td>
						<div class="admin-tools">
							<a href="{{ route('produk.edit', $p->id_produk) }}" class="button button-soft">Edit</a>
							<form action="{{ route('admin.produk.destroy', $p->id_produk) }}" method="POST">
								@csrf
								@method('DELETE')
								<button class="button button-danger" type="submit" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</button>
							</form>
						</div>
					</td>
				</tr>
			@empty
				<tr>
					<td colspan="5">Belum ada produk yang tersedia.</td>
				</tr>
			@endforelse
		</tbody>
	</table>
</section>

@if($produks->hasPages())
	<nav class="pagination-wrap" aria-label="Pagination admin produk">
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