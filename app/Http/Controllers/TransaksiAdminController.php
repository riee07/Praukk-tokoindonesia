<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;


class TransaksiAdminController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['barang', 'gerai'])->get();
        return view('admin.transaksi.index', compact('transaksi'));
    }
}
