
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('penjualan', 'metode_bayar')) {
            Schema::table('penjualan', function (Blueprint $table) {
                $table->string('metode_bayar', 50)
                    ->default('Tunai')
                    ->after('kembalian');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('penjualan', 'metode_bayar')) {
            Schema::table('penjualan', function (Blueprint $table) {
                $table->dropColumn('metode_bayar');
            });
        }
    }
};
