<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuk';
    protected $fillable = [
        'id_barang',
        'tanggal_masuk',
        'jumlah',
        'keterangan',
        'id_user'
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    // Relasi ke barang (pakai 'id' dari tabel barang)
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    protected static function booted()
    {
        static::created(function ($barangMasuk) {
            $barang = Barang::find($barangMasuk->id_barang);
            if ($barang) {
                $barang->tambahStok($barangMasuk->jumlah);
            }
        });
    }
}