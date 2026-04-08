@extends('layouts.admin-sidebar')

@section('content')
<div>
    <style>
        .edit-wrap {
    font-family: Arial, sans-serif;
    padding: 20px;
    background: #f8fafc;
    min-height: 100vh;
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
    background: #e0e7ff;
    color: #1e3a8a;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}

.id-chip {
    font-size: 12px;
    background: #e0e7ff;
    padding: 5px 10px;
    border-radius: 6px;
    color: #1e3a8a;
}

/* Card */
.form-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    max-width: 500px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/* Field */
.field {
    margin-bottom: 15px;
}

.field label {
    display: block;
    margin-bottom: 5px;
    font-size: 14px;
    font-weight: 500;
}

.field input {
    width: 100%;
    padding: 8px;
    border: 1px solid #cbd5f5;
    border-radius: 6px;
}

/* Footer */
.form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.btn-cancel {
    padding: 8px 16px;
    background: #e5e7eb;
    border-radius: 6px;
    text-decoration: none;
    color: black;
    font-size: 14px;
}

.btn-submit {
    padding: 8px 16px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
    </style>

    <div class="edit-wrap">

        {{-- Header --}}
        <div class="edit-header">
            <a href="/admin/supplier" class="btn-back">← Kembali</a>
            <div>
                <div class="edit-title">
                    Edit Supplier
                </div>
            </div>
            <div class="id-chip">🚚 ID: {{ $item->id_supplier }}</div>
        </div>

        {{-- Form --}}
        <div class="form-card">

          

            <form action="{{ route('supplier.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="section-label">Identitas Supplier</div>

                {{-- Nama --}}
                <div class="field">
                    <label for="nama">Nama Supplier <span class="req">*</span></label>
                    <input
                        type="text" name="nama" id="nama"
                        placeholder="Nama supplier"
                        value="{{ old('nama', $item->nama) }}"
                    />
                    @error('nama')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-divider"></div>
                <div class="section-label">Lokasi</div>

                {{-- Alamat --}}
                <div class="field">
                    <label for="alamat">Alamat <span class="req">*</span></label>
                    <input
                        type="text" name="alamat" id="alamat"
                        placeholder="Alamat lengkap"
                        value="{{ old('alamat', $item->alamat) }}"
                    />
                    @error('alamat')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                {{-- Kota --}}
                <div class="field">
                    <label for="kota">Kota <span class="req">*</span></label>
                    <input
                        type="text" name="kota" id="kota"
                        placeholder="Nama kota"
                        value="{{ old('kota', $item->kota) }}"
                    />
                    @error('kota')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-divider"></div>
                <div class="section-label">Kontak</div>

                {{-- Telp --}}
                <div class="field">
                    <label for="telp">Nomor Telepon <span class="req">*</span></label>
                    <div class="input-prefix-wrap">
                        <div class="input-prefix">📞</div>
                        <input
                            type="number" name="telp" id="telp"
                            placeholder="08xxxxxxxxxx"
                            value="{{ old('telp', $item->telp) }}"
                        />
                    </div>
                    @error('telp')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-footer">
                    <a href="/admin/supplier" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Perubahan →</button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection