@php
    $totalSku = 0;
    $jumlahKategori = 0;
    $stokKritisCount = 0;
    $daftarStokMenipis = collect();

    if (\Illuminate\Support\Facades\Schema::hasTable('barang')) {

        $bCols = \Illuminate\Support\Facades\Schema::getColumnListing('barang');

        $idCol = in_array('id_barang', $bCols)
            ? 'id_barang'
            : (in_array('id', $bCols) ? 'id' : ($bCols[0] ?? 'id'));

        $nameCol = in_array('nama_barang', $bCols)
            ? 'nama_barang'
            : (in_array('nama', $bCols) ? 'nama' : 'nama_barang');

        $stokCol = in_array('stok', $bCols) ? 'stok' : null;

        $skuCol = in_array('sku', $bCols)
            ? 'sku'
            : (in_array('kode_barang', $bCols)
                ? 'kode_barang'
                : (in_array('barcode', $bCols) ? 'barcode' : null));

        $rowsBarang = \Illuminate\Support\Facades\DB::table('barang')
            ->when($stokCol, fn($q) => $q->orderBy($stokCol, 'asc'))
            ->orderBy($idCol, 'asc')
            ->get();

        $totalSku = $rowsBarang->count();

        if ($stokCol) {

            $kritisRows = $rowsBarang->filter(function ($r) use ($stokCol) {
                $arr = (array) $r;
                return (int) ($arr[$stokCol] ?? 0) < 10;
            });

            $stokKritisCount = $kritisRows->count();

            $daftarStokMenipis = $kritisRows->map(function ($r) use (
                $idCol,
                $nameCol,
                $stokCol,
                $skuCol
            ) {
                $arr = (array) $r;

                $idVal = $arr[$idCol] ?? 0;
                $skuVal = $skuCol ? ($arr[$skuCol] ?? '') : '';

                return (object) [
                    'nama' => $arr[$nameCol] ?? '-',
                    'sku' => $skuVal !== ''
                        ? $skuVal
                        : ('BRG-' . str_pad((string) $idVal, 4, '0', STR_PAD_LEFT)),
                    'stok' => (int) ($arr[$stokCol] ?? 0),
                ];
            })->values();
        }
    }

    if (\Illuminate\Support\Facades\Schema::hasTable('kategori')) {
        $jumlahKategori = \Illuminate\Support\Facades\DB::table('kategori')->count();
    }
@endphp

@extends('layouts.app')

@section('title', 'Dashboard Utama')
@section('page-title', 'Dashboard Operasional Toko')

@section('content')

<!-- KARTU RINGKASAN -->
<div class="row g-3 mb-4">

    <!-- PENJUALAN HARI INI -->
    <div class="col-md-3">
        <div class="card card-formal p-3 border-start border-4 border-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-medium">Penjualan Hari Ini</small>
                    <h4 class="fw-bold mb-0 mt-1 text-dark">
                        Rp {{ number_format($penjualanHariIni ?? 0, 0, ',', '.') }}
                    </h4>
                </div>

                <div class="bg-primary bg-opacity-10 p-3 rounded text-primary">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
            </div>

            <small class="text-muted mt-2 d-block">
                Total penjualan hari ini
            </small>
        </div>
    </div>

    <!-- TOTAL TRANSAKSI -->
    <div class="col-md-3">
        <div class="card card-formal p-3 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-medium">Total Struk / Transaksi</small>
                    <h4 class="fw-bold mb-0 mt-1 text-dark">
                        {{ number_format($totalTransaksi ?? 0, 0, ',', '.') }} Struk
                    </h4>
                </div>

                <div class="bg-success bg-opacity-10 p-3 rounded text-success">
                    <i class="bi bi-receipt-cutoff fs-4"></i>
                </div>
            </div>

            <small class="text-muted mt-2 d-block">
                Seluruh transaksi tersimpan
            </small>
        </div>
    </div>

    <!-- TOTAL SKU -->
    <div class="col-md-3">
        <div class="card card-formal p-3 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-medium">Total SKU Produk</small>
                    <h4 class="fw-bold mb-0 mt-1 text-dark">
                        {{ number_format($totalSku, 0, ',', '.') }} Item
                    </h4>
                </div>

                <div class="bg-warning bg-opacity-10 p-3 rounded text-warning">
                    <i class="bi bi-upc-scan fs-4"></i>
                </div>
            </div>

            <small class="text-muted mt-2 d-block">
                {{ $jumlahKategori }} Kategori aktif
            </small>
        </div>
    </div>

    <!-- STOK KRITIS -->
    <div class="col-md-3">
        <div class="card card-formal p-3 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-medium">Peringatan Stok Kritis</small>
                    <h4 class="fw-bold mb-0 mt-1 text-danger">
                        {{ $stokKritisCount }} Produk
                    </h4>
                </div>

                <div class="bg-danger bg-opacity-10 p-3 rounded text-danger">
                    <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                </div>
            </div>

            <small class="text-danger mt-2 d-block">
                {{ $stokKritisCount > 0 ? 'Perlu segera restock supplier' : 'Semua stok aman (>= 10 pcs)' }}
            </small>
        </div>
    </div>

</div>

<!-- TABEL MONITORING -->
<div class="row g-4">

    <!-- TRANSAKSI TERAKHIR -->
    <div class="col-lg-8">
        <div class="card card-formal">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Transaksi Kasir Terakhir</h6>

                <a href="{{ url('/transaksi') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light small text-uppercase">
                        <tr>
                            <th>No. Invoice</th>
                            <th>Waktu</th>
                            <th>Kasir</th>
                            <th>Metode</th>
                            <th class="text-end">Total Bayar</th>
                        </tr>
                    </thead>

                    <tbody class="small">

                        @forelse($riwayatTransaksi as $trx)
                            <tr>
                                <td class="fw-semibold text-primary">
                                    {{ $trx['kode'] }}
                                </td>

                                <td>{{ $trx['waktu'] }}</td>

                                <td>{{ $trx['kasir'] }}</td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $trx['metode'] }}
                                    </span>
                                </td>

                                <td class="text-end fw-bold">
                                    Rp {{ number_format($trx['total'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada transaksi yang tercatat.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- PERINGATAN STOK MENIPIS -->
    <div class="col-lg-4">
        <div class="card card-formal">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-danger">
                    <i class="bi bi-bell-fill me-1"></i>
                    Stok Menipis (kurang dari 10 pcs)
                </h6>

                <a href="{{ url('/barang') }}" class="btn btn-sm btn-outline-danger">
                    Kelola
                </a>
            </div>

            <ul class="list-group list-group-flush small">

                @forelse($daftarStokMenipis as $item)

                    @php
                        $badgeStok = $item->stok <= 6
                            ? 'bg-danger'
                            : 'bg-warning text-dark';
                    @endphp

                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">

                        <div>
                            <div class="fw-semibold">
                                {{ $item->nama }}
                            </div>

                            <small class="text-muted">
                                SKU: {{ $item->sku }}
                            </small>
                        </div>

                        <span class="badge {{ $badgeStok }} rounded-pill">
                            Sisa {{ $item->stok }}
                        </span>

                    </li>

                @empty
                    <li class="list-group-item text-center text-muted py-4">
                        Tidak ada barang dengan stok kurang dari 10 pcs.
                    </li>
                @endforelse

            </ul>
        </div>
    </div>

</div>

@endsection
