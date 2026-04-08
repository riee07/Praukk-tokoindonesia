<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;
use App\Models\Gerai;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $fillable = ['id', 'kode_transaksi', 'id_barang', 'jumlah', 'harga', 'total', 'id_gerai'];

    public function barang(){
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function gerai() {
        return $this->belongsTo(Gerai::class, 'id_gerai');
    }
}
