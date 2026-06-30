<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class StokBarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with(['kategori', 'supplier']);
        
        // Pencarian
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_barang', 'LIKE', "%{$search}%")
                  ->orWhere('nama_barang', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter Kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }
        
        // Filter Status Stok
        if ($request->has('status_stok') && $request->status_stok) {
            if ($request->status_stok == 'aman') {
                $query->whereRaw('stok > stok_minimum');
            } elseif ($request->status_stok == 'menipis') {
                $query->whereRaw('stok <= stok_minimum')->where('stok', '>', 0);
            } elseif ($request->status_stok == 'habis') {
                $query->where('stok', 0);
            }
        }
        
        $stokBarang = $query->paginate(10);
        $kategori = Kategori::all();
        
        return view('admin.stok_barang.index', compact('stokBarang', 'kategori'));
    }
}