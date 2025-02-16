<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lists extends Model
{
    // protected hak akses yang bisa di akses diluar kelas tetapi tidak bisa di akses turunannya
    // cara memasukkan tabel
    // = 'nama tabel'
    protected $table = 'lists';

    // cara memasukkan relasi
    public function lists()
    {
        return $this->hasMany(Lists::class, 'id_user');
    }

    // cara memasukkan kolomnya
    // di array nya atau [] isi nama kolomnya
    protected $fillable = ['id_user', 'nama'];
}
