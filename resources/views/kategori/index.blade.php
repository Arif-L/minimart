@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('page-title', 'Manajemen Kategori Barang')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card card-formal">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-tags-fill me-2 text-primary"></i>Daftar Kategori Barang ViaMart</h6>
            <small class="text-muted">Kelola pengelompokan kategori katalog produk (Create, Read, Update, Delete)</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm px-3 py-2 fw-medium" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </button>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle small mb-0">
                <thead class="table-light text-uppercase">
                    <tr>
                        <th width="70" class="text-center">ID</th>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $kat)
                        <tr>
                            <td class="text-center fw-semibold">{{ $kat->id }}</td>
                            <td class="fw-semibold text-dark">{{ $kat->nama }}</td>
                            <td>{{ $kat->keterangan ?: '-' }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-sm py-1 px-2" data-bs-toggle="modal" data-bs-target="#modalEditKategori{{ $kat->id }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button"
                                    class="btn btn-danger btn-sm py-1 px-2 btn-konfirmasi-hapus"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalHapusItem"
                                    data-action="{{ url('/kategori/' . $kat->id) }}"
                                    data-label="kategori &quot;{{ $kat->nama }}&quot;"
                                    title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KATEGORI -->
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Kategori Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/kategori') }}" method="POST">
                @csrf
                <div class="modal-body small">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Frozen Food" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Makanan beku dan olahan">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT KATEGORI -->
@foreach($kategoris as $kat)
<div class="modal fade" id="modalEditKategori{{ $kat->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Kategori #{{ $kat->id }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/kategori/' . $kat->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body small">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" value="{{ $kat->nama }}" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" value="{{ $kat->keterangan }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm px-3 fw-semibold"><i class="bi bi-check-lg me-1"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" id="modalHapusItem" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Konfirmasi Hapus</h6>
                <p class="text-muted small mb-4">
                    Apakah kamu yakin ingin menghapus <strong id="labelHapusItem" class="text-dark">data ini</strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
                <form id="formHapusItem" method="POST" class="d-flex justify-content-center gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm px-3 fw-semibold">
                        <i class="bi bi-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-konfirmasi-hapus').forEach(btn => {
        btn.addEventListener('click', function () {
            const actionUrl = this.getAttribute('data-action');
            const labelText = this.getAttribute('data-label') || 'data ini';
            const form = document.getElementById('formHapusItem');
            const label = document.getElementById('labelHapusItem');

            if (form && actionUrl) form.setAttribute('action', actionUrl);
            if (label) label.textContent = labelText;
        });
    });
</script>
@endpush