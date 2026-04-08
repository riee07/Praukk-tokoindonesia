<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use App\Models\Distribusi;
use App\Models\Transaksi;

class Barang extends Model
{
    protected $table = 'barang';
    protected $fillable = ['id','id_unique', 'id_supplier', 'kategori', 'nama_barang', 'harga', 'stok'];

    public function supplier() {
        return $this->belongsTo(Supplier::class, 'id_supplier');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $last = DB::table('barang')->latest('id')->first();

            $number = $last ? intval(substr($last->id_unique, 2)) + 1 : 1;

            $model->id_unique = 'BR' . str_pad($number, 2, '0', STR_PAD_LEFT);
        });
    }

    public function distribusi() {
        return $this->hasMany(Distribusi::class, 'id_barang');
    }

    public function transaksi() {
        return $this->hasMany(Distribusi::class, 'id_barang');
    }
}
