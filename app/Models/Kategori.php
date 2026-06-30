<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';
    protected $primaryKey = 'id';  // <-- PASTIKAN INI 'id'
    protected $fillable = ['nama_kategori'];

    // Relasi ke barang
    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_kategori', 'id');
    }
}