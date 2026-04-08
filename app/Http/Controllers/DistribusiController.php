<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribusi;
use App\Models\Barang;
use App\Models\Gerai;

class DistribusiController extends Controller
{
    public function index()
    {
        $distribusi = Distribusi::with(['barang', 'gerai'])->get();
        return view('Gudang.distribusi.index', compact('distribusi'));
    }

    public function create()
    {
        $barang = Barang::all();
        $gerai = Gerai::all();
        return view('Gudang.distribusi.create', compact('barang', 'gerai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barang,id',
            'kode_barang' => 'required|unique:distribusi,kode_barang',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric',
            'id_gerai' => 'required|exists:gerai,id',
        ]);

        $barang = Barang::findOrFail($request->id_barang);

        // 🔥 CEK STOK
        if ($request->jumlah > $barang->stok) {
            return back()->withErrors([
                'jumlah' => 'Jumlah melebihi stok tersedia ('.$barang->stok.')'
            ])->withInput();
        }

        // 🔥 SIMPAN DISTRIBUSI
        Distribusi::create([
            'id_barang' => $request->id_barang,
            'kode_barang' => $request->kode_barang,
            'jumlah' => $request->jumlah,
            'harga' => $request->harga,
            'id_gerai' => $request->id_gerai,
        ]);

        // 🔥 KURANGI STOK
        $barang->stok -= $request->jumlah;
        $barang->save();

        return redirect()->route('distribusi.index')->with('success', 'Data berhasil ditambahkan');
}

    public function edit($id)
    {
        $distribusi = Distribusi::findOrFail($id);
        $barang = Barang::all();
        $gerai = Gerai::all();

        return view('Gudang.distribusi.edit', compact('distribusi', 'barang', 'gerai'));
    }

   public function update(Request $request, $id)
    {
        $request->validate([
            'id_barang' => 'required|exists:barang,id',
            'kode_barang' => 'required|unique:distribusi,kode_barang,'.$id,
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric',
            'id_gerai' => 'required|exists:gerai,id',
        ]);

        $distribusi = Distribusi::findOrFail($id);
        $barang = Barang::findOrFail($request->id_barang);

        // 🔥 BALIKIN STOK LAMA DULU
        $barang->stok += $distribusi->jumlah;

        // 🔥 CEK STOK BARU
        if ($request->jumlah > $barang->stok) {
            return back()->withErrors([
                'jumlah' => 'Jumlah melebihi stok tersedia ('.$barang->stok.')'
            ])->withInput();
        }

        // 🔥 UPDATE
        $distribusi->update($request->all());

        // 🔥 KURANGI LAGI
        $barang->stok -= $request->jumlah;
        $barang->save();

        return redirect()->route('distribusi.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $distribusi = Distribusi::findOrFail($id);
        $distribusi->delete();

        return redirect()->route('distribusi.index')->with('success', 'Data berhasil dihapus');
    }
}