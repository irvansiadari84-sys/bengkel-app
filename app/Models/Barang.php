<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'id_kategori',
        'id_supplier',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'foto_barang',
        'deskripsi'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id');
    }

    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class, 'id_barang', 'id');
    }

    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class, 'id_barang', 'id');
    }

    // Generate kode barang otomatis
    public static function generateKodeBarang()
    {
        $lastBarang = Barang::orderBy('id', 'desc')->first();
        
        if (!$lastBarang) {
            $number = 1;
        } else {
            $lastKode = $lastBarang->kode_barang;
            $number = (int) substr($lastKode, 4) + 1;
        }
        
        return 'BRG-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    // ============= TAMBAHKAN INI =============
    public function tambahStok($jumlah)
    {
        $this->stok += $jumlah;
        $this->save();
        return $this;
    }

    public function kurangiStok($jumlah)
    {
        if ($this->stok >= $jumlah) {
            $this->stok -= $jumlah;
            $this->save();
            return true;
        }
        return false;
    }
    // =========================================
}