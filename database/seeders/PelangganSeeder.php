<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PelangganSeeder extends Seeder
{
    public function run()
    {
        DB::table('pelanggan')->insert([
            [
                'NamaPelanggan' => 'Andi Wijaya',
                'Alamat' => 'Jl. Merdeka 1',
                'NomorTelepon' => '081234567890',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'NamaPelanggan' => 'Siti Nurhaliza',
                'Alamat' => 'Jl. Melati 10',
                'NomorTelepon' => '082112345678',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'NamaPelanggan' => 'Budi Santoso',
                'Alamat' => 'Komplek Kencana',
                'NomorTelepon' => '085212345678',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
