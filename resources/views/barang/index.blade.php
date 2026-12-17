@php
    $mapKategori = [];
    if (\Illuminate\Support\Facades\Schema::hasTable('kategori')) {
        $katCols = \Illuminate\Support\Facades\Schema::getColumnListing('kategori');
        $kId = in_array('id_kategori', $katCols) ? 'id_kategori' : (in_array('id', $katCols) ? 'id' : ($katCols[0] ?? 'id'));
        $kNm = in_array('nama_kategori', $katCols) ? 'nama_kategori' : (in_array('nama', $katCols) ? 'nama' : 'nama_kategori');
        foreach (\Illuminate\Support\Facades\DB::table('kategori')->orderBy($kId)->get() as $r) {
            $arr = (array) $r;
            $mapKategori[(int) ($arr[$kId] ?? 0)] = $arr[$kNm] ?? '-';
        }
    }
    if (empty($mapKategori)) {
        $mapKategori = [
            1 => 'Makanan & Snack',
            2 => 'Minuman',
            3 => 'Kebersihan',
            4 => 'Perawatan Diri',
            5 => 'Alat Tulis',
        ];
    }

    $mapSupplier = [];
    if (\Illuminate\Support\Facades\Schema::hasTable('supplier')) {
        $supCols = \Illuminate\Support\Facades\Schema::getColumnListing('supplier');
        $sId = in_array('id_supplier', $supCols) ? 'id_supplier' : (in_array('id', $supCols) ? 'id' : ($supCols[0] ?? 'id'));
        $sNm = in_array('nama_supplier', $supCols) ? 'nama_supplier' : (in_array('nama', $supCols) ? 'nama' : 'nama_supplier');
        foreach (\Illuminate\Support\Facades\DB::table('supplier')->orderBy($sId)->get() as $r) {
            $arr = (array) $r;
            $mapSupplier[(int) ($arr[$sId] ?? 0)] = $arr[$sNm] ?? '-';
        }
    }
    if (empty($mapSupplier)) {
        $mapSupplier = [
            1 => 'PT Indofood',
            2 => 'PT Wings Food',
            3 => 'PT Unilever',
            4 => 'PT Sumber Alfaria',
            5 => 'CV Sinar Jaya',
        ];
    }
@endphp

@extends('layouts.app')

@section('title', 'Data Barang')
@section('page-title', 'Manajemen Data Barang')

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
            <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-box-seam-fill me-2 text-primary"></i>Daftar Barang ViaMart</h6>
            <small class="text-muted">Kelola katalog barang, harga beli/jual, dan stok inventaris</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm px-3 py-2 fw-medium" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
        </button>
    </div>

    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" id="cariBarang" class="form-control" placeholder="Cari nama barang atau ID...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="filterKategori" class="form-select form-select-sm">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($mapKategori as $idKat => $namaKat)
                        <option value="{{ $idKat }}">{{ $idKat }} - {{ $namaKat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle small mb-0">
                <thead class="table-light text-uppercase">
                    <tr>
                        <th width="60" class="text-center">ID</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-center">Stok</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBarangBody">
                    @forelse($barangs ?? [] as $b)
                        @php
                            $idKat = (int) $b->id_kategori;
                            $namaKat = $mapKategori[$idKat] ?? ('Kategori #' . $idKat);

                            $idSup = (int) $b->id_supplier;
                            $namaSup = $mapSupplier[$idSup] ?? ('Supplier #' . $idSup);
                        @endphp
                        <tr class="row-barang" data-nama="{{ strtolower($b->nama_barang) }}" data-id="{{ $b->id_barang }}" data-kategori="{{ $idKat }}">
                            <td class="text-center fw-semibold">{{ $b->id_barang }}</td>
                            <td class="fw-semibold text-dark">{{ $b->nama_barang }}</td>
                            <td>{{ $namaKat }}</td>
                            <td>{{ $namaSup }}</td>
                            <td class="text-center"><span class="badge bg-light text-dark border">{{ $b->satuan }}</span></td>
                            <td class="text-end">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold text-success">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $b->stok <= 10 ? 'bg-danger' : 'bg-success' }}">{{ $b->stok }}</span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-sm py-1 px-2" data-bs-toggle="modal" data-bs-target="#modalEditBarang{{ $b->id_barang }}" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ url('/barang/' . $b->id_barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm py-1 px-2" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada data barang di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH BARANG -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Barang Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/barang') }}" method="POST">
                @csrf
                <div class="modal-body small">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Teh Botol Sosro 350ml" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach($mapKategori as $idKat => $namaKat)
                                    <option value="{{ $idKat }}">{{ $idKat }} - {{ $namaKat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Supplier</label>
                            <select name="id_supplier" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach($mapSupplier as $idSup => $namaSup)
                                    <option value="{{ $idSup }}">{{ $idSup }} - {{ $namaSup }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Satuan</label>
                            <select name="satuan" class="form-select" required>
                                <option value="PCS">PCS</option>
                                <option value="BOTOL">BOTOL</option>
                                <option value="PACK">PACK</option>
                                <option value="DUS">DUS</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                            <input type="number" name="harga_beli" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Stok Awal</label>
                            <input type="number" name="stok" class="form-control" min="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3"><i class="bi bi-save me-1"></i>Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT BARANG PER ITEM -->
@foreach($barangs ?? [] as $b)
<div class="modal fade" id="modalEditBarang{{ $b->id_barang }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Barang #{{ $b->id_barang }}</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/barang/' . $b->id_barang) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body small">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" value="{{ $b->nama_barang }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                @foreach($mapKategori as $idKat => $namaKat)
                                    <option value="{{ $idKat }}" {{ (int) $b->id_kategori === $idKat ? 'selected' : '' }}>
                                        {{ $idKat }} - {{ $namaKat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Supplier</label>
                            <select name="id_supplier" class="form-select" required>
                                @foreach($mapSupplier as $idSup => $namaSup)
                                    <option value="{{ $idSup }}" {{ (int) $b->id_supplier === $idSup ? 'selected' : '' }}>
                                        {{ $idSup }} - {{ $namaSup }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Satuan</label>
                            <select name="satuan" class="form-select" required>
                                @foreach(['PCS', 'BOTOL', 'PACK', 'DUS'] as $sat)
                                    <option value="{{ $sat }}" {{ strtoupper($b->satuan) === $sat ? 'selected' : '' }}>{{ $sat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                            <input type="number" name="harga_beli" class="form-control" value="{{ $b->harga_beli }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control" value="{{ $b->harga_jual }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" name="stok" class="form-control" value="{{ $b->stok }}" min="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm px-3 fw-semibold"><i class="bi bi-check-lg me-1"></i>Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
    const cariInput = document.getElementById('cariBarang');
    const kategoriSelect = document.getElementById('filterKategori');
    const rows = document.querySelectorAll('.row-barang');

    function filterTabel() {
        const keyword = (cariInput.value || '').toLowerCase().trim();
        const kat = kategoriSelect.value;

        rows.forEach(row => {
            const nama = row.dataset.nama || '';
            const id = String(row.dataset.id || '');
            const rowKat = String(row.dataset.kategori || '');

            const cocokNama = nama.includes(keyword) || id.includes(keyword);
            const cocokKat = !kat || rowKat === kat;

            row.style.display = (cocokNama && cocokKat) ? '' : 'none';
        });
    }

    cariInput.addEventListener('input', filterTabel);
    kategoriSelect.addEventListener('change', filterTabel);
</script>
@endpush