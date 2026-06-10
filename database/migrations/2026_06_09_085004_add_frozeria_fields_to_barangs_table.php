<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {

            $table->string('satuan')->nullable();

            $table->integer('stok_minimum')
                  ->default(0);

            $table->decimal('harga_beli', 12, 2)
                  ->nullable();

            $table->string('berat_ukuran')
                  ->nullable();

            $table->string('lokasi_simpan')
                  ->nullable();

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