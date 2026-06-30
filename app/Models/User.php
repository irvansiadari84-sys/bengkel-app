<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class, 'id_user', 'id');
    }

    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class, 'id_user', 'id');
    }

    public function stockOpname()
    {
        return $this->hasMany(StockOpname::class, 'id_user', 'id');
    }

    public function aktivitas()
    {
        return $this->hasMany(Aktivitas::class, 'id_user', 'id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    // ============= TAMBAHKAN INI =============
    public function catatAktivitas($aktivitas)
    {
        Aktivitas::create([
            'id_user' => $this->id,
            'aktivitas' => $aktivitas,
            'tanggal' => now(),
        ]);
    }
}