<?php

use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\MasterDataController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // =====================================================
    // DASHBOARD
    // =====================================================

    Route::get('/dashboard', function () {

        $riwayatTransaksi = collect();
        $totalTransaksi = 0;
        $penjualanHariIni = 0;

        if (
            Schema::hasTable('penjualan') &&
            Schema::hasTable('karyawan')
        ) {

            $query = DB::table('penjualan')
                ->leftJoin(
                    'karyawan',
                    'penjualan.id_karyawan',
                    '=',
                    'karyawan.id_karyawan'
                );

            $adaIdUser = Schema::hasColumn('penjualan', 'id_user');

            if ($adaIdUser) {
                $query->leftJoin(
                    'users',
                    'penjualan.id_user',
                    '=',
                    'users.id'
                );
            }

            $select = [
                'penjualan.id_penjualan',
                'penjualan.tanggal',
                'penjualan.total',
                'penjualan.metode_bayar',
                'karyawan.nama_karyawan',
            ];

            if ($adaIdUser) {
                $select[] = 'users.name as nama_akun';
            }

            $riwayatTransaksi = $query
                ->select($select)
                ->orderByDesc('penjualan.id_penjualan')
                ->limit(5)
                ->get()
                ->map(function ($trx) {

                    return [
                        'kode' => 'TRX-' . str_pad(
                            $trx->id_penjualan,
                            6,
                            '0',
                            STR_PAD_LEFT
                        ),

                        'waktu' => \Carbon\Carbon::parse($trx->tanggal)
                            ->format('d/m/Y H:i:s'),

                        'kasir' => $trx->nama_akun
                            ?? $trx->nama_karyawan
                            ?? '-',

                        'metode' => $trx->metode_bayar ?? 'Tunai',
                        'total' => $trx->total,
                    ];
                });

            $totalTransaksi = DB::table('penjualan')->count();

            $penjualanHariIni = DB::table('penjualan')
                ->whereDate('tanggal', today())
                ->sum('total');
        }

        return view('dashboard.index', compact(
            'riwayatTransaksi',
            'totalTransaksi',
            'penjualanHariIni'
        ));
    });


    // =====================================================
    // ADMIN DAN GUDANG: BARANG
    // =====================================================

    Route::middleware('role:admin,gudang')->group(function () {

        Route::get('/barang', [BarangController::class, 'index']);
        Route::post('/barang', [BarangController::class, 'store']);
        Route::put('/barang/{id}', [BarangController::class, 'update']);
        Route::delete('/barang/{id}', [BarangController::class, 'destroy']);

    });


    // =====================================================
    // ADMIN DAN KASIR: POS DAN RIWAYAT TRANSAKSI
    // =====================================================

    Route::middleware('role:admin,kasir')->group(function () {

        // HALAMAN KASIR
        Route::get('/kasir', function () {

            $barangsKasir = collect();

            if (Schema::hasTable('barang')) {

                $cols = Schema::getColumnListing('barang');

                $idCol = in_array('id_barang', $cols)
                    ? 'id_barang'
                    : 'id';

                $nameCol = in_array('nama_barang', $cols)
                    ? 'nama_barang'
                    : 'nama';

                $satCol = in_array('satuan', $cols)
                    ? 'satuan'
                    : null;

                $priceCol = in_array('harga_jual', $cols)
                    ? 'harga_jual'
                    : 'harga';

                $stockCol = in_array('stok', $cols)
                    ? 'stok'
                    : null;

                $rows = DB::table('barang')
                    ->orderBy($idCol)
                    ->get();

                $barangsKasir = $rows->map(function ($r) use (
                    $idCol,
                    $nameCol,
                    $satCol,
                    $priceCol,
                    $stockCol
                ) {

                    $arr = (array) $r;

                    return (object) [
                        'id' => $arr[$idCol] ?? 0,
                        'nama' => $arr[$nameCol] ?? '-',
                        'satuan' => $satCol
                            ? strtoupper((string) ($arr[$satCol] ?? 'PCS'))
                            : 'PCS',
                        'harga' => (int) round(
                            (float) ($arr[$priceCol] ?? 0)
                        ),
                        'stok' => $stockCol
                            ? (int) ($arr[$stockCol] ?? 0)
                            : 0,
                    ];
                });
            }

            return view('kasir.index', compact('barangsKasir'));
        });


        // =================================================
        // PROSES PENYIMPANAN TRANSAKSI POS
        // =================================================

        Route::post('/kasir', function (Request $request) {

            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.id_barang' => 'required|integer',
                'items.*.jumlah' => 'required|integer|min:1',
                'bayar' => 'required|integer|min:0',
                'metode_bayar' => 'required|in:Tunai,QRIS,Debit',
            ]);

            // Ambil akun yang sedang login
            $user = auth()->user();

            // Pastikan kolom id_user tersedia
            if (!Schema::hasColumn('penjualan', 'id_user')) {
                return back()->withErrors([
                    'transaksi' => 'Kolom id_user belum tersedia pada tabel penjualan.'
                ])->withInput();
            }

            // Ambil data karyawan dari akun login
            $karyawan = DB::table('karyawan')
                ->where('id_karyawan', $user->id_karyawan)
                ->first();

            if (!$karyawan) {
                return back()->withErrors([
                    'kasir' => 'Akun belum terhubung dengan data karyawan. Hubungi administrator.'
                ])->withInput();
            }

            // ID akun login
            $userId = $user->id;

            try {

                $idPenjualan = DB::transaction(function () use (
                    $validated,
                    $karyawan,
                    $userId
                ) {

                    $total = 0;
                    $detailItems = [];

                    // VALIDASI BARANG DAN STOK
                    foreach ($validated['items'] as $item) {

                        $barang = DB::table('barang')
                            ->where('id_barang', $item['id_barang'])
                            ->lockForUpdate()
                            ->first();

                        if (!$barang) {
                            throw new \RuntimeException(
                                'Barang tidak ditemukan.'
                            );
                        }

                        $jumlah = (int) $item['jumlah'];
                        $harga = (int) $barang->harga_jual;
                        $stok = (int) $barang->stok;

                        if ($stok < $jumlah) {
                            throw new \RuntimeException(
                                'Stok ' . $barang->nama_barang .
                                ' tidak mencukupi. Stok tersedia: ' . $stok
                            );
                        }

                        $subtotal = $jumlah * $harga;
                        $total += $subtotal;

                        $detailItems[] = [
                            'id_barang' => $barang->id_barang,
                            'jumlah' => $jumlah,
                            'harga' => $harga,
                            'subtotal' => $subtotal,
                        ];
                    }

                    // VALIDASI PEMBAYARAN
                    $bayar = (int) $validated['bayar'];

                    if ($bayar < $total) {
                        throw new \RuntimeException(
                            'Uang pembayaran kurang dari total tagihan.'
                        );
                    }

                    $kembalian = $bayar - $total;

                    // SIMPAN TRANSAKSI UTAMA
                    $idPenjualan = DB::table('penjualan')->insertGetId([

                        'tanggal' => now(),

                        'id_pelanggan' => null,

                        'id_karyawan' => $karyawan->id_karyawan,

                        // ID USER YANG MELAKUKAN TRANSAKSI
                        'id_user' => $userId,

                        'total' => $total,

                        'bayar' => $bayar,

                        'kembalian' => $kembalian,

                        'metode_bayar' => $validated['metode_bayar'],

                    ]);

                    // SIMPAN DETAIL TRANSAKSI DAN KURANGI STOK
                    foreach ($detailItems as $detail) {

                        DB::table('detail_penjualan')->insert([
                            'id_penjualan' => $idPenjualan,
                            'id_barang' => $detail['id_barang'],
                            'jumlah' => $detail['jumlah'],
                            'harga' => $detail['harga'],
                            'subtotal' => $detail['subtotal'],
                        ]);

                        DB::table('barang')
                            ->where('id_barang', $detail['id_barang'])
                            ->decrement('stok', $detail['jumlah']);
                    }

                    return $idPenjualan;
                });

                return redirect('/kasir')->with(
                    'success',
                    'Transaksi berhasil disimpan! Nomor transaksi: TRX-' .
                    str_pad($idPenjualan, 6, '0', STR_PAD_LEFT)
                );

            } catch (\Throwable $e) {

                report($e);

                return back()->withErrors([
                    'transaksi' => $e instanceof \RuntimeException
                        ? $e->getMessage()
                        : 'Transaksi gagal disimpan. Silakan periksa struktur tabel database.'
                ])->withInput();
            }
        });


        // =================================================
        // RIWAYAT TRANSAKSI
        // =================================================

        Route::get('/transaksi', function () {

            $adaIdUser = Schema::hasColumn('penjualan', 'id_user');

            $query = DB::table('penjualan')
                ->leftJoin(
                    'karyawan',
                    'penjualan.id_karyawan',
                    '=',
                    'karyawan.id_karyawan'
                );

            if ($adaIdUser) {
                $query->leftJoin(
                    'users',
                    'penjualan.id_user',
                    '=',
                    'users.id'
                );
            }

            $select = [
                'penjualan.*',
                'karyawan.nama_karyawan',
            ];

            if ($adaIdUser) {
                $select[] = 'users.name as nama_akun';
            }

            $riwayatTransaksi = $query
                ->select($select)
                ->orderByDesc('penjualan.id_penjualan')
                ->get()
                ->map(function ($trx) {

                    $detail = DB::table('detail_penjualan')
                        ->join(
                            'barang',
                            'detail_penjualan.id_barang',
                            '=',
                            'barang.id_barang'
                        )
                        ->where(
                            'detail_penjualan.id_penjualan',
                            $trx->id_penjualan
                        )
                        ->select(
                            'barang.nama_barang',
                            'detail_penjualan.jumlah'
                        )
                        ->get();

                    return [

                        'id' => $trx->id_penjualan,

                        'kode' => 'TRX-' . str_pad(
                            $trx->id_penjualan,
                            6,
                            '0',
                            STR_PAD_LEFT
                        ),

                        'waktu' => \Carbon\Carbon::parse($trx->tanggal)
                            ->format('d/m/Y H:i:s'),

                        // UTAMAKAN NAMA AKUN LOGIN
                        'kasir' => $trx->nama_akun
                            ?? $trx->nama_karyawan
                            ?? '-',

                        'item' => $detail->map(function ($d) {
                            return $d->nama_barang . ' (' . $d->jumlah . 'x)';
                        })->implode(', '),

                        'metode' => $trx->metode_bayar ?? 'Tunai',

                        'total' => $trx->total,

                        'bayar' => $trx->bayar,

                        'kembalian' => $trx->kembalian,

                        'status' => 'Berhasil',
                    ];
                });

            return view('transaksi', compact('riwayatTransaksi'));
        });


        // ALIAS RIWAYAT TRANSAKSI
        Route::get('/riwayat-transaksi', function () {
            return redirect('/transaksi');
        });

    });


    // =====================================================
    // KHUSUS ADMIN
    // =====================================================

    Route::middleware('role:admin')->group(function () {

        // HAPUS RIWAYAT TRANSAKSI
        Route::delete('/transaksi/{id}', function ($id) {

            try {

                DB::transaction(function () use ($id) {

                    // CARI TRANSAKSI
                    $penjualan = DB::table('penjualan')
                        ->where('id_penjualan', $id)
                        ->lockForUpdate()
                        ->first();

                    if (!$penjualan) {
                        throw new \RuntimeException(
                            'Transaksi tidak ditemukan.'
                        );
                    }

                    // AMBIL DETAIL TRANSAKSI
                    $details = DB::table('detail_penjualan')
                        ->where('id_penjualan', $id)
                        ->get();

                    // KEMBALIKAN STOK BARANG
                    foreach ($details as $detail) {

                        DB::table('barang')
                            ->where('id_barang', $detail->id_barang)
                            ->increment('stok', $detail->jumlah);
                    }

                    // HAPUS DETAIL
                    DB::table('detail_penjualan')
                        ->where('id_penjualan', $id)
                        ->delete();

                    // HAPUS TRANSAKSI
                    DB::table('penjualan')
                        ->where('id_penjualan', $id)
                        ->delete();
                });

                return redirect('/transaksi')->with(
                    'success',
                    'Riwayat transaksi berhasil dihapus dan stok barang telah dikembalikan.'
                );

            } catch (\Throwable $e) {

                report($e);

                return redirect('/transaksi')->with(
                    'error',
                    'Riwayat transaksi gagal dihapus. ' .
                    ($e instanceof \RuntimeException
                        ? $e->getMessage()
                        : 'Periksa relasi tabel database.')
                );
            }

        })->name('transaksi.destroy');


        // KATEGORI
        Route::get('/kategori', [MasterDataController::class, 'indexKategori']);
        Route::post('/kategori', [MasterDataController::class, 'storeKategori']);
        Route::put('/kategori/{id}', [MasterDataController::class, 'updateKategori']);
        Route::delete('/kategori/{id}', [MasterDataController::class, 'destroyKategori']);


        // SUPPLIER
        Route::get('/supplier', [MasterDataController::class, 'indexSupplier']);
        Route::post('/supplier', [MasterDataController::class, 'storeSupplier']);
        Route::put('/supplier/{id}', [MasterDataController::class, 'updateSupplier']);
        Route::delete('/supplier/{id}', [MasterDataController::class, 'destroySupplier']);


        // PENGGUNA
        Route::get('/pengguna', function () {
            return view('pengguna.index');
        });

        Route::get('/users', function () {
            return view('pengguna.index');
        });


        // RBAC
        Route::get('/rbac', function () {
            return view('rbac.index');
        });

    });

});
