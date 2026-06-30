<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';
    protected $fillable = [
        'kode_supplier',
        'nama_supplier',
        'alamat',
        'telepon',
        'email',
        'nama_pic'
    ];

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_supplier', 'id');
    }

    // ============= GENERATE KODE SUPPLIER OTOMATIS =============
    public static function generateKodeSupplier()
    {
        $lastSupplier = Supplier::orderBy('id', 'desc')->first();
        
        if (!$lastSupplier) {
            $number = 1;
        } else {
            $lastKode = $lastSupplier->kode_supplier;
            $number = (int) substr($lastKode, 4) + 1;
        }
        
        return 'SUP-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}