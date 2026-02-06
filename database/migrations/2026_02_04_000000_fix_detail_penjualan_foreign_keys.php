<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_penjualan', function (Blueprint $table) {

            try {
                $table->dropForeign(['PenjualanID']);
            } catch (\Exception $e) {
                // ignore if not exists
            }

            try {
                $table->dropForeign(['ProdukID']);
            } catch (\Exception $e) {
                // ignore if not exists
            }

            $table->foreign('PenjualanID')->references('id')->on('penjualan')->onDelete('cascade');
            $table->foreign('ProdukID')->references('id')->on('produk')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('detail_penjualan', function (Blueprint $table) {
            try {
                $table->dropForeign(['PenjualanID']);
            } catch (\Exception $e) {}

            try {
                $table->dropForeign(['ProdukID']);
            } catch (\Exception $e) {}

            $table->foreign('PenjualanID')->references('id')->on('penjualan');
            $table->foreign('ProdukID')->references('id')->on('produk');
        });
    }
};
