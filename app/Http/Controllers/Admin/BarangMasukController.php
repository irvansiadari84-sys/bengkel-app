<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangMasuk::with(['barang', 'user']);
        
        if ($request->has('dari_tanggal') && $request->dari_tanggal) {
            $query->whereDate('tanggal_masuk', '>=', $request->dari_tanggal);
        }
        if ($request->has('sampai_tanggal') && $request->sampai_tanggal) {
            $query->whereDate('tanggal_masuk', '<=', $request->sampai_tanggal);
        }
        
        $barangMasuk = $query->orderBy('tanggal_masuk', 'desc')->paginate(10);
        $barang = Barang::all();
        
        return view('admin.barang_masuk.index', compact('barangMasuk', 'barang'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_barang' => 'required|exists:barang,id',
                'tanggal_masuk' => 'required|date',
                'jumlah' => 'required|integer|min:1',
            ]);

            $tanggalMasuk = $request->tanggal_masuk . ' 00:00:00';

            $barangMasuk = BarangMasuk::create([
                'id_barang' => $request->id_barang,
                'tanggal_masuk' => $tanggalMasuk,
                'jumlah' => $request->jumlah,
                'keterangan' => $request->keterangan,
                'id_user' => Auth::id(),
            ]);
            
            $barang = Barang::find($request->id_barang);
            Auth::user()->catatAktivitas('Menambah barang masuk: ' . ($barang->nama_barang ?? '') . ' sebanyak ' . $request->jumlah);
            
            return redirect()->route('admin.barang-masuk.index')->with('success', '✅ Barang masuk berhasil ditambahkan!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $barangMasuk = BarangMasuk::findOrFail($id);
            $barangMasuk->delete();
            
            Auth::user()->catatAktivitas('Menghapus data barang masuk ID: ' . $id);
            
            return redirect()->route('admin.barang-masuk.index')->with('success', '✅ Data barang masuk berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}