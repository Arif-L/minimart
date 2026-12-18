@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
@php
    $penggunas = [
        [
            'id' => 1,
            'nama' => 'Administrator ViaMart',
            'username' => 'admin',
            'role' => 'admin',
            'status' => 'Aktif',
            'akses' => 'Akses penuh seluruh modul (Dashboard, Kasir, Transaksi, Barang, Kategori, Supplier, Pengguna, RBAC)',
        ],
        [
            'id' => 2,
            'nama' => 'Kasir Utama',
            'username' => 'kasir',
            'role' => 'kasir',
            'status' => 'Aktif',
            'akses' => 'Dashboard, Kasir (Point of Sale), dan Riwayat Transaksi',
        ],
        [
            'id' => 3,
            'nama' => 'Petugas Gudang',
            'username' => 'gudang',
            'role' => 'gudang',
            'status' => 'Aktif',
            'akses' => 'Dashboard dan Manajemen Data Barang (CRUD Inventaris)',
        ],
        [
            'id' => 4,
            'nama' => 'Silvia Anita Sihombing',
            'username' => 'silvia',
            'role' => 'kasir',
            'status' => 'Aktif',
            'akses' => 'Dashboard dan Manajemen Data Barang (CRUD Inventaris)',
        ],
        [
            'id' => 5,
            'nama' => 'kimy',
            'username' => 'kimy',
            'role' => 'kasir',
            'status' => 'Aktif',
            'akses' => 'Dashboard dan Manajemen Data Barang (CRUD Inventaris)',
        ],
    ];
@endphp

<div class="card card-formal">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-bold text-dark">
                <i class="bi bi-people-fill me-2 text-primary"></i>
                Daftar Pengguna ViaMart
            </h6>
            <small class="text-muted">
                Kelola akun pengguna dan peran akses (admin, kasir, gudang)
            </small>
        </div>

        <a href="{{ url('/rbac') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-shield-lock-fill me-1"></i>
            Lihat Role & Hak Akses
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle small mb-0">
                <thead class="table-light text-uppercase">
                    <tr>
                        <th width="65" class="text-center">ID</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Status</th>
                        <th>Cakupan Hak Akses</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($penggunas as $usr)
                        @php
                            $badgeClass = match ($usr['role']) {
                                'admin' => 'bg-primary',
                                'kasir' => 'bg-success',
                                'gudang' => 'bg-warning text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp

                        <tr>
                            <td class="text-center fw-semibold">
                                {{ $usr['id'] }}
                            </td>

                            <td class="fw-semibold text-dark">
                                {{ $usr['nama'] }}
                            </td>

                            <td>
                                {{ $usr['username'] }}
                            </td>

                            <td class="text-center">
                                <span class="badge {{ $badgeClass }} text-uppercase">
                                    {{ $usr['role'] }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $usr['status'] }}
                                </span>
                            </td>

                            <td>
                                {{ $usr['akses'] }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
