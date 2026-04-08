<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gerai;

class GeraiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gerai = Gerai::all();
        return view('Admin.Gerai.index', compact('gerai'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.Gerai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'string|required',
            'alamat' => 'string|required',
            'kota' => 'string|required',
            'telp' => 'string|required|min:10'
        ]);

        Gerai::create($request->all());
        return redirect()->route('gerai.index')->with('success', 'Data gerai berhasil dibuat!');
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
        $item = Gerai::findOrFail($id);
        return view('Admin.Gerai.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gerai = Gerai::findOrFail($id);
        $request->validate([
            'nama' => 'string|required',
            'alamat' => 'string|required',
            'kota' => 'string|required',
            'telp' => 'string|required|min:10'
        ]);

        $gerai->update($request->all());
        return redirect()->route('gerai.index')->with('success', 'Data gerai berhasil diedit!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gerai = Gerai::findOrFail($id);
        $gerai->delete();
        return redirect()->route('gerai.index')->with('success', 'Data gerai berhasil dihapus!');

    }
}
