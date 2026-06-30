<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'barang_keluar';
    protected $fillable = [
        'id_barang',
        'tanggal_keluar',
        'jumlah',
        'keterangan',
        'id_user'
    ];

    protected $casts = [
        'tanggal_keluar' => 'date',
    ];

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
        static::created(function ($barangKeluar) {
            $barang = Barang::find($barangKeluar->id_barang);
            if ($barang) {
                $barang->kurangiStok($barangKeluar->jumlah);
            }
        });
    }
}