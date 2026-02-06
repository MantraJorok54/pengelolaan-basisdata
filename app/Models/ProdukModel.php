<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';    

    protected $fillable = [
        'NamaProduk',
        'Harga',
        'StokProduk'
    ];

    public function detailPenjualan()
    {
        return $this->hasMany(\App\Models\DetailPenjualanModel::class, 'ProdukID');
    }
}
