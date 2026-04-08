<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class Supplier extends Model
{
    protected $table = 'supplier';
    protected $fillable = ['id', 'id_supplier', 'nama', 'alamat', 'kota', 'telp'];

    public function barang() {
        return $this->hasMany(Barang::class, 'id_supplier');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $last = DB::table('supplier')->latest('id')->first();

            $number = $last ? intval(substr($last->id_supplier, 2)) + 1 : 1;

            $model->id_supplier = 'SP' . str_pad($number, 2, '0', STR_PAD_LEFT);
        });
    }
}
