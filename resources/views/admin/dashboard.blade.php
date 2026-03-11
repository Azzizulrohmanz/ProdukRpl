@extends('layouts.app')

@section('content')

<h2>Dashboard Admin</h2>

<a href="/produk/create" class="btn btn-success mb-3">
    Tambah Produk
</a>

<table class="table table-bordered">

    <tr>
        <th>Nama Produk</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    @foreach($produks as $p)

    <tr>

        <td>{{ $p->nama_produk }}</td>

        <td>
            <img src="{{ asset('storage/'.$p->foto) }}" width="100">
        </td>

        <td>

            <a href="/produk/{{ $p->id_produk }}/edit" class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="/produk/{{ $p->id_produk }}" method="POST" class="d-inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm">
                    Hapus
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection