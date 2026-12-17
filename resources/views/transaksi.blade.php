@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi POS')

@section('content')

<div class="card card-formal">

    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">

        <div>
            <h6 class="mb-0 fw-bold text-dark">
                <i class="bi bi-receipt-cutoff me-2 text-primary"></i>
                Daftar Riwayat Transaksi
            </h6>

            <small class="text-muted">
                Seluruh transaksi kasir yang tersimpan di database.
            </small>
        </div>

        <a href="{{ url('/kasir') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-cart-plus me-1"></i>
            Transaksi Baru
        </a>

    </div>

    <div class="card-body">

        {{-- PESAN BERHASIL --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- PESAN GAGAL --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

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

                        @if(auth()->user()->role === 'admin')
                            <th class="text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($riwayatTransaksi as $trx)

                        <tr>
                            <td class="fw-semibold text-dark">
                                {{ $trx['kode'] }}
                            </td>

                            <td>{{ $trx['waktu'] }}</td>

                            <td>{{ $trx['kasir'] }}</td>

                            <td>{{ $trx['item'] ?: '-' }}</td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $trx['metode'] }}
                                </span>
                            </td>

                            <td class="text-end fw-semibold">
                                Rp {{ number_format($trx['total'], 0, ',', '.') }}
                            </td>

                            <td class="text-end">
                                Rp {{ number_format($trx['bayar'], 0, ',', '.') }}
                            </td>

                            <td class="text-end text-success fw-semibold">
                                Rp {{ number_format($trx['kembalian'], 0, ',', '.') }}
                            </td>

                            <td class="text-center">
                                <span class="badge bg-success">
                                    {{ $trx['status'] }}
                                </span>
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td class="text-center">

                                    <form
                                        action="{{ route('transaksi.destroy', $trx['id']) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus transaksi {{ $trx['kode'] }}? Stok barang akan dikembalikan dan data transaksi dihapus permanen.')"
                                        class="d-inline"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash me-1"></i>
                                            Hapus
                                        </button>

                                    </form>

                                </td>
                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="{{ auth()->user()->role === 'admin' ? 10 : 9 }}"
                                class="text-center text-muted py-4"
                            >
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                                Belum ada transaksi yang tercatat.
                                Silakan proses transaksi melalui menu Kasir.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection
