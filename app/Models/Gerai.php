<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Gerai extends Model
{
    protected $table = 'gerai';
    protected $fillable = ['id','id_gerai', 'nama', 'alamat', 'kota', 'telp'];

     protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $last = DB::table('gerai')->latest('id')->first();

            $number = $last ? intval(substr($last->id_gerai, 2)) + 1 : 1;

            $model->id_gerai = 'G' . str_pad($number, 2, '0', STR_PAD_LEFT);
        });
    }

    public function distribusi() {
        return $this->hasMany(Distribusi::class, 'id_gerai');
    }

    public function transaksi() {
        return $this->hasMany(Transaksi::class, 'id_gerai');
    }
}
