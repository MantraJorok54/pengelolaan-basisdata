<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PelangganModel;

class PenjualanModel extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'PelangganID',
        'tanggal_penjualan',
        'total_harga'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(PelangganModel::class, 'PelangganID');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualanModel::class, 'PenjualanID');
    }
} 
