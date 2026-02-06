<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenjualanSeeder extends Seeder
{
    public function run()
    {
        // Pastikan pelanggan dan produk sudah ada
        $pelanggan = DB::table('pelanggan')->first();
        $produk = DB::table('produk')->get();

        // Penjualan tanpa detail (untuk menguji leftJoin)
        DB::table('penjualan')->insert([
            'PelangganID' => $pelanggan->id ?? 1,
            'tanggal_penjualan' => Carbon::now()->subDays(2)->toDateString(),
            'total_harga' => 0,
            'created_at' => Carbon::now()->subDays(2),
            'updated_at' => Carbon::now()->subDays(2),
        ]);

        // Penjualan dengan detail
        $penjualanId = DB::table('penjualan')->insertGetId([
            'PelangganID' => $pelanggan->id ?? 1,
            'tanggal_penjualan' => Carbon::now()->toDateString(),
            'total_harga' => 0, // nanti diupdate
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Tambahkan beberapa detail untuk penjualan ini
        $total = 0;
        if ($produk && $produk->count() >= 2) {
            $p1 = $produk[0];
            $p2 = $produk[1];

            $subtotal1 = $p1->Harga * 1;
            $subtotal2 = $p2->Harga * 2;

            DB::table('detail_penjualan')->insert([
                [
                    'PenjualanID' => $penjualanId,
                    'ProdukID' => $p1->id,
                    'jumlah_produk' => 1,
                    'subtotal' => $subtotal1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
                [
                    'PenjualanID' => $penjualanId,
                    'ProdukID' => $p2->id,
                    'jumlah_produk' => 2,
                    'subtotal' => $subtotal2,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
            ]);

            $total = $subtotal1 + $subtotal2;

            // Update total_harga penjualan
            DB::table('penjualan')->where('id', $penjualanId)->update(['total_harga' => $total, 'updated_at' => Carbon::now()]);
        }
    }
}
