<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MinimarketSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // 1. KATEGORI
        DB::table('kategori')->insertOrIgnore([
            ['id_kategori'=>1, 'nama_kategori'=>'Makanan'],
            ['id_kategori'=>2, 'nama_kategori'=>'Minuman'],
            ['id_kategori'=>3, 'nama_kategori'=>'Kebutuhan Rumah Tangga'],
            ['id_kategori'=>4, 'nama_kategori'=>'Perawatan Tubuh'],
            ['id_kategori'=>5, 'nama_kategori'=>'Alat Tulis'],
        ]);

        // 2. SUPPLIER
        DB::table('supplier')->insertOrIgnore([
            ['id_supplier'=>1, 'nama_supplier'=>'PT Indofood', 'alamat'=>'Jakarta', 'telepon'=>'0211234567'],
            ['id_supplier'=>2, 'nama_supplier'=>'PT Wings Food', 'alamat'=>'Surabaya', 'telepon'=>'0311234567'],
            ['id_supplier'=>3, 'nama_supplier'=>'PT Unilever', 'alamat'=>'Jakarta', 'telepon'=>'0217654321'],
            ['id_supplier'=>4, 'nama_supplier'=>'PT Sumber Alfaria', 'alamat'=>'Tangerang', 'telepon'=>'0219988776'],
            ['id_supplier'=>5, 'nama_supplier'=>'CV Sinar Jaya', 'alamat'=>'Bandung', 'telepon'=>'0221234567'],
        ]);

        // 3. BARANG
        DB::table('barang')->insertOrIgnore([
            ['id_barang'=>1, 'id_kategori'=>1, 'id_supplier'=>1, 'nama_barang'=>'Indomie Goreng', 'satuan'=>'PCS', 'harga_beli'=>2500, 'harga_jual'=>3000, 'stok'=>100],
            ['id_barang'=>2, 'id_kategori'=>1, 'id_supplier'=>1, 'nama_barang'=>'Chitato 68gr', 'satuan'=>'PCS', 'harga_beli'=>8500, 'harga_jual'=>10000, 'stok'=>50],
            ['id_barang'=>3, 'id_kategori'=>1, 'id_supplier'=>2, 'nama_barang'=>'Mie Sedaap', 'satuan'=>'PCS', 'harga_beli'=>2300, 'harga_jual'=>2800, 'stok'=>80],
            ['id_barang'=>4, 'id_kategori'=>2, 'id_supplier'=>2, 'nama_barang'=>'Teh Rio', 'satuan'=>'PCS', 'harga_beli'=>2500, 'harga_jual'=>3500, 'stok'=>60],
            ['id_barang'=>5, 'id_kategori'=>2, 'id_supplier'=>3, 'nama_barang'=>'Aqua 600ml', 'satuan'=>'BOTOL', 'harga_beli'=>2500, 'harga_jual'=>3500, 'stok'=>120],
            ['id_barang'=>6, 'id_kategori'=>2, 'id_supplier'=>3, 'nama_barang'=>'Teh Pucuk', 'satuan'=>'BOTOL', 'harga_beli'=>3000, 'harga_jual'=>4000, 'stok'=>75],
            ['id_barang'=>7, 'id_kategori'=>3, 'id_supplier'=>4, 'nama_barang'=>'Sunlight 700ml', 'satuan'=>'BOTOL', 'harga_beli'=>12000, 'harga_jual'=>15000, 'stok'=>30],
            ['id_barang'=>8, 'id_kategori'=>3, 'id_supplier'=>4, 'nama_barang'=>'Rinso 800gr', 'satuan'=>'PCS', 'harga_beli'=>15000, 'harga_jual'=>18000, 'stok'=>25],
            ['id_barang'=>9, 'id_kategori'=>4, 'id_supplier'=>3, 'nama_barang'=>'Lifebuoy', 'satuan'=>'PCS', 'harga_beli'=>3500, 'harga_jual'=>5000, 'stok'=>40],
            ['id_barang'=>10, 'id_kategori'=>4, 'id_supplier'=>3, 'nama_barang'=>'Pepsodent', 'satuan'=>'PCS', 'harga_beli'=>9000, 'harga_jual'=>12000, 'stok'=>35],
            ['id_barang'=>11, 'id_kategori'=>5, 'id_supplier'=>5, 'nama_barang'=>'Buku Tulis', 'satuan'=>'PCS', 'harga_beli'=>3000, 'harga_jual'=>4500, 'stok'=>50],
            ['id_barang'=>12, 'id_kategori'=>5, 'id_supplier'=>5, 'nama_barang'=>'Pulpen', 'satuan'=>'PCS', 'harga_beli'=>2000, 'harga_jual'=>3000, 'stok'=>100],
        ]);

        // 4. PELANGGAN
        DB::table('pelanggan')->insertOrIgnore([
            ['id_pelanggan'=>1, 'nama_pelanggan'=>'Andi Saputra', 'jenis_kelamin'=>'L', 'alamat'=>'Jakarta', 'telepon'=>'081234567801'],
            ['id_pelanggan'=>2, 'nama_pelanggan'=>'Budi Santoso', 'jenis_kelamin'=>'L', 'alamat'=>'Bekasi', 'telepon'=>'081234567802'],
            ['id_pelanggan'=>3, 'nama_pelanggan'=>'Citra Lestari', 'jenis_kelamin'=>'P', 'alamat'=>'Depok', 'telepon'=>'081234567803'],
            ['id_pelanggan'=>4, 'nama_pelanggan'=>'Dewi Anggraini', 'jenis_kelamin'=>'P', 'alamat'=>'Tangerang', 'telepon'=>'081234567804'],
            ['id_pelanggan'=>5, 'nama_pelanggan'=>'Eko Prasetyo', 'jenis_kelamin'=>'L', 'alamat'=>'Bogor', 'telepon'=>'081234567805'],
            ['id_pelanggan'=>6, 'nama_pelanggan'=>'Fani Amelia', 'jenis_kelamin'=>'P', 'alamat'=>'Jakarta', 'telepon'=>'081234567806'],
        ]);

        // 5. KARYAWAN
        DB::table('karyawan')->insertOrIgnore([
            ['id_karyawan'=>1, 'nama_karyawan'=>'Rizky Ramadhan', 'jenis_kelamin'=>'L', 'alamat'=>'Jakarta', 'telepon'=>'0811111111', 'jabatan'=>'Kasir'],
            ['id_karyawan'=>2, 'nama_karyawan'=>'Siti Aminah', 'jenis_kelamin'=>'P', 'alamat'=>'Bekasi', 'telepon'=>'0822222222', 'jabatan'=>'Admin'],
            ['id_karyawan'=>3, 'nama_karyawan'=>'Agus Setiawan', 'jenis_kelamin'=>'L', 'alamat'=>'Depok', 'telepon'=>'0833333333', 'jabatan'=>'Manager'],
        ]);

        // // 6. PENGGUNA
        // DB::table('pengguna')->insertOrIgnore([
        //     ['id_pengguna'=>1, 'id_karyawan'=>1, 'username'=>'kasir1', 'password'=>'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'level'=>'kasir'],
        //     ['id_pengguna'=>2, 'id_karyawan'=>2, 'username'=>'admin', 'password'=>'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'level'=>'admin'],
        //     ['id_pengguna'=>3, 'id_karyawan'=>3, 'username'=>'manager', 'password'=>'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'level'=>'manager'],
        // ]);

        // 7. PENJUALAN
        DB::table('penjualan')->insertOrIgnore([
            ['id_penjualan'=>1, 'tanggal'=>'2026-12-01 09:15:00', 'id_pelanggan'=>1, 'id_karyawan'=>1, 'total'=>6000, 'bayar'=>10000, 'kembalian'=>4000],
            ['id_penjualan'=>2, 'tanggal'=>'2026-12-01 10:30:00', 'id_pelanggan'=>2, 'id_karyawan'=>1, 'total'=>13500, 'bayar'=>20000, 'kembalian'=>6500],
            ['id_penjualan'=>3, 'tanggal'=>'2026-12-02 11:00:00', 'id_pelanggan'=>3, 'id_karyawan'=>1, 'total'=>15000, 'bayar'=>20000, 'kembalian'=>5000],
            ['id_penjualan'=>4, 'tanggal'=>'2026-12-03 13:20:00', 'id_pelanggan'=>4, 'id_karyawan'=>1, 'total'=>18000, 'bayar'=>20000, 'kembalian'=>2000],
            ['id_penjualan'=>5, 'tanggal'=>'2026-12-04 15:45:00', 'id_pelanggan'=>5, 'id_karyawan'=>1, 'total'=>12000, 'bayar'=>15000, 'kembalian'=>3000],
            ['id_penjualan'=>6, 'tanggal'=>'2026-12-05 16:10:00', 'id_pelanggan'=>6, 'id_karyawan'=>1, 'total'=>22500, 'bayar'=>25000, 'kembalian'=>2500],
        ]);

        // 8. DETAIL PENJUALAN
        DB::table('detail_penjualan')->insertOrIgnore([
            ['id_detail'=>1, 'id_penjualan'=>1, 'id_barang'=>1, 'jumlah'=>2, 'harga'=>3000, 'subtotal'=>6000],
            ['id_detail'=>2, 'id_penjualan'=>2, 'id_barang'=>5, 'jumlah'=>2, 'harga'=>3500, 'subtotal'=>7000],
            ['id_detail'=>3, 'id_penjualan'=>2, 'id_barang'=>4, 'jumlah'=>1, 'harga'=>3500, 'subtotal'=>3500],
            ['id_detail'=>4, 'id_penjualan'=>2, 'id_barang'=>1, 'jumlah'=>1, 'harga'=>3000, 'subtotal'=>3000],
            ['id_detail'=>5, 'id_penjualan'=>3, 'id_barang'=>2, 'jumlah'=>1, 'harga'=>10000, 'subtotal'=>10000],
            ['id_detail'=>6, 'id_penjualan'=>3, 'id_barang'=>1, 'jumlah'=>1, 'harga'=>3000, 'subtotal'=>3000],
            ['id_detail'=>7, 'id_penjualan'=>3, 'id_barang'=>11, 'jumlah'=>1, 'harga'=>4500, 'subtotal'=>4500],
            ['id_detail'=>8, 'id_penjualan'=>4, 'id_barang'=>7, 'jumlah'=>1, 'harga'=>15000, 'subtotal'=>15000],
            ['id_detail'=>9, 'id_penjualan'=>4, 'id_barang'=>1, 'jumlah'=>1, 'harga'=>3000, 'subtotal'=>3000],
            ['id_detail'=>10, 'id_penjualan'=>5, 'id_barang'=>10, 'jumlah'=>1, 'harga'=>12000, 'subtotal'=>12000],
            ['id_detail'=>11, 'id_penjualan'=>6, 'id_barang'=>6, 'jumlah'=>3, 'harga'=>4000, 'subtotal'=>12000],
            ['id_detail'=>12, 'id_penjualan'=>6, 'id_barang'=>9, 'jumlah'=>1, 'harga'=>5000, 'subtotal'=>5000],
            ['id_detail'=>13, 'id_penjualan'=>6, 'id_barang'=>1, 'jumlah'=>1, 'harga'=>3000, 'subtotal'=>3000],
        ]);

        // 9. PEMBELIAN
        DB::table('pembelian')->insertOrIgnore([
            ['id_pembelian'=>1, 'tanggal'=>'2026-12-01 08:00:00', 'id_supplier'=>1, 'id_karyawan'=>2, 'total'=>250000],
            ['id_pembelian'=>2, 'tanggal'=>'2026-12-02 08:30:00', 'id_supplier'=>2, 'id_karyawan'=>2, 'total'=>180000],
            ['id_pembelian'=>3, 'tanggal'=>'2026-12-03 09:00:00', 'id_supplier'=>3, 'id_karyawan'=>2, 'total'=>300000],
            ['id_pembelian'=>4, 'tanggal'=>'2026-12-04 09:30:00', 'id_supplier'=>4, 'id_karyawan'=>2, 'total'=>150000],
            ['id_pembelian'=>5, 'tanggal'=>'2026-12-05 10:00:00', 'id_supplier'=>5, 'id_karyawan'=>2, 'total'=>100000],
        ]);

        // 10. DETAIL PEMBELIAN
        DB::table('detail_pembelian')->insertOrIgnore([
            ['id_detail_pembelian'=>1, 'id_pembelian'=>1, 'id_barang'=>1, 'jumlah'=>100, 'harga'=>2500, 'subtotal'=>250000],
            ['id_detail_pembelian'=>2, 'id_pembelian'=>2, 'id_barang'=>3, 'jumlah'=>60, 'harga'=>2300, 'subtotal'=>138000],
            ['id_detail_pembelian'=>3, 'id_pembelian'=>2, 'id_barang'=>4, 'jumlah'=>12, 'harga'=>2500, 'subtotal'=>30000],
            ['id_detail_pembelian'=>4, 'id_pembelian'=>2, 'id_barang'=>5, 'jumlah'=>5, 'harga'=>2400, 'subtotal'=>12000],
            ['id_detail_pembelian'=>5, 'id_pembelian'=>3, 'id_barang'=>9, 'jumlah'=>50, 'harga'=>3500, 'subtotal'=>175000],
            ['id_detail_pembelian'=>6, 'id_pembelian'=>3, 'id_barang'=>10, 'jumlah'=>10, 'harga'=>9000, 'subtotal'=>90000],
            ['id_detail_pembelian'=>7, 'id_pembelian'=>3, 'id_barang'=>6, 'jumlah'=>10, 'harga'=>3500, 'subtotal'=>35000],
            ['id_detail_pembelian'=>8, 'id_pembelian'=>4, 'id_barang'=>7, 'jumlah'=>10, 'harga'=>12000, 'subtotal'=>120000],
            ['id_detail_pembelian'=>9, 'id_pembelian'=>4, 'id_barang'=>8, 'jumlah'=>2, 'harga'=>15000, 'subtotal'=>30000],
            ['id_detail_pembelian'=>10, 'id_pembelian'=>5, 'id_barang'=>11, 'jumlah'=>20, 'harga'=>3000, 'subtotal'=>60000],
            ['id_detail_pembelian'=>11, 'id_pembelian'=>5, 'id_barang'=>12, 'jumlah'=>20, 'harga'=>2000, 'subtotal'=>40000],
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
