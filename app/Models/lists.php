<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class lists extends Model
{
    // protected hak akses yang bisa di akses diluar kelas tetapi tidak bisa di akses turunannya
    // cara memasukkan tabel
    // = 'nama tabel'
    protected $table = 'list';

    // cara memasukkan kolomnya
    // di array nya atau [] isi nama kolomnya
    protected $fillable = ['nama'];
}
