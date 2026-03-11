<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password'];

    public function komentars()
    {
        return $this->hasMany(Komentar::class, 'id_user');
    }
}
