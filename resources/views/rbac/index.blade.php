@extends('layouts.app')

@section('title', 'Role & Hak Akses RBAC')
@section('page-title', 'Pengelolaan Role & Hak Akses (RBAC)')

@section('content')
<div class="row g-4">
    <!-- Ringkasan 3 Role -->
    <div class="col-md-4">
        <div class="card card-formal p-3 border-top border-4 border-danger h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0 text-dark">Role: Admin</h6>
                <span class="badge bg-danger">Full Access</span>
            </div>
            <p class="small text-muted mb-2">Mengelola seluruh sistem ViaMart termasuk pengguna, RBAC, master data, dan laporan transaksi.</p>
            <small class="fw-semibold text-dark">Pengguna aktif: 1 akun</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-formal p-3 border-top border-4 border-primary h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0 text-dark">Role: Kasir</h6>
                <span class="badge bg-primary">POS Access</span>
            </div>
            <p class="small text-muted mb-2">Fokus melayani transaksi penjualan di kasir (POS) dan melihat riwayat transaksi toko.</p>
            <small class="fw-semibold text-dark">Pengguna aktif: 2 akun</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-formal p-3 border-top border-4 border-warning h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0 text-dark">Role: Gudang</h6>
                <span class="badge bg-warning text-dark">Inventory Access</span>
            </div>
            <p class="small text-muted mb-2">Mengelola stok barang, kategori, supplier, serta pencatatan barang masuk/pembelian.</p>
            <small class="fw-semibold text-dark">Pengguna aktif: 1 akun</small>
        </div>
    </div>

    <!-- Matriks Hak Akses -->
    <div class="col-12">
        <div class="card card-formal">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold"><i class="bi bi-shield-lock-fill me-2 text-primary"></i>Matriks Hak Akses per Role</h6>
                    <small class="text-muted">Atur izin modul dan aksi CRUD untuk setiap role di ViaMart</small>
                </div>
            </div>
            <form action="#" method="POST">
                @csrf
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle small mb-0">
                            <thead class="table-light text-uppercase">
                                <tr>
                                    <th>Modul / Fitur</th>
                                    <th class="text-center" width="140">Admin</th>
                                    <th class="text-center" width="140">Kasir</th>
                                    <th class="text-center" width="140">Gudang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Dashboard Operasional</td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" checked disabled></td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" checked></td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" checked></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Kasir (Point of Sale) & Transaksi</td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" checked disabled></td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" checked></td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input"></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">CRUD Data Barang, Kategori & Supplier</td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" checked disabled></td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input"></td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" checked></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Manajemen Pengguna & RBAC</td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input" checked disabled></td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input"></td>
                                    <td class="text-center"><input type="checkbox" class="form-check-input"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-end">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Hak Akses
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection