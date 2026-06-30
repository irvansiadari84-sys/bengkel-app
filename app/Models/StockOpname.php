<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    use HasFactory;

    protected $table = 'stock_opname';
    protected $fillable = [
        'id_barang',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'tanggal_opname',
        'keterangan',
        'id_user'
    ];

    protected $casts = [
        'tanggal_opname' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}