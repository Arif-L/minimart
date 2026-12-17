<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalSku = Schema::hasTable('barang')
            ? DB::table('barang')->count()
            : 0;

        $jumlahKategori = Schema::hasTable('kategori')
            ? DB::table('kategori')->count()
            : 0;

        $daftarStokMenipis = collect();
        $stokKritisCount = 0;

        if (Schema::hasTable('barang')) {
            $daftarStokMenipis = DB::table('barang')
                ->where('stok', '<', 10)
                ->orderBy('stok', 'asc')
                ->get();

            $stokKritisCount = $daftarStokMenipis->count();
        }

        // Ambil transaksi dari session
        $riwayatTransaksi = collect(
            session('riwayat_transaksi', [])
        )
        ->sortByDesc('waktu')
        ->take(10)
        ->values();

        $totalTransaksi = count(
            session('riwayat_transaksi', [])
        );

        $penjualanHariIni = collect(
            session('riwayat_transaksi', [])
        )->filter(function ($trx) {
            return isset($trx['waktu'])
                && str_contains(
                    $trx['waktu'],
                    now()->format('Y-m-d')
                );
        })->sum('total');

        return view('admin.pages.index', compact(
            'totalSku',
            'jumlahKategori',
            'stokKritisCount',
            'daftarStokMenipis',
            'riwayatTransaksi',
            'totalTransaksi',
            'penjualanHariIni'
        ));
    }
}
