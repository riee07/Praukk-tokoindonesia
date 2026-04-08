<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Gerai;
use App\Models\Distribusi;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['barang', 'gerai'])->get();
        return view('gerai.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $gerai = Gerai::all();
        return view('gerai.transaksi.create', compact('gerai'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_barang' => 'required',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric',
            'id_gerai' => 'required',
        ]);

        // 🔥 Ambil distribusi
        $distribusi = Distribusi::where('id_barang', $request->id_barang)
                ->where('id_gerai', $request->id_gerai)
                ->latest()
                ->first();

        if (!$distribusi) {
            return back()->withErrors([
                'id_barang' => 'Barang tidak tersedia di gerai ini'
            ]);
        }

        if ($request->jumlah > $distribusi->jumlah) {
            return back()->withErrors([
                'jumlah' => 'Stok tidak cukup! Sisa: ' . $distribusi->jumlah
            ])->withInput();
        }

        $total = $request->jumlah * $request->harga;

        Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->format('YmdHis'),
            'id_barang' => $request->id_barang,
            'jumlah' => $request->jumlah,
            'harga' => $request->harga,
            'total' => $total,
            'id_gerai' => $request->id_gerai,
        ]);

        // 🔥 Kurangi stok
        $distribusi->jumlah -= $request->jumlah;
        $distribusi->save();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $gerai = Gerai::all();

        return view('gerai.transaksi.edit', compact('transaksi', 'gerai'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_barang' => 'required',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric',
            'id_gerai' => 'required',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        // 🔥 Ambil distribusi
        $distribusi = Distribusi::where('id_barang', $request->id_barang)
                ->where('id_gerai', $request->id_gerai)
                ->latest()
                ->first();

        if (!$distribusi) {
            return back()->withErrors([
                'id_barang' => 'Barang tidak tersedia di gerai ini'
            ]);
        }

        // 🔥 Balikin stok lama dulu
        $distribusi->jumlah += $transaksi->jumlah;

        // 🔥 Cek stok baru
        if ($request->jumlah > $distribusi->jumlah) {
            return back()->withErrors([
                'jumlah' => 'Stok tidak cukup! Sisa: ' . $distribusi->jumlah
            ])->withInput();
        }

        $total = $request->jumlah * $request->harga;

        $transaksi->update([
            'id_barang' => $request->id_barang,
            'jumlah' => $request->jumlah,
            'harga' => $request->harga,
            'total' => $total,
            'id_gerai' => $request->id_gerai,
        ]);

        // 🔥 Kurangi lagi stok sesuai update
        $distribusi->jumlah -= $request->jumlah;
        $distribusi->save();

        return redirect()->route('transaksi.index')->with('success', 'Update berhasil');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // 🔥 Balikin stok saat dihapus
        $distribusi = Distribusi::where('id_barang', $transaksi->id_barang)
            ->where('id_gerai', $transaksi->id_gerai)
            ->first();

        if ($distribusi) {
            $distribusi->jumlah += $transaksi->jumlah;
            $distribusi->save();
        }

        $transaksi->delete();

        return back()->with('success', 'Data dihapus');
    }
}