@extends('layouts.admin-sidebar')

@section('content')
<style>
    .wrap {
        padding: 24px;
        background: #f9fafb;
        min-height: 100vh;
        font-family: sans-serif;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .title {
        font-size: 20px;
        font-weight: 600;
        color: #111827;
    }

    .btn-back {
        padding: 6px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        text-decoration: none;
        color: #374151;
        font-size: 14px;
    }

    .card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        max-width: 500px;
    }

    .field {
        margin-bottom: 16px;
    }

    .field label {
        display: block;
        font-size: 14px;
        margin-bottom: 5px;
        color: #374151;
    }

    .field input {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        font-size: 14px;
    }

    .actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-cancel {
        padding: 8px 14px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        text-decoration: none;
        color: #374151;
    }

    .btn-submit {
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        background: #10b981;
        color: white;
        cursor: pointer;
    }

    .error {
        font-size: 12px;
        color: red;
    }
</style>

<div class="wrap">

    <div class="header">
        <div class="title">Edit Gerai</div>
        <a href="/admin/gerai" class="btn-back">Kembali</a>
    </div>

    <div class="card">
        <form action="{{ route('gerai.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label>Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $item->nama) }}">
                @error('nama')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label>Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $item->alamat) }}">
                @error('alamat')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label>Kota</label>
                <input type="text" name="kota" value="{{ old('kota', $item->kota) }}">
                @error('kota')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label>Telepon</label>
                <input type="number" name="telp" value="{{ old('telp', $item->telp) }}">
                @error('telp')<div class="error">{{ $message }}</div>@enderror
            </div>

            <div class="actions">
                <a href="/admin/gerai" class="btn-cancel">Batal</a>
                <button class="btn-submit">Simpan</button>
            </div>
        </form>
    </div>

</div>
@endsection