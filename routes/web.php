<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterDataController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    });

    // Akses Admin & Gudang (CRUD Barang)
    Route::middleware('role:admin,gudang')->group(function () {
        Route::get('/barang', [BarangController::class, 'index']);
        Route::post('/barang', [BarangController::class, 'store']);
        Route::put('/barang/{id}', [BarangController::class, 'update']);
        Route::delete('/barang/{id}', [BarangController::class, 'destroy']);
    });

    // Akses Admin & Kasir (POS Kasir & Riwayat Transaksi)
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/kasir', function () {
            return view('kasir.index');
        });

        Route::post('/kasir', function (Request $request) {
            $bayar = (int) ($request->input('bayar') ?? 0);
            $total = (int) ($request->input('total') ?? $request->input('total_belanja') ?? $bayar);
            $metode = $request->input('metode_bayar') ?? 'Tunai';
            $itemRingkasan = $request->input('ringkasan_item') ?? $request->input('items') ?? 'Transaksi POS ViaMart';
            $kembalian = max(0, $bayar - $total);

            $riwayat = session()->get('riwayat_transaksi', []);

            array_unshift($riwayat, [
                'kode' => 'TRX-' . now()->format('Ymd-His') . '-' . rand(10, 99),
                'waktu' => now()->format('d/m/Y H:i:s'),
                'kasir' => auth()->user()->name ?? auth()->user()->nama ?? 'Kasir ViaMart',
                'metode' => $metode,
                'item' => is_array($itemRingkasan) ? json_encode($itemRingkasan) : (string) $itemRingkasan,
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'status' => 'Berhasil',
            ]);

            session()->put('riwayat_transaksi', $riwayat);

            return redirect('/kasir')->with(
                'success',
                "Transaksi ({$metode}) diproses. Uang diterima: Rp " . number_format($bayar, 0, ',', '.') . '.'
            );
        });

        Route::get('/transaksi', function () {
            return view('transaksi');
        });

        Route::get('/riwayat-transaksi', function () {
            return view('transaksi');
        });
    });

    // Khusus Admin (Kategori, Supplier, Pengguna & RBAC)
    Route::middleware('role:admin')->group(function () {
        Route::get('/kategori', function () {
            return view('kategori.index');
        });

        Route::get('/supplier', function () {
            return view('supplier.index');
        });

        Route::get('/pengguna', function () {
            return view('pengguna.index');
        });

        Route::get('/users', function () {
            return view('pengguna.index');
        });

        Route::get('/rbac', function () {
            return view('rbac.index');
        });
    });
});
// Khusus Admin (Kategori, Supplier, Pengguna & RBAC)
    Route::middleware('role:admin')->group(function () {
        Route::get('/kategori', [MasterDataController::class, 'indexKategori']);
        Route::post('/kategori', [MasterDataController::class, 'storeKategori']);
        Route::put('/kategori/{id}', [MasterDataController::class, 'updateKategori']);
        Route::delete('/kategori/{id}', [MasterDataController::class, 'destroyKategori']);

        Route::get('/supplier', [MasterDataController::class, 'indexSupplier']);
        Route::post('/supplier', [MasterDataController::class, 'storeSupplier']);
        Route::put('/supplier/{id}', [MasterDataController::class, 'updateSupplier']);
        Route::delete('/supplier/{id}', [MasterDataController::class, 'destroySupplier']);

        Route::get('/pengguna', function () {
            return view('pengguna.index');
        });

        Route::get('/users', function () {
            return view('pengguna.index');
        });

        Route::get('/rbac', function () {
            return view('rbac.index');
        });
    });