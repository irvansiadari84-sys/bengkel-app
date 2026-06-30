<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Aktivitas;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $totalSupplier = Supplier::count();
        $stokMenipis = Barang::whereRaw('stok <= stok_minimum')->count();
        $stokHabis = Barang::where('stok', 0)->count();
        $totalStok = Barang::sum('stok');
        $totalBarangMasuk = BarangMasuk::count();
        $totalBarangKeluar = BarangKeluar::count();
        
        // Data untuk grafik (5 barang dengan stok terbanyak)
        $grafikStok = Barang::with('kategori')
            ->orderBy('stok', 'desc')
            ->limit(5)
            ->get();
        
        // Data barang stok menipis
        $barangMenipis = Barang::whereRaw('stok <= stok_minimum')
            ->orderBy('stok', 'asc')
            ->get();
        
        // Aktivitas terbaru
        $aktivitasTerbaru = Aktivitas::with('user')
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalKategori',
            'totalSupplier',
            'stokMenipis',
            'stokHabis',
            'totalStok',
            'totalBarangMasuk',
            'totalBarangKeluar',
            'grafikStok',
            'barangMenipis',
            'aktivitasTerbaru'
        ));
    }
}