<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualanModel extends Model
{
    protected $table = 'detail_penjualan';

    protected $fillable = [
        'PenjualanID',
        'ProdukID',
        'jumlah_produk',
        'subtotal'
    ];

    public function produk()
    {
        return $this->belongsTo(ProdukModel::class, 'ProdukID');
    }

    public function penjualan()
    {
        return $this->belongsTo(PenjualanModel::class, 'PenjualanID');
    }
}
