<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function index(Request $request)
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
        return view('admin.supplier.index', compact('supplier'));
    }

    public function create()
    {
        $kodeOtomatis = Supplier::generateKodeSupplier();
        return view('admin.supplier.create', compact('kodeOtomatis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required',
        ]);

        $data = $request->all();
        $data['kode_supplier'] = Supplier::generateKodeSupplier();

        $supplier = Supplier::create($data);
        
        Auth::user()->catatAktivitas('Menambah supplier: ' . $supplier->nama_supplier);
        
        return redirect()->route('admin.supplier.index')->with('success', 'Supplier berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);
        
        $request->validate([
            'nama_supplier' => 'required',
        ]);

        $supplier->update($request->all());
        
        Auth::user()->catatAktivitas('Mengubah supplier: ' . $supplier->nama_supplier);
        
        return redirect()->route('admin.supplier.index')->with('success', 'Supplier berhasil diupdate');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $namaSupplier = $supplier->nama_supplier;
        
        if ($supplier->barang()->count() > 0) {
            return back()->with('error', 'Supplier tidak dapat dihapus karena masih memiliki ' . $supplier->barang()->count() . ' barang');
        }
        
        $supplier->delete();
        
        Auth::user()->catatAktivitas('Menghapus supplier: ' . $namaSupplier);
        
        return redirect()->route('admin.supplier.index')->with('success', 'Supplier berhasil dihapus');
    }
}