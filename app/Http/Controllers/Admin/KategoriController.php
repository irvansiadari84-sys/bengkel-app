<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::query();
        
        if ($request->has('search') && $request->search) {
            $query->where('nama_kategori', 'LIKE', '%' . $request->search . '%');
        }
        
        $kategori = $query->paginate(10);
        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori,nama_kategori'
        ]);

        $kategori = Kategori::create($request->all());
        
        Auth::user()->catatAktivitas('Menambah kategori: ' . $kategori->nama_kategori);
        
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        
        $request->validate([
            'nama_kategori' => 'required|unique:kategori,nama_kategori,'.$id
        ]);

        $kategori->update($request->all());
        
        Auth::user()->catatAktivitas('Mengubah kategori: ' . $kategori->nama_kategori);
        
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $namaKategori = $kategori->nama_kategori;
        
        if ($kategori->barang()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki ' . $kategori->barang()->count() . ' barang');
        }
        
        $kategori->delete();
        
        Auth::user()->catatAktivitas('Menghapus kategori: ' . $namaKategori);
        
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus');
    }
}