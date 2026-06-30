<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    use HasFactory;

    protected $table = 'aktivitas';
    protected $fillable = [
        'id_user',
        'aktivitas',
        'tanggal'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    // ============= TAMBAHKAN INI =============
    public static function catat($userId, $aktivitas)
    {
        return self::create([
            'id_user' => $userId,
            'aktivitas' => $aktivitas,
            'tanggal' => now(),
        ]);
    }
}