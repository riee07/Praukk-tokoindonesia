@extends('layouts.admin-sidebar')

@section('content')
<div class="edit-wrap">

    <style>
        .edit-wrap {
            padding: 24px;
            background: #f9fafb;
            min-height: 100vh;
            font-family: sans-serif;
        }

        .edit-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .edit-title {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .btn-back {
            padding: 6px 12px;
            border-radius: 6px;
            background: #e5e7eb;
            text-decoration: none;
            color: #111827;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            max-width: 600px;
            border: 1px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .form-footer {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cancel {
            padding: 8px 16px;
            border-radius: 6px;
            background: #e5e7eb;
            text-decoration: none;
            color: #111827;
        }

        .btn-submit {
            padding: 8px 18px;
            border-radius: 6px;
            background: #3b82f6;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            font-size: 12px;
            color: red;
            margin-top: 4px;
        }
    </style>

    {{-- Header --}}
    <div class="edit-header">
            <div class="edit-title">Edit Barang</div>
        <a href="/admin/barang" class="btn-back">← Kembali</a>
    </div>

    {{-- Form --}}
    <div class="card">
        <form action="{{ route('barang.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori">
                    <option value="">Pilih</option>
                    <option value="makanan" {{ old('kategori', $item->kategori) == 'makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="minuman" {{ old('kategori', $item->kategori) == 'minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="kosmetik" {{ old('kategori', $item->kategori) == 'kosmetik' ? 'selected' : '' }}>Kosmetik</option>
                    <option value="aksesoris" {{ old('kategori', $item->kategori) == 'aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                </select>
                @error('kategori') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}">
                @error('nama_barang') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" value="{{ old('harga', $item->harga) }}">
                @error('harga') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $item->stok) }}">
                @error('stok') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Supplier</label>
                <select name="id_supplier">
                    <option value="">Pilih</option>
                    @foreach ($supplier as $sup)
                        <option value="{{ $sup->id }}" {{ old('id_supplier', $item->id_supplier) == $sup->id ? 'selected' : '' }}>
                            {{ $sup->nama }}
                        </option>
                    @endforeach
                </select>
                @error('id_supplier') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-footer">
                <a href="/admin/barang" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit">Update</button>
            </div>

        </form>
    </div>

</div>
@endsection