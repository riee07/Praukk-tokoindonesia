<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Supplier;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::with('supplier')->get();
        return view('Admin.Barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $supplier = Supplier::all();
        return view('Admin.Barang.create', compact('supplier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_supplier' => 'required',
            'kategori' => 'required|in:makanan,minuman,aksesoris,kosmetik',
            'nama_barang' => 'string|required',
            'harga' => 'integer|required',
            'stok' => 'integer|required|'
        ]);

        Barang::create($request->all());
        return redirect()->route('barang.index')->with('success', 'Data barang berhsail ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Barang::findOrFail($id);
        $supplier = Supplier::all();
        return view('Admin.Barang.edit', compact('item', 'supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'id_supplier' => 'required',
            'kategori' => 'required|in:makanan,minuman,aksesoris,kosmetik',
            'nama_barang' => 'string|required',
            'harga' => 'integer|required',
            'stok' => 'integer|required'
        ]);

        $barang->update($request->all());
        return redirect()->route('barang.index')->with('success', 'Data barang berhsail ditambahkan');       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Data barang berhsail ditambahkan');
    }
}
