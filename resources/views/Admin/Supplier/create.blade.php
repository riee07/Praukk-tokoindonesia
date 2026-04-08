@extends('layouts.admin-sidebar')

@section('content')
<div class="create-wrap">

    <style>
        .create-wrap {
            padding: 24px;
            background: #f9fafb;
            min-height: 100vh;
            font-family: sans-serif;
        }

        .create-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .create-title {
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

        input {
            width: 100%;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            font-size: 14px;
        }

        input:focus {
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
    <div class="create-header">
        <a href="/admin/supplier" class="btn-back">← Kembali</a>
        <div class="create-title">Tambah Supplier</div>
    </div>

    {{-- Form --}}
    <div class="card">
        <form action="{{ route('supplier.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Supplier</label>
                <input type="text" name="nama" value="{{ old('nama') }}">
                @error('nama') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat') }}">
                @error('alamat') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Kota</label>
                <input type="text" name="kota" value="{{ old('kota') }}">
                @error('kota') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>No. Telepon</label>
                <input type="number" name="telp" value="{{ old('telp') }}">
                @error('telp') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-footer">
                <a href="/admin/supplier" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit">Simpan</button>
            </div>

        </form>
    </div>

</div>
@endsection