<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('id_unique')->unique();
            $table->foreignId('id_supplier')->constrained('supplier')->onDelete('cascade');
            $table->enum('kategori', ['makanan', 'minuman', 'aksesoris', 'kosmetik'])->default('makanan');
            $table->string('nama_barang');
            $table->float('harga');
            $table->integer('stok');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
