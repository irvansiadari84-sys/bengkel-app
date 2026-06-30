<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Laporan Stok Barang (Rekap Masuk & Keluar per periode)
    public function stokBarang(Request $request)
    {
        $query = Barang::with(['kategori', 'supplier']);
        
        // Filter kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }
        
        $barang = $query->get();
        $kategori = \App\Models\Kategori::all();
        
        // Default filter tanggal (periode 1 bulan terakhir)
        $dariTanggal = $request->dari_tanggal ?? date('Y-m-01');
        $sampaiTanggal = $request->sampai_tanggal ?? date('Y-m-d');
        
        // ============= HITUNG REKAP PER BARANG =============
        foreach ($barang as $item) {
            // Total Barang Masuk dalam periode
            $masuk = BarangMasuk::where('id_barang', $item->id)
                ->whereDate('tanggal_masuk', '>=', $dariTanggal)
                ->whereDate('tanggal_masuk', '<=', $sampaiTanggal)
                ->sum('jumlah');
            
            // Total Barang Keluar dalam periode
            $keluar = BarangKeluar::where('id_barang', $item->id)
                ->whereDate('tanggal_keluar', '>=', $dariTanggal)
                ->whereDate('tanggal_keluar', '<=', $sampaiTanggal)
                ->sum('jumlah');
            
            // Stok Awal = Stok Akhir - Masuk + Keluar
            $stokAkhir = $item->stok;
            $item->total_masuk = $masuk;
            $item->total_keluar = $keluar;
            $item->stok_awal = $stokAkhir - $masuk + $keluar;
        }
        // ===================================================
        
        // Export PDF
        if ($request->has('export') && $request->export == 'pdf') {
            $pdf = Pdf::loadView('owner.laporan.pdf.stok_barang', compact('barang', 'dariTanggal', 'sampaiTanggal'));
            return $pdf->download('laporan_stok_barang_' . date('Y-m-d') . '.pdf');
        }
        
        return view('owner.laporan.stok_barang', compact('barang', 'kategori', 'dariTanggal', 'sampaiTanggal'));
    }

    // Laporan Barang Masuk
    public function barangMasuk(Request $request)
    {
        $query = BarangMasuk::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_masuk', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_masuk', '<=', $request->sampai_tanggal);
        }
        
        $barangMasuk = $query->orderBy('tanggal_masuk', 'desc')->paginate(10);
        
        // Export PDF (ambil semua data tanpa pagination)
        if ($request->has('export') && $request->export == 'pdf') {
            $allData = $query->orderBy('tanggal_masuk', 'desc')->get();
            $pdf = Pdf::loadView('owner.laporan.pdf.barang_masuk', compact('allData'));
            return $pdf->download('laporan_barang_masuk_' . date('Y-m-d') . '.pdf');
        }
        
        return view('owner.laporan.barang_masuk', compact('barangMasuk'));
    }

    // Laporan Barang Keluar
    public function barangKeluar(Request $request)
    {
        $query = BarangKeluar::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_keluar', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_keluar', '<=', $request->sampai_tanggal);
        }
        
        $barangKeluar = $query->orderBy('tanggal_keluar', 'desc')->paginate(10);
        
        // Export PDF (ambil semua data tanpa pagination)
        if ($request->has('export') && $request->export == 'pdf') {
            $allData = $query->orderBy('tanggal_keluar', 'desc')->get();
            $pdf = Pdf::loadView('owner.laporan.pdf.barang_keluar', compact('allData'));
            return $pdf->download('laporan_barang_keluar_' . date('Y-m-d') . '.pdf');
        }
        
        return view('owner.laporan.barang_keluar', compact('barangKeluar'));
    }

    // Laporan Stock Opname
    public function stockOpname(Request $request)
    {
        $query = StockOpname::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_opname', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_opname', '<=', $request->sampai_tanggal);
        }
        
        $stockOpname = $query->orderBy('tanggal_opname', 'desc')->paginate(10);
        
        // Export PDF (ambil semua data tanpa pagination)
        if ($request->has('export') && $request->export == 'pdf') {
            $allData = $query->orderBy('tanggal_opname', 'desc')->get();
            $pdf = Pdf::loadView('owner.laporan.pdf.stock_opname', compact('allData'));
            return $pdf->download('laporan_stock_opname_' . date('Y-m-d') . '.pdf');
        }
        
        return view('owner.laporan.stock_opname', compact('stockOpname'));
    }
}