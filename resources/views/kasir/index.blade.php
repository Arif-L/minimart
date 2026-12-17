@extends('layouts.app')

@section('title', 'Kasir POS')
@section('page-title', 'Mesin Kasir (Point of Sale)')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">

    <!-- KATALOG BARANG -->
    <div class="col-lg-7">
        <div class="card card-formal">

            <div class="card-header bg-white py-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-upc-scan"></i>
                    </span>

                    <input
                        type="text"
                        id="cariBarangKasir"
                        class="form-control"
                        placeholder="Scan barcode / ketik nama barang..."
                    >
                </div>
            </div>

            <div class="card-body">
                <div class="row g-2" id="daftarBarangKasir">

                    @foreach($barangsKasir as $item)
                        @php
                            $badgeClass = $item->satuan === 'BOTOL'
                                ? 'bg-info text-dark'
                                : 'bg-primary';
                        @endphp

                        <div
                            class="col-sm-6 col-md-4 item-kasir"
                            data-nama="{{ strtolower($item->nama) }}"
                            data-id="{{ $item->id }}"
                        >
                            <div class="border rounded p-2 h-100 d-flex flex-column justify-content-between bg-light bg-opacity-50">

                                <div>
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge {{ $badgeClass }} mb-1">
                                            {{ $item->satuan }}
                                        </span>

                                        <small class="text-muted">
                                            Stok: {{ $item->stok }}
                                        </small>
                                    </div>

                                    <div class="fw-semibold small text-dark">
                                        {{ $item->nama }}
                                    </div>

                                    <div class="text-success fw-bold small mt-1">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    class="btn btn-outline-primary btn-sm mt-2 w-100 btn-tambah-cart"
                                    data-id="{{ $item->id }}"
                                    data-nama="{{ $item->nama }}"
                                    data-harga="{{ $item->harga }}"
                                    data-stok="{{ $item->stok }}"
                                    {{ $item->stok <= 0 ? 'disabled' : '' }}
                                >
                                    <i class="bi bi-cart-plus me-1"></i>
                                    {{ $item->stok <= 0 ? 'Stok Habis' : 'Tambah' }}
                                </button>

                            </div>
                        </div>
                    @endforeach

                </div>

                <div id="emptySearchKasir" class="text-center text-muted small py-4 d-none">
                    Barang tidak ditemukan.
                </div>

                @if($barangsKasir->isEmpty())
                    <div class="text-center text-muted py-4">
                        Belum ada barang di database.
                        Silakan tambahkan barang terlebih dahulu.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- KERANJANG DAN PEMBAYARAN -->
    <div class="col-lg-5">
        <div class="card card-formal">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-bag-check-fill me-2 text-success"></i>
                    Keranjang Belanja
                </h6>

                <span class="badge bg-dark">Shift Pagi</span>
            </div>

            <form action="{{ url('/kasir') }}" method="POST" id="formKasir">
                @csrf

                <input type="hidden" name="total" id="totalHidden" value="0">

                <!-- Tempat input detail barang yang dibuat oleh JavaScript -->
                <div id="itemsHidden"></div>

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
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada barang di keranjang
                                    </td>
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
                        <span class="fw-bold fs-5 text-primary" id="totalText">
                            Rp 0
                        </span>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold mb-1">
                            Uang Diterima (Rp)
                        </label>

                        <input
                            type="number"
                            id="bayarInput"
                            name="bayar"
                            class="form-control form-control-sm"
                            min="0"
                            placeholder="Masukkan nominal bayar"
                            required
                        >
                    </div>

                    <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded">
                        <span class="fw-semibold">Kembalian</span>

                        <span class="fw-bold text-success" id="kembalianText">
                            Rp 0
                        </span>
                    </div>

                </div>

                <div class="card-footer bg-white d-grid gap-2">
                    <button type="submit" class="btn btn-success fw-semibold">
                        <i class="bi bi-printer me-1"></i>
                        Proses & Cetak Struk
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
    const itemsHidden = document.getElementById('itemsHidden');
    const bayarInput = document.getElementById('bayarInput');
    const kembalianText = document.getElementById('kembalianText');
    const formKasir = document.getElementById('formKasir');

    const formatRp = (num) => {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    };

    function renderCart() {
        const items = Object.values(cart);

        if (items.length === 0) {
            cartBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Belum ada barang di keranjang
                    </td>
                </tr>
            `;

            totalText.textContent = formatRp(0);
            totalHidden.value = 0;
            itemsHidden.innerHTML = '';

            hitungKembalian(0);
            return;
        }

        let total = 0;

        cartBody.innerHTML = items.map(item => {
            const subtotal = item.harga * item.qty;
            total += subtotal;

            return `
                <tr>
                    <td>
                        <div class="fw-semibold">${escapeHtml(item.nama)}</div>
                        <small class="text-muted">${formatRp(item.harga)}</small>
                    </td>

                    <td class="text-center">
                        <input
                            type="number"
                            min="1"
                            max="${item.stok}"
                            value="${item.qty}"
                            onchange="ubahQty(${item.id}, this.value)"
                            class="form-control form-control-sm text-center p-1"
                        >
                    </td>

                    <td class="text-end fw-semibold">
                        ${formatRp(subtotal)}
                    </td>

                    <td class="text-end">
                        <button
                            type="button"
                            class="btn btn-link text-danger p-0"
                            onclick="hapusItem(${item.id})"
                        >
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        totalText.textContent = formatRp(total);
        totalHidden.value = total;

        // Kirim ID barang dan jumlah ke Laravel
        itemsHidden.innerHTML = items.map((item, index) => `
            <input
                type="hidden"
                name="items[${index}][id_barang]"
                value="${item.id}"
            >

            <input
                type="hidden"
                name="items[${index}][jumlah]"
                value="${item.qty}"
            >
        `).join('');

        hitungKembalian(total);
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function ubahQty(id, qty) {
        const q = parseInt(qty, 10);

        if (!cart[id]) return;

        if (q <= 0) {
            hapusItem(id);
            return;
        }

        if (q > cart[id].stok) {
            alert('Jumlah melebihi stok yang tersedia.');
            renderCart();
            return;
        }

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

        kembalianText.textContent = formatRp(
            selisih > 0 ? selisih : 0
        );
    }

    document.querySelectorAll('.btn-tambah-cart').forEach(btn => {

        btn.addEventListener('click', () => {

            const id = parseInt(btn.dataset.id, 10);
            const stok = parseInt(btn.dataset.stok, 10);

            if (!cart[id]) {
                cart[id] = {
                    id: id,
                    nama: btn.dataset.nama,
                    harga: parseInt(btn.dataset.harga, 10),
                    qty: 1,
                    stok: stok
                };
            } else {
                if (cart[id].qty >= stok) {
                    alert('Stok barang tidak mencukupi.');
                    return;
                }

                cart[id].qty += 1;
            }

            renderCart();
        });
    });

    bayarInput.addEventListener('input', () => {
        const total = Object.values(cart).reduce(
            (acc, item) => acc + item.harga * item.qty,
            0
        );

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

        document.getElementById('emptySearchKasir')
            .classList.toggle('d-none', visibleCount > 0);
    });

    // Cegah pembayaran jika keranjang kosong atau uang kurang
    formKasir.addEventListener('submit', function (event) {

        const items = Object.values(cart);

        if (items.length === 0) {
            event.preventDefault();
            alert('Keranjang masih kosong. Silakan pilih barang.');
            return;
        }

        const total = items.reduce(
            (acc, item) => acc + item.harga * item.qty,
            0
        );

        const bayar = parseInt(bayarInput.value, 10) || 0;

        if (bayar < total) {
            event.preventDefault();
            alert('Uang pembayaran kurang dari total tagihan.');
        }
    });

    renderCart();
</script>
@endpush
