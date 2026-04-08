<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distribusi;
use App\Models\Barang;

class DistribusiAdminController extends Controller
{
    public function index()
    {
        $distribusi = Distribusi::with(['barang', 'gerai'])->get();
        return view('Admin.Distribusi.index', compact('distribusi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'catatan' => 'nullable|string'
        ]);

        $distribusi = Distribusi::findOrFail($id);

        // ❌ kalau sudah diproses, tidak boleh diubah lagi
        if ($distribusi->status != 'pending') {
            return back()->with('error', 'Data sudah diproses!');
        }

        // 🔥 kalau approve
        if ($request->status == 'approved') {
            $barang = Barang::find($distribusi->id_barang);

            if ($distribusi->jumlah > $barang->stok) {
                return back()->with('error', 'Stok tidak cukup!');
            }

            // kurangi stok
            $barang->stok -= $distribusi->jumlah;
            $barang->save();
        }

        // update status
        $distribusi->status = $request->status;
        $distribusi->catatan = $request->catatan;
        $distribusi->save();

        return back()->with('success', 'Status berhasil diupdate');
    }
}
