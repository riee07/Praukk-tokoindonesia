@extends('layouts.admin-sidebar')

@section('content')
<div>
    <style>
    .create-wrap {
        font-family: Arial, sans-serif;
        padding: 30px;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* Header */
    .create-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .create-title {
        font-size: 20px;
        font-weight: bold;
        color: #1e3a8a;
    }

    .btn-back {
        padding: 6px 12px;
        background: #e0e7ff;
        color: #1e3a8a;
        text-decoration: none;
        border-radius: 6px;
        font-size: 13px;
    }

    .btn-back:hover {
        background: #c7d2fe;
    }

    /* Card */
    .form-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        max-width: 500px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    /* Field */
    .field {
        margin-bottom: 15px;
    }

    .field label {
        display: block;
        margin-bottom: 5px;
        font-size: 13px;
        color: #374151;
    }

    .field input,
    .field select {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
    }

    .field input:focus,
    .field select:focus {
        outline: none;
        border-color: #3b82f6;
    }

    /* Harga prefix */
    .input-prefix-wrap {
        display: flex;
    }

    .input-prefix {
        padding: 8px 10px;
        background: #f1f5f9;
        border: 1px solid #d1d5db;
        border-right: none;
        border-radius: 6px 0 0 6px;
        font-size: 14px;
    }

    .input-prefix-wrap input {
        border-radius: 0 6px 6px 0;
    }

    /* Footer */
    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-cancel {
        padding: 8px 16px;
        background: #e5e7eb;
        color: #374151;
        text-decoration: none;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-submit {
        padding: 8px 18px;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-submit:hover {
        background: #2563eb;
    }

    /* Error */
    .field-error {
        font-size: 12px;
        color: red;
        margin-top: 4px;
    }
</style>

    <div class="create-wrap">

        {{-- Header --}}
        <div class="create-header">
            <div class="font-bold">
                Tambah data barang
            </div>
            <br>
            <a href="/admin/barang" class="btn-back">← Kembali</a>
            {{-- <div>
                <div class="create-title">
                    Tambah Barang
                    <span>Isi form berikut untuk menambah data barang baru</span>
                </div>
            </div> --}}
        </div>

        {{-- Form Card --}}
        <div class="form-card">

            <form action="{{ route('barang.store') }}" method="POST">
                @csrf

                <div class="section-label">Informasi Barang</div>

                {{-- Kategori --}}
                <div class="field">
                    <label for="kategori">Kategori <span class="req">*</span></label>
                    <div class="select-wrap">
                        <select name="kategori" id="kategori">
                            <option value="">— Pilih kategori —</option>
                            <option value="makanan"   {{ old('kategori') == 'makanan'   ? 'selected' : '' }}>🍱 Makanan</option>
                            <option value="minuman"   {{ old('kategori') == 'minuman'   ? 'selected' : '' }}>🧃 Minuman</option>
                            <option value="kosmetik"  {{ old('kategori') == 'kosmetik'  ? 'selected' : '' }}>💄 Kosmetik</option>
                            <option value="aksesoris" {{ old('kategori') == 'aksesoris' ? 'selected' : '' }}>👜 Aksesoris</option>
                        </select>
                    </div>
                    @error('kategori')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                {{-- Nama Barang --}}
                <div class="field">
                    <label for="nama_barang">Nama Barang <span class="req">*</span></label>
                    <input
                        type="text" name="nama_barang" id="nama_barang"
                        placeholder="Contoh: Mie Goreng Instan"
                        value="{{ old('nama_barang') }}"
                    />
                    @error('nama_barang')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-divider"></div>
                <div class="section-label">Harga & Stok</div>

                {{-- Harga --}}
                <div class="field">
                    <label for="harga">Harga <span class="req">*</span></label>
                    <div class="input-prefix-wrap">
                        <div class="input-prefix">Rp</div>
                        <input
                            type="number" name="harga" id="harga"
                            placeholder="0"
                            value="{{ old('harga') }}"
                            min="0"
                        />
                    </div>
                    @error('harga')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                {{-- Stok --}}
                <div class="field">
                    <label for="stok">Stok <span class="req">*</span></label>
                    <input
                        type="number" name="stok" id="stok"
                        placeholder="0"
                        value="{{ old('stok') }}"
                        min="0"
                    />
                    @error('stok')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-divider"></div>
                <div class="section-label">Supplier</div>

                {{-- Supplier --}}
                <div class="field">
                    <label for="id_supplier">Supplier <span class="req">*</span></label>
                    <div class="select-wrap">
                        <select name="id_supplier" id="id_supplier">
                            <option value="">— Pilih supplier —</option>
                            @foreach ($supplier as $item)
                                <option value="{{ $item->id }}" {{ old('id_supplier') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('id_supplier')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                {{-- Footer --}}
                <div class="form-footer">
                    <a href="/admin/barang" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Barang →</button>
                </div>

            </form>
        </div>

    </div>
</div>

@endsection