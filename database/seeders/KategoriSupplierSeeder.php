<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class KategoriSupplierSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== 1. BUAT USER ====================
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'owner',
            'password' => Hash::make('owner123'),
            'role' => 'owner',
        ]);

        // ==================== 2. DATA KATEGORI ====================
        $kategoriList = [
            'Oli Mesin',
            'Oli Gardan',
            'Busi',
            'Kampas Rem',
            'Ban',
            'Aki',
            'Rantai',
            'Lampu',
            'Kabel',
            'Velg',
            'Knalpot',
            'Jok Motor',
            'Spion',
            'Handle Rem',
            'Kampas Kopling',
            'Filter Udara',
            'Filter Oli',
            'Bohlam',
            'Sekring',
            'Sparepart Lainnya'
        ];

        foreach ($kategoriList as $kat) {
            Kategori::create(['nama_kategori' => $kat]);
        }

        // ==================== 3. DATA SUPPLIER ====================
        $supplierList = [
            [
                'kode_supplier' => 'SUP-001',
                'nama_supplier' => 'PT Astra Otoparts Tbk',
                'alamat' => 'Jl. Raya Bekasi KM 25, Jakarta Timur',
                'telepon' => '021-5551234',
                'email' => 'sales@astra.co.id',
                'nama_pic' => 'Budi Santoso'
            ],
            [
                'kode_supplier' => 'SUP-002',
                'nama_supplier' => 'CV Federal Motor',
                'alamat' => 'Jl. Raya Darmo No. 45, Surabaya',
                'telepon' => '031-5555678',
                'email' => 'federal@motor.com',
                'nama_pic' => 'Siti Aminah'
            ],
            [
                'kode_supplier' => 'SUP-003',
                'nama_supplier' => 'UD Sumber Jaya Motor',
                'alamat' => 'Jl. Pahlawan No. 12, Medan',
                'telepon' => '061-5554321',
                'email' => 'sumberjaya@yahoo.com',
                'nama_pic' => 'Joko Susilo'
            ],
            [
                'kode_supplier' => 'SUP-004',
                'nama_supplier' => 'PT Indoparts Indonesia',
                'alamat' => 'Jl. Industri Raya No. 88, Tangerang',
                'telepon' => '021-5558888',
                'email' => 'cs@indoparts.co.id',
                'nama_pic' => 'Dewi Kartika'
            ],
            [
                'kode_supplier' => 'SUP-005',
                'nama_supplier' => 'CV Maju Bersama',
                'alamat' => 'Jl. Ahmad Yani No. 23, Bandung',
                'telepon' => '022-5557777',
                'email' => 'majubersama@gmail.com',
                'nama_pic' => 'Rudi Hermawan'
            ],
        ];

        foreach ($supplierList as $sup) {
            Supplier::create($sup);
        }

        // ==================== 4. DATA BARANG ====================
        $barangList = [
            // Oli
            ['kode' => 'BRG-001', 'nama' => 'Oli Mesin Castrol 1L', 'kategori' => 'Oli Mesin', 'supplier' => 'PT Astra Otoparts Tbk', 'satuan' => 'Botol', 'harga_beli' => 45000, 'harga_jual' => 55000, 'stok' => 50, 'stok_min' => 10],
            ['kode' => 'BRG-002', 'nama' => 'Oli Mesin Shell 1L', 'kategori' => 'Oli Mesin', 'supplier' => 'PT Astra Otoparts Tbk', 'satuan' => 'Botol', 'harga_beli' => 48000, 'harga_jual' => 58000, 'stok' => 35, 'stok_min' => 10],
            ['kode' => 'BRG-003', 'nama' => 'Oli Gardan 150ml', 'kategori' => 'Oli Gardan', 'supplier' => 'CV Federal Motor', 'satuan' => 'Pcs', 'harga_beli' => 25000, 'harga_jual' => 35000, 'stok' => 20, 'stok_min' => 5],
            
            // Busi
            ['kode' => 'BRG-004', 'nama' => 'Busi NGK', 'kategori' => 'Busi', 'supplier' => 'CV Federal Motor', 'satuan' => 'Pcs', 'harga_beli' => 20000, 'harga_jual' => 30000, 'stok' => 100, 'stok_min' => 20],
            ['kode' => 'BRG-005', 'nama' => 'Busi Denso', 'kategori' => 'Busi', 'supplier' => 'PT Indoparts Indonesia', 'satuan' => 'Pcs', 'harga_beli' => 25000, 'harga_jual' => 35000, 'stok' => 60, 'stok_min' => 15],
            
            // Kampas Rem
            ['kode' => 'BRG-006', 'nama' => 'Kampas Rem Depan', 'kategori' => 'Kampas Rem', 'supplier' => 'CV Federal Motor', 'satuan' => 'Set', 'harga_beli' => 75000, 'harga_jual' => 95000, 'stok' => 25, 'stok_min' => 5],
            ['kode' => 'BRG-007', 'nama' => 'Kampas Rem Belakang', 'kategori' => 'Kampas Rem', 'supplier' => 'UD Sumber Jaya Motor', 'satuan' => 'Set', 'harga_beli' => 65000, 'harga_jual' => 85000, 'stok' => 30, 'stok_min' => 5],
            
            // Ban
            ['kode' => 'BRG-008', 'nama' => 'Ban Tubeless 14"', 'kategori' => 'Ban', 'supplier' => 'PT Indoparts Indonesia', 'satuan' => 'Pcs', 'harga_beli' => 250000, 'harga_jual' => 320000, 'stok' => 15, 'stok_min' => 3],
            ['kode' => 'BRG-009', 'nama' => 'Ban Tubeless 17"', 'kategori' => 'Ban', 'supplier' => 'CV Maju Bersama', 'satuan' => 'Pcs', 'harga_beli' => 350000, 'harga_jual' => 450000, 'stok' => 10, 'stok_min' => 2],
            
            // Aki
            ['kode' => 'BRG-010', 'nama' => 'Aki Motor GS 12V', 'kategori' => 'Aki', 'supplier' => 'PT Astra Otoparts Tbk', 'satuan' => 'Pcs', 'harga_beli' => 180000, 'harga_jual' => 250000, 'stok' => 12, 'stok_min' => 3],
            ['kode' => 'BRG-011', 'nama' => 'Aki Motor Yuasa', 'kategori' => 'Aki', 'supplier' => 'CV Federal Motor', 'satuan' => 'Pcs', 'harga_beli' => 200000, 'harga_jual' => 280000, 'stok' => 8, 'stok_min' => 2],
            
            // Rantai
            ['kode' => 'BRG-012', 'nama' => 'Rantai Motor', 'kategori' => 'Rantai', 'supplier' => 'UD Sumber Jaya Motor', 'satuan' => 'Pcs', 'harga_beli' => 120000, 'harga_jual' => 150000, 'stok' => 20, 'stok_min' => 5],
            
            // Lampu
            ['kode' => 'BRG-013', 'nama' => 'Lampu LED Depan', 'kategori' => 'Lampu', 'supplier' => 'PT Indoparts Indonesia', 'satuan' => 'Pcs', 'harga_beli' => 50000, 'harga_jual' => 75000, 'stok' => 40, 'stok_min' => 10],
            ['kode' => 'BRG-014', 'nama' => 'Lampu Sein', 'kategori' => 'Lampu', 'supplier' => 'CV Maju Bersama', 'satuan' => 'Pcs', 'harga_beli' => 15000, 'harga_jual' => 25000, 'stok' => 50, 'stok_min' => 10],
            
            // Velg
            ['kode' => 'BRG-015', 'nama' => 'Velg Racing 14"', 'kategori' => 'Velg', 'supplier' => 'PT Indoparts Indonesia', 'satuan' => 'Set', 'harga_beli' => 500000, 'harga_jual' => 650000, 'stok' => 5, 'stok_min' => 1],
            
            // Knalpot
            ['kode' => 'BRG-016', 'nama' => 'Knalpot Racing', 'kategori' => 'Knalpot', 'supplier' => 'UD Sumber Jaya Motor', 'satuan' => 'Pcs', 'harga_beli' => 300000, 'harga_jual' => 400000, 'stok' => 7, 'stok_min' => 2],
            
            // Jok Motor
            ['kode' => 'BRG-017', 'nama' => 'Jok Motor Kulit', 'kategori' => 'Jok Motor', 'supplier' => 'CV Maju Bersama', 'satuan' => 'Pcs', 'harga_beli' => 150000, 'harga_jual' => 200000, 'stok' => 10, 'stok_min' => 2],
            
            // Spion
            ['kode' => 'BRG-018', 'nama' => 'Spion Kanan/Kiri', 'kategori' => 'Spion', 'supplier' => 'CV Federal Motor', 'satuan' => 'Pcs', 'harga_beli' => 40000, 'harga_jual' => 60000, 'stok' => 30, 'stok_min' => 5],
            
            // Stok Menipis (contoh untuk peringatan)
            ['kode' => 'BRG-019', 'nama' => 'Filter Udara', 'kategori' => 'Filter Udara', 'supplier' => 'PT Astra Otoparts Tbk', 'satuan' => 'Pcs', 'harga_beli' => 35000, 'harga_jual' => 50000, 'stok' => 2, 'stok_min' => 5],
            ['kode' => 'BRG-020', 'nama' => 'Handle Rem', 'kategori' => 'Handle Rem', 'supplier' => 'CV Federal Motor', 'satuan' => 'Pcs', 'harga_beli' => 30000, 'harga_jual' => 45000, 'stok' => 3, 'stok_min' => 5],
        ];

        foreach ($barangList as $b) {
            $kategori = Kategori::where('nama_kategori', $b['kategori'])->first();
            $supplier = Supplier::where('nama_supplier', $b['supplier'])->first();
            
            Barang::create([
                'kode_barang' => $b['kode'],
                'nama_barang' => $b['nama'],
                'id_kategori' => $kategori->id,
                'id_supplier' => $supplier->id,
                'satuan' => $b['satuan'],
                'harga_beli' => $b['harga_beli'],
                'harga_jual' => $b['harga_jual'],
                'stok' => $b['stok'],
                'stok_minimum' => $b['stok_min'],
                'deskripsi' => 'Data awal ' . $b['nama']
            ]);
        }

        // ==================== 5. DATA BARANG MASUK (Contoh) ====================
        $adminUser = User::where('username', 'admin')->first();
        
        BarangMasuk::create([
            'id_barang' => 1,
            'tanggal_masuk' => '2026-06-01',
            'jumlah' => 20,
            'keterangan' => 'Pembelian awal',
            'id_user' => $adminUser->id
        ]);

        BarangMasuk::create([
            'id_barang' => 4,
            'tanggal_masuk' => '2026-06-05',
            'jumlah' => 50,
            'keterangan' => 'Stok tambahan',
            'id_user' => $adminUser->id
        ]);

        BarangMasuk::create([
            'id_barang' => 8,
            'tanggal_masuk' => '2026-06-10',
            'jumlah' => 10,
            'keterangan' => 'Pembelian dari supplier',
            'id_user' => $adminUser->id
        ]);

        // ==================== 6. DATA BARANG KELUAR (Contoh) ====================
        BarangKeluar::create([
            'id_barang' => 1,
            'tanggal_keluar' => '2026-06-02',
            'jumlah' => 5,
            'keterangan' => 'Penjualan',
            'id_user' => $adminUser->id
        ]);

        BarangKeluar::create([
            'id_barang' => 1,
            'tanggal_keluar' => '2026-06-08',
            'jumlah' => 3,
            'keterangan' => 'Servis pelanggan',
            'id_user' => $adminUser->id
        ]);

        BarangKeluar::create([
            'id_barang' => 4,
            'tanggal_keluar' => '2026-06-12',
            'jumlah' => 10,
            'keterangan' => 'Penjualan',
            'id_user' => $adminUser->id
        ]);

        BarangKeluar::create([
            'id_barang' => 6,
            'tanggal_keluar' => '2026-06-15',
            'jumlah' => 2,
            'keterangan' => 'Servis motor',
            'id_user' => $adminUser->id
        ]);
    }
}