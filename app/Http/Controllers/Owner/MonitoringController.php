<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\StockOpname;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    // Monitoring Barang
    public function barang(Request $request)
    {
        $query = Barang::with(['kategori', 'supplier']);
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_barang', 'LIKE', "%{$search}%")
                  ->orWhere('nama_barang', 'LIKE', "%{$search}%");
            });
        }
        
        if ($request->has('kategori') && $request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }
        
        $barang = $query->paginate(10);
        $kategori = Kategori::all();
        
        return view('owner.barang.index', compact('barang', 'kategori'));
    }

    // Monitoring Kategori
    public function kategori(Request $request)
    {
        $query = Kategori::query();
        
        if ($request->has('search') && $request->search) {
            $query->where('nama_kategori', 'LIKE', '%' . $request->search . '%');
        }
        
        $kategori = $query->paginate(10);
        return view('owner.kategori.index', compact('kategori'));
    }

    // Monitoring Supplier
    public function supplier(Request $request)
    {
        $query = Supplier::query();
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_supplier', 'LIKE', '%' . $search . '%')
                  ->orWhere('nama_supplier', 'LIKE', '%' . $search . '%')
                  ->orWhere('telepon', 'LIKE', '%' . $search . '%');
            });
        }
        
        $supplier = $query->paginate(10);
        return view('owner.supplier.index', compact('supplier'));
    }

    // ============= PERBAIKI: STOK BARANG =============
    public function stokBarang(Request $request)
    {
        $query = Barang::with(['kategori', 'supplier']);
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_barang', 'LIKE', "%{$search}%")
                  ->orWhere('nama_barang', 'LIKE', "%{$search}%");
            });
        }
        
        if ($request->has('kategori') && $request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }
        
        $stokBarang = $query->paginate(10);
        $kategori = Kategori::all(); // <-- TAMBAHKAN INI
        
        return view('owner.stok_barang.index', compact('stokBarang', 'kategori'));
    }

    // Monitoring Barang Masuk
    public function barangMasuk(Request $request)
    {
        $query = BarangMasuk::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_masuk', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_masuk', '<=', $request->sampai_tanggal);
        }
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('barang', function($q) use ($search) {
                $q->where('nama_barang', 'LIKE', "%{$search}%")
                  ->orWhere('kode_barang', 'LIKE', "%{$search}%");
            });
        }
        
        $barangMasuk = $query->orderBy('tanggal_masuk', 'desc')->paginate(10);
        return view('owner.barang_masuk.index', compact('barangMasuk'));
    }

    // Monitoring Barang Keluar
    public function barangKeluar(Request $request)
    {
        $query = BarangKeluar::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_keluar', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_keluar', '<=', $request->sampai_tanggal);
        }
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('barang', function($q) use ($search) {
                $q->where('nama_barang', 'LIKE', "%{$search}%")
                  ->orWhere('kode_barang', 'LIKE', "%{$search}%");
            });
        }
        
        $barangKeluar = $query->orderBy('tanggal_keluar', 'desc')->paginate(10);
        return view('owner.barang_keluar.index', compact('barangKeluar'));
    }

    // ============= PERBAIKI: STOCK OPNAME =============
    public function stockOpname(Request $request)
    {
        $query = StockOpname::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_opname', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_opname', '<=', $request->sampai_tanggal);
        }
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('barang', function($q) use ($search) {
                $q->where('nama_barang', 'LIKE', "%{$search}%")
                  ->orWhere('kode_barang', 'LIKE', "%{$search}%");
            });
        }
        
        $stockOpname = $query->orderBy('tanggal_opname', 'desc')->paginate(10);
        return view('owner.stock_opname.index', compact('stockOpname'));
    }
}