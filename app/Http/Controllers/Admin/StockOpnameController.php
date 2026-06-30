<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $query = StockOpname::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_opname', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_opname', '<=', $request->sampai_tanggal);
        }
        
        $stockOpname = $query->orderBy('tanggal_opname', 'desc')->paginate(10);
        $barang = Barang::all();
        
        return view('admin.stock_opname.index', compact('stockOpname', 'barang'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('admin.stock_opname.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barang,id',
            'stok_fisik' => 'required|integer|min:0',
            'tanggal_opname' => 'required|date',
        ]);

        $barang = Barang::find($request->id_barang);
        $stokSistem = $barang->stok;
        $selisih = $request->stok_fisik - $stokSistem;

        StockOpname::create([
            'id_barang' => $request->id_barang,
            'stok_sistem' => $stokSistem,
            'stok_fisik' => $request->stok_fisik,
            'selisih' => $selisih,
            'tanggal_opname' => $request->tanggal_opname,
            'keterangan' => $request->keterangan,
            'id_user' => Auth::id(),
        ]);

        $barang->stok = $request->stok_fisik;
        $barang->save();

        // ============= CATAT AKTIVITAS =============
        Auth::user()->catatAktivitas('Melakukan stock opname untuk barang: ' . ($barang->nama_barang ?? ''));

        return redirect()->route('admin.stock-opname.index')->with('success', 'Stock opname berhasil dilakukan');
    }
}