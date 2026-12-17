@php
    $barangsKasir = collect();

    if (\Illuminate\Support\Facades\Schema::hasTable('barang')) {
        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('barang');
        $idCol = in_array('id_barang', $cols) ? 'id_barang' : (in_array('id', $cols) ? 'id' : ($cols[0] ?? 'id'));
        $nameCol = in_array('nama_barang', $cols) ? 'nama_barang' : (in_array('nama', $cols) ? 'nama' : 'nama_barang');
        $satCol = in_array('satuan', $cols) ? 'satuan' : null;
        $priceCol = in_array('harga_jual', $cols) ? 'harga_jual' : (in_array('harga', $cols) ? 'harga' : 'harga_jual');
        $stockCol = in_array('stok', $cols) ? 'stok' : null;

        $rows = \Illuminate\Support\Facades\DB::table('barang')->orderBy($idCol, 'asc')->get();
        $barangsKasir = $rows->map(function ($r) use ($idCol, $nameCol, $satCol, $priceCol, $stockCol) {
            $arr = (array) $r;
            return (object) [
                'id' => $arr[$idCol] ?? 0,
                'nama' => $arr[$nameCol] ?? '-',
                'satuan' => $satCol ? strtoupper((string) ($arr[$satCol] ?? 'PCS')) : 'PCS',
                'harga' => (int) round((float) ($arr[$priceCol] ?? 0)),
                'stok' => $stockCol ? (int) ($arr[$stockCol] ?? 0) : 0,
            ];
        });
    }

    if ($barangsKasir->isEmpty()) {
        $barangsKasir = collect([
            (object) ['id' => 1, 'nama' => 'Indomie Goreng', 'satuan' => 'PCS', 'harga' => 3000, 'stok' => 100],
            (object) ['id' => 2, 'nama' => 'Chitato 68gr', 'satuan' => 'PCS', 'harga' => 10000, 'stok' => 50],
            (object) ['id' => 5, 'nama' => 'Aqua 600ml', 'satuan' => 'BOTOL', 'harga' => 3500, 'stok' => 120],
        ]);
    }
@endphp

@extends('layouts.app')

@section('title', 'Kasir POS')
@section('page-title', 'Mesin Kasir (Point of Sale)')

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

<div class="row g-4">
    <!-- Katalog Cepat Barang -->
    <div class="col-lg-7">
        <div class="card card-formal">
            <div class="card-header bg-white py-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-upc-scan"></i></span>
                    <input type="text" id="cariBarangKasir" class="form-control" placeholder="Scan barcode / ketik nama barang (cth: Indomie, Aqua)...">
                </div>
            </div>
            <div class="card-body">
                <div class="row g-2" id="daftarBarangKasir">
                    @foreach($barangsKasir as $item)
                        @php
                            $badgeClass = $item->satuan === 'BOTOL' ? 'bg-info text-dark' : 'bg-primary';
                        @endphp
                        <div class="col-sm-6 col-md-4 item-kasir" data-nama="{{ strtolower($item->nama) }}" data-id="{{ $item->id }}">
                            <div class="border rounded p-2 h-100 d-flex flex-column justify-content-between bg-light bg-opacity-50">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge {{ $badgeClass }} mb-1">{{ $item->satuan }}</span>
                                        <small class="text-muted">Stok: {{ $item->stok }}</small>
                                    </div>
                                    <div class="fw-semibold small text-dark">{{ $item->nama }}</div>
                                    <div class="text-success fw-bold small mt-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                                </div>
                                <button type="button"
                                    class="btn btn-outline-primary btn-sm mt-2 w-100 btn-tambah-cart"
                                    data-id="{{ $item->id }}"
                                    data-nama="{{ $item->nama }}"
                                    data-harga="{{ $item->harga }}">
                                    <i class="bi bi-cart-plus me-1"></i> Tambah
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="emptySearchKasir" class="text-center text-muted small py-4 d-none">
                    Barang tidak ditemukan.
                </div>
            </div>
        </div>
    </div>

    <!-- Keranjang & Pembayaran -->
    <div class="col-lg-5">
        <div class="card card-formal">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-bag-check-fill me-2 text-success"></i>Keranjang Belanja</h6>
                <span class="badge bg-dark">Shift Pagi</span>
            </div>
            <form action="{{ url('/kasir') }}" method="POST" id="formKasir">
                @csrf
                <input type="hidden" name="total" id="totalHidden" value="0">
                <input type="hidden" name="ringkasan_item" id="ringkasanHidden" value="">

                <div class="card-body small">
                    <div class="table-responsive" style="max-height: 240px; overflow-y: auto;">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th width="70" class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                    <th width="35"></th>
                                </tr>
                            </thead>
                            <tbody id="cartBody">
                                <tr id="emptyCartRow">
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada barang di keranjang</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Metode Pembayaran</span>
                        <select name="metode_bayar" class="form-select form-select-sm w-50">
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Debit">Kartu Debit</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold fs-6">Total Tagihan</span>
                        <span class="fw-bold fs-5 text-primary" id="totalText">Rp 0</span>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold mb-1">Uang Diterima (Rp)</label>
                        <input type="number" id="bayarInput" name="bayar" class="form-control form-control-sm" min="0" placeholder="Masukkan nominal bayar" required>
                    </div>

                    <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded">
                        <span class="fw-semibold">Kembalian</span>
                        <span class="fw-bold text-success" id="kembalianText">Rp 0</span>
                    </div>
                </div>
                <div class="card-footer bg-white d-grid gap-2">
                    <button type="submit" class="btn btn-success fw-semibold">
                        <i class="bi bi-printer me-1"></i> Proses & Cetak Struk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const cart = {};
    const cartBody = document.getElementById('cartBody');
    const totalText = document.getElementById('totalText');
    const totalHidden = document.getElementById('totalHidden');
    const ringkasanHidden = document.getElementById('ringkasanHidden');
    const bayarInput = document.getElementById('bayarInput');
    const kembalianText = document.getElementById('kembalianText');

    const formatRp = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');

    function syncHiddenFields(total, items) {
        totalHidden.value = total;
        ringkasanHidden.value = items.length
            ? items.map(i => `${i.nama} (${i.qty}x)`).join(', ')
            : 'Transaksi POS ViaMart';
    }

    function renderCart() {
        const items = Object.values(cart);
        if (items.length === 0) {
            cartBody.innerHTML = `<tr id="emptyCartRow"><td colspan="4" class="text-center text-muted py-4">Belum ada barang di keranjang</td></tr>`;
            totalText.textContent = formatRp(0);
            syncHiddenFields(0, []);
            hitungKembalian(0);
            return;
        }

        let total = 0;
        cartBody.innerHTML = items.map(item => {
            const sub = item.harga * item.qty;
            total += sub;
            return `
                <tr>
                    <td>
                        <div class="fw-semibold">${item.nama}</div>
                        <small class="text-muted">${formatRp(item.harga)}</small>
                    </td>
                    <td class="text-center">
                        <input type="number" min="1" value="${item.qty}" onchange="ubahQty(${item.id}, this.value)" class="form-control form-control-sm text-center p-1">
                    </td>
                    <td class="text-end fw-semibold">${formatRp(sub)}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-link text-danger p-0" onclick="hapusItem(${item.id})"><i class="bi bi-x-circle"></i></button>
                    </td>
                </tr>
            `;
        }).join('');

        totalText.textContent = formatRp(total);
        syncHiddenFields(total, items);
        hitungKembalian(total);
    }

    function ubahQty(id, qty) {
        const q = parseInt(qty, 10);
        if (q <= 0) return hapusItem(id);
        cart[id].qty = q;
        renderCart();
    }

    function hapusItem(id) {
        delete cart[id];
        renderCart();
    }

    function hitungKembalian(total) {
        const bayar = parseInt(bayarInput.value, 10) || 0;
        const selisih = bayar - total;
        kembalianText.textContent = formatRp(selisih > 0 ? selisih : 0);
    }

    document.querySelectorAll('.btn-tambah-cart').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            if (!cart[id]) {
                cart[id] = { id, nama: btn.dataset.nama, harga: parseInt(btn.dataset.harga, 10), qty: 1 };
            } else {
                cart[id].qty += 1;
            }
            renderCart();
        });
    });

    bayarInput.addEventListener('input', () => {
        const total = Object.values(cart).reduce((acc, i) => acc + i.harga * i.qty, 0);
        hitungKembalian(total);
    });

    document.getElementById('cariBarangKasir').addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        let visibleCount = 0;

        document.querySelectorAll('.item-kasir').forEach(el => {
            const nama = el.dataset.nama || '';
            const id = String(el.dataset.id || '');
            const cocok = !q || nama.includes(q) || id.includes(q);
            el.style.display = cocok ? '' : 'none';
            if (cocok) visibleCount++;
        });

        document.getElementById('emptySearchKasir').classList.toggle('d-none', visibleCount > 0);
    });
</script>
@endpush