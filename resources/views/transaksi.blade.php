@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi POS')

@section('content')
@php
    $riwayatTransaksi = session('riwayat_transaksi', []);
@endphp

<div class="card card-formal">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>Daftar Riwayat Transaksi</h6>
            <small class="text-muted">Transaksi yang berhasil diproses di Kasir POS otomatis masuk ke daftar ini</small>
        </div>
        <a href="{{ url('/kasir') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-cart-plus me-1"></i> Transaksi Baru
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle small mb-0">
                <thead class="table-light text-uppercase">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Waktu</th>
                        <th>Kasir</th>
                        <th>Detail / Item</th>
                        <th>Metode</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Bayar</th>
                        <th class="text-end">Kembalian</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatTransaksi as $trx)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $trx['kode'] ?? '-' }}</td>
                            <td>{{ $trx['waktu'] ?? '-' }}</td>
                            <td>{{ $trx['kasir'] ?? '-' }}</td>
                            <td>{{ $trx['item'] ?? '-' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $trx['metode'] ?? 'Tunai' }}</span></td>
                            <td class="text-end fw-semibold">Rp {{ number_format((int) ($trx['total'] ?? 0), 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format((int) ($trx['bayar'] ?? 0), 0, ',', '.') }}</td>
                            <td class="text-end text-success fw-semibold">Rp {{ number_format((int) ($trx['kembalian'] ?? 0), 0, ',', '.') }}</td>
                            <td class="text-center"><span class="badge bg-success">{{ $trx['status'] ?? 'Berhasil' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Belum ada transaksi yang tercatat. Silakan proses transaksi di menu <strong>Kasir (Point of Sale)</strong> terlebih dahulu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection