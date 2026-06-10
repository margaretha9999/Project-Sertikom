<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {

            $table->string('satuan')->nullable()->after('stok');

            $table->integer('stok_minimum')
                  ->default(0)
                  ->after('satuan');

            $table->decimal('harga_beli', 12, 2)
                  ->nullable()
                  ->after('harga');

            $table->string('berat_ukuran')
                  ->nullable()
                  ->after('harga_beli');

            $table->string('lokasi_simpan')
                  ->nullable()
                  ->after('berat_ukuran');

        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {

            $table->dropColumn([
                'satuan',
                'stok_minimum',
                'harga_beli',
                'berat_ukuran',
                'lokasi_simpan'
            ]);

        });
    }
};