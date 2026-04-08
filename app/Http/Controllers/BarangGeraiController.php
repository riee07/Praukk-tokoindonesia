<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribusi;
use Illuminate\Support\Facades\Auth;

class BarangGeraiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        // 🔥 ambil id gerai (kalau pakai login)
        // $id_gerai = Auth::user()->id_gerai;

        // sementara manual dulu (biar gampang test)
        $id_gerai = $request->id_gerai ?? 1;

        $query = Distribusi::with(['barang.supplier'])
            ->where('id_gerai', $id_gerai);

        // 🔍 search
        if ($search) {
            $query->whereHas('barang', function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%$search%")
                  ->orWhere('kategori', 'like', "%$search%");
            });
        }

        $barang = $query->get()->map(function ($item) {
            return (object) [
                'id_unique' => $item->kode_barang,
                'kategori' => $item->barang->kategori,
                'nama_barang' => $item->barang->nama_barang,
                'harga' => $item->harga,
                'stok' => $item->jumlah, // 🔥 stok dari distribusi
                'supplier' => $item->barang->supplier
            ];
        });

        return view('gerai.barang.index', compact('barang', 'search'));
    }
}