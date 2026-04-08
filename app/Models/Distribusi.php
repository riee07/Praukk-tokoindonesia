<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;
use App\Models\Gerai;

class Distribusi extends Model
{
    protected $table = 'distribusi';
    protected $fillable = [
        'id_barang',
        'kode_barang',
        'jumlah',
        'harga',
        'id_gerai',
        'status',
        'catatan',
        'approved_by'
    ];

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function barang() {
        return $this->belongsTo(Barang::class, 'id_barang');
    }

    public function gerai() {
        return $this->belongsTo(Gerai::class, 'id_gerai');
    }
}
