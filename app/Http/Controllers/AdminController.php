<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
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
            ->paginate(12)
            ->withQueryString();

        return view('admin.index', compact('produks', 'q'));
    }

    public function destroy($id_produk)
    {
        $produk = Produk::findOrFail($id_produk);

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()->route('admin.index')->with('success', 'Produk berhasil dihapus.');
    }
}
