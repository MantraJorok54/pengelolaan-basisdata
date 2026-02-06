<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        DB::table('produk')->insert([
            [
                'NamaProduk' => 'Buku Pemrograman PHP',
                'Harga' => 75000,
                'StokProduk' => 10,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'NamaProduk' => 'Buku Laravel untuk Pemula',
                'Harga' => 90000,
                'StokProduk' => 8,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'NamaProduk' => 'Buku Basis Data',
                'Harga' => 65000,
                'StokProduk' => 12,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
