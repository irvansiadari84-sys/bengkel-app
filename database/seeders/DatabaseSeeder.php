<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== 1. USERS ====================
        DB::table('users')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'nama' => 'Administrator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'owner',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
                'nama' => 'Mardianto Siadari',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ==================== 2. KATEGORI ====================
        $kategori = [
            'Oli Mesin', 'Oli Gardan', 'Busi', 'Kampas Rem', 'Ban',
            'Aki', 'Rantai', 'Lampu', 'Kabel', 'Velg',
            'Knalpot', 'Jok Motor', 'Spion', 'Handle Rem', 'Filter Udara'
        ];
        foreach ($kategori as $kat) {
            DB::table('kategori')->insert([
                'nama_kategori' => $kat,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==================== 3. SUPPLIER ====================
        DB::table('supplier')->insert([
            ['kode_supplier' => 'SUP-001', 'nama_supplier' => 'PT Astra Otoparts', 'alamat' => 'Jakarta', 'telepon' => '021-5551234', 'created_at' => now(), 'updated_at' => now()],
            ['kode_supplier' => 'SUP-002', 'nama_supplier' => 'CV Federal Motor', 'alamat' => 'Surabaya', 'telepon' => '031-5555678', 'created_at' => now(), 'updated_at' => now()],
            ['kode_supplier' => 'SUP-003', 'nama_supplier' => 'UD Sumber Jaya', 'alamat' => 'Medan', 'telepon' => '061-5554321', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ==================== 4. BARANG ====================
        DB::table('barang')->insert([
            ['kode_barang' => 'BRG-001', 'nama_barang' => 'Oli Mesin Castrol 1L', 'id_kategori' => 1, 'id_supplier' => 1, 'satuan' => 'Botol', 'harga_beli' => 45000, 'harga_jual' => 55000, 'stok' => 50, 'stok_minimum' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['kode_barang' => 'BRG-002', 'nama_barang' => 'Busi NGK', 'id_kategori' => 3, 'id_supplier' => 2, 'satuan' => 'Pcs', 'harga_beli' => 20000, 'harga_jual' => 30000, 'stok' => 100, 'stok_minimum' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['kode_barang' => 'BRG-003', 'nama_barang' => 'Kampas Rem Depan', 'id_kategori' => 4, 'id_supplier' => 2, 'satuan' => 'Set', 'harga_beli' => 75000, 'harga_jual' => 95000, 'stok' => 25, 'stok_minimum' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['kode_barang' => 'BRG-004', 'nama_barang' => 'Ban Tubeless 14"', 'id_kategori' => 5, 'id_supplier' => 1, 'satuan' => 'Pcs', 'harga_beli' => 250000, 'harga_jual' => 320000, 'stok' => 15, 'stok_minimum' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_barang' => 'BRG-005', 'nama_barang' => 'Aki Motor GS', 'id_kategori' => 6, 'id_supplier' => 3, 'satuan' => 'Pcs', 'harga_beli' => 180000, 'harga_jual' => 250000, 'stok' => 8, 'stok_minimum' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ==================== 5. BARANG MASUK ====================
        DB::table('barang_masuk')->insert([
            ['id_barang' => 1, 'tanggal_masuk' => '2026-06-01', 'jumlah' => 20, 'id_user' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_barang' => 2, 'tanggal_masuk' => '2026-06-05', 'jumlah' => 50, 'id_user' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_barang' => 3, 'tanggal_masuk' => '2026-06-10', 'jumlah' => 10, 'id_user' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ==================== 6. BARANG KELUAR ====================
        DB::table('barang_keluar')->insert([
            ['id_barang' => 1, 'tanggal_keluar' => '2026-06-02', 'jumlah' => 5, 'id_user' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_barang' => 1, 'tanggal_keluar' => '2026-06-08', 'jumlah' => 3, 'id_user' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_barang' => 2, 'tanggal_keluar' => '2026-06-12', 'jumlah' => 10, 'id_user' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ==================== 7. STOCK OPNAME ====================
        DB::table('stock_opname')->insert([
            [
                'id_barang' => 1,
                'stok_sistem' => 50,
                'stok_fisik' => 48,
                'selisih' => -2,
                'tanggal_opname' => '2026-06-15',
                'keterangan' => 'Ada 2 barang rusak',
                'id_user' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_barang' => 2,
                'stok_sistem' => 100,
                'stok_fisik' => 100,
                'selisih' => 0,
                'tanggal_opname' => '2026-06-15',
                'keterangan' => 'Stok sesuai',
                'id_user' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ==================== 8. AKTIVITAS ====================
        DB::table('aktivitas')->insert([
            [
                'id_user' => 1,
                'aktivitas' => 'Login ke sistem',
                'tanggal' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 1,
                'aktivitas' => 'Menambah barang: Oli Mesin Castrol 1L',
                'tanggal' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => 1,
                'aktivitas' => 'Menambah barang masuk: Oli Mesin Castrol 1L sebanyak 20',
                'tanggal' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}