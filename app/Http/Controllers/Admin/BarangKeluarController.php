<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangKeluar::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_keluar', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_keluar', '<=', $request->sampai_tanggal);
        }
        
        $barangKeluar = $query->orderBy('tanggal_keluar', 'desc')->paginate(10);
        $barang = Barang::all();
        
        return view('admin.barang_keluar.index', compact('barangKeluar', 'barang'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_barang' => 'required|exists:barang,id',
                'tanggal_keluar' => 'required|date',
                'jumlah' => 'required|integer|min:1',
            ]);

            $barang = Barang::find($request->id_barang);
            
            if ($barang->stok < $request->jumlah) {
                return back()->with('error', '❌ Stok tidak mencukupi! Stok tersedia: ' . $barang->stok . ' ' . $barang->satuan);
            }

            $tanggalKeluar = $request->tanggal_keluar . ' 00:00:00';

            $barangKeluar = BarangKeluar::create([
                'id_barang' => $request->id_barang,
                'tanggal_keluar' => $tanggalKeluar,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'id_user' => Auth::id(),
            ]);
            
            Auth::user()->catatAktivitas('Menambah barang keluar: ' . ($barang->nama_barang ?? '') . ' sebanyak ' . $request->jumlah);
            
            return redirect()->route('admin.barang-keluar.index')->with('success', '✅ Barang keluar berhasil ditambahkan!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $barangKeluar = BarangKeluar::findOrFail($id);
            $barangKeluar->delete();
            
            Auth::user()->catatAktivitas('Menghapus data barang keluar ID: ' . $id);
            
            return redirect()->route('admin.barang-keluar.index')->with('success', '✅ Data barang keluar berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}