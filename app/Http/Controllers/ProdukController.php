<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $produks = Produk::with(['user', 'komentar.user'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($searchQuery) use ($q) {
                    $searchQuery->where('nama_produk', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%");
                });
            })
            ->latest('tanggal_upload')
            ->paginate(9)
            ->withQueryString();

        return view('produk.index', compact('produks', 'q'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'required|image|max:2048',
        ]);

        $foto = $request->file('foto')->store('produk', 'public');

        Produk::create([
            'id_user' => Auth::user()->id_user,
            'nama_produk' => $validated['nama_produk'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $foto,
            'tanggal_upload' => now(),
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id_produk)
    {
        $produk = Produk::findOrFail($id_produk);

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id_produk)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $produk = Produk::findOrFail($id_produk);

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }

            $foto = $request->file('foto')->store('produk', 'public');
            $produk->foto = $foto;
        }

        $produk->nama_produk = $validated['nama_produk'];
        $produk->deskripsi = $validated['deskripsi'] ?? null;
        $produk->save();

        return redirect()->route('admin.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id_produk)
    {
        $produk = Produk::findOrFail($id_produk);

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()->back()
            ->with('success', 'Produk berhasil dihapus');
    }
}