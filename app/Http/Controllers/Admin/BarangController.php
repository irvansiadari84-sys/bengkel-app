<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    public function index(Request $request)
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
        $supplier = Supplier::all();
        
        return view('admin.barang.index', compact('barang', 'kategori', 'supplier'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        $supplier = Supplier::all();
        $kodeOtomatis = Barang::generateKodeBarang();
        
        return view('admin.barang.create', compact('kategori', 'supplier', 'kodeOtomatis'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama_barang' => 'required|string|max:100',
                'id_kategori' => 'required|exists:kategori,id',
                'id_supplier' => 'required|exists:supplier,id',
                'satuan' => 'required|string|max:20',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
                'stok_minimum' => 'required|integer|min:0',
                'deskripsi' => 'nullable|string',
            ]);

            $data = $request->except(['_token']);
            $data['kode_barang'] = Barang::generateKodeBarang();
            $data['stok'] = 0;

            $barang = Barang::create($data);
            
            Auth::user()->catatAktivitas('Menambah barang: ' . $barang->nama_barang);
            
            return redirect()->route('admin.barang.index')->with('success', '✅ Barang berhasil ditambahkan!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategori = Kategori::all();
        $supplier = Supplier::all();
        return view('admin.barang.edit', compact('barang', 'kategori', 'supplier'));
    }

    public function update(Request $request, $id)
    {
        try {
            $barang = Barang::findOrFail($id);
            
            $request->validate([
                'nama_barang' => 'required|string|max:100',
                'id_kategori' => 'required|exists:kategori,id',
                'id_supplier' => 'required|exists:supplier,id',
                'satuan' => 'required|string|max:20',
                'harga_beli' => 'required|numeric|min:0',
                'harga_jual' => 'required|numeric|min:0',
                'stok_minimum' => 'required|integer|min:0',
                'deskripsi' => 'nullable|string',
            ]);

            $barang->update($request->all());
            
            Auth::user()->catatAktivitas('Mengubah barang: ' . $barang->nama_barang);
            
            return redirect()->route('admin.barang.index')->with('success', '✅ Barang berhasil diupdate!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $barang = Barang::findOrFail($id);
            $namaBarang = $barang->nama_barang;
            $barang->delete();
            
            Auth::user()->catatAktivitas('Menghapus barang: ' . $namaBarang);
            
            return redirect()->route('admin.barang.index')->with('success', '✅ Barang berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}