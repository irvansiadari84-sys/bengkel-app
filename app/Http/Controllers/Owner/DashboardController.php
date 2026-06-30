<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Carbon\Carbon;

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
        
        $grafikStok = Barang::with('kategori')
            ->orderBy('stok', 'desc')
            ->limit(5)
            ->get();
        
        $barangMenipis = Barang::whereRaw('stok <= stok_minimum')
            ->orderBy('stok', 'asc')
            ->get();

        // ============= GRAFIK 6 BULAN =============
        $bulan = [];
        $masukPerBulan = [];
        $keluarPerBulan = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $bulanKe = Carbon::now()->subMonths($i);
            $bulan[] = $bulanKe->format('M');
            
            $masuk = BarangMasuk::whereMonth('tanggal_masuk', $bulanKe->month)
                ->whereYear('tanggal_masuk', $bulanKe->year)
                ->sum('jumlah');
            $masukPerBulan[] = $masuk;
            
            $keluar = BarangKeluar::whereMonth('tanggal_keluar', $bulanKe->month)
                ->whereYear('tanggal_keluar', $bulanKe->year)
                ->sum('jumlah');
            $keluarPerBulan[] = $keluar;
        }

        return view('owner.dashboard', compact(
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
            'bulan',
            'masukPerBulan',
            'keluarPerBulan'
        ));
    }
}