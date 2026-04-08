<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GeraiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\TransaksiAdminController;
use App\Http\Controllers\DistribusiAdminController;
use App\Http\Controllers\BarangGeraiController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/gerai', function () {
//     return view('gerai.transaksi.index');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('barang', BarangController::class);
    Route::resource('gerai', GeraiController::class);
    Route::resource('supplier', SupplierController::class);
    Route::resource('transaksiAdmin', TransaksiAdminController::class);
    Route::resource('distribusiAdmin', DistribusiAdminController::class);
});

Route::prefix('gudang')->middleware(['auth', 'role:gudang'])->group(function () {
    Route::resource('barang', GudangController::class);

    Route::resource('distribusi', DistribusiController::class);
});

Route::prefix('gerai')->middleware(['auth', 'role:gerai'])->group(function () {
    Route::resource('transaksi', TransaksiController::class);

    Route::get('/get-barang/{id_gerai}', function ($id_gerai) {
        $barang = \App\Models\Distribusi::with('barang')
            ->where('id_gerai', $id_gerai)
            ->where('status', 'approved') // 🔥 FILTER DISINI
            ->get();

        return response()->json($barang);
    });

    Route::get('/barang', [BarangGeraiController::class, 'index'])
        ->name('gerai.barang.index');
});
