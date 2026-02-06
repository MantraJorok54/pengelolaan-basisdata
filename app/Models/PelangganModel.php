<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelangganModel extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'NamaPelanggan',
        'Alamat',
        'NomorTelepon'
    ];
}
