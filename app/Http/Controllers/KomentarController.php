<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Komentar;

class KomentarController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_produk' => 'required|exists:produks,id_produk',
            'komentar' => 'required|string|max:1000',
        ]);

        Komentar::create([
            'id_produk' => $validated['id_produk'],
            'id_user' => Auth::user()->id_user,
            'komentar' => $validated['komentar'],
            'tanggal' => now()->format('Y-m-d'),
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }
}
