<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';
    protected $primaryKey = 'id_produk';
    protected $fillable = ['id_user', 'nama_produk', 'deskripsi', 'foto', 'tanggal_upload'];

    public function komentar()
    {
        return $this->hasMany(Komentar::class, 'id_produk');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}

