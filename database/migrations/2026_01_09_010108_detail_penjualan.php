<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('PenjualanID')->constrained('penjualan')->cascadeOnDelete();
            $table->foreignId('ProdukID')->constrained('produk')->cascadeOnDelete();
            $table->integer('jumlah_produk');
            $table->decimal('subtotal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        schema::dropIfExists('detail_penjualan');
    }
};
