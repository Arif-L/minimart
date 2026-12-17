
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        // 2. KATEGORI
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori', 100);
        });

        // 3. SUPPLIER
        Schema::create('supplier', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->string('nama_supplier', 100);
            $table->text('alamat')->nullable();
            $table->string('telepon', 20)->nullable();
        });

        // 4. BARANG
        Schema::create('barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->unsignedBigInteger('id_kategori');
            $table->unsignedBigInteger('id_supplier');
            $table->string('nama_barang', 100);
            $table->string('satuan', 30)->nullable();
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('harga_jual', 12, 2);
            $table->integer('stok')->default(0);

            $table->foreign('id_kategori')
                ->references('id_kategori')->on('kategori');

            $table->foreign('id_supplier')
                ->references('id_supplier')->on('supplier');
        });

        // 5. PELANGGAN
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');
            $table->string('nama_pelanggan', 100);
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon', 20)->nullable();
        });

        // 6. KARYAWAN
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id('id_karyawan');
            $table->string('nama_karyawan', 100);
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('jabatan', 50)->nullable();
        });

        // 7. PENJUALAN
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id('id_penjualan');
            $table->dateTime('tanggal');
            $table->unsignedBigInteger('id_pelanggan')->nullable();
            $table->unsignedBigInteger('id_karyawan');
            $table->decimal('total', 12, 2);
            $table->decimal('bayar', 12, 2);
            $table->decimal('kembalian', 12, 2);

            $table->foreign('id_pelanggan')
                ->references('id_pelanggan')->on('pelanggan');

            $table->foreign('id_karyawan')
                ->references('id_karyawan')->on('karyawan');
        });

        // 8. DETAIL PENJUALAN
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->unsignedBigInteger('id_penjualan');
            $table->unsignedBigInteger('id_barang');
            $table->integer('jumlah');
            $table->decimal('harga', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->foreign('id_penjualan')
                ->references('id_penjualan')->on('penjualan');

            $table->foreign('id_barang')
                ->references('id_barang')->on('barang');
        });

        // 9. PEMBELIAN
        Schema::create('pembelian', function (Blueprint $table) {
            $table->id('id_pembelian');
            $table->dateTime('tanggal');
            $table->unsignedBigInteger('id_supplier');
            $table->unsignedBigInteger('id_karyawan');
            $table->decimal('total', 12, 2);

            $table->foreign('id_supplier')
                ->references('id_supplier')->on('supplier');

            $table->foreign('id_karyawan')
                ->references('id_karyawan')->on('karyawan');
        });

        // 10. DETAIL PEMBELIAN
        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id('id_detail_pembelian');
            $table->unsignedBigInteger('id_pembelian');
            $table->unsignedBigInteger('id_barang');
            $table->integer('jumlah');
            $table->decimal('harga', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->foreign('id_pembelian')
                ->references('id_pembelian')->on('pembelian');

            $table->foreign('id_barang')
                ->references('id_barang')->on('barang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
        Schema::dropIfExists('detail_pembelian');
        Schema::dropIfExists('penjualan');
        Schema::dropIfExists('pembelian');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('supplier');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('karyawan');
        Schema::dropIfExists('users');
    }
};
