@extends('layouts.admin-sidebar')

@section('content')
<div>
    <style>
        .create-wrap {
    font-family: Arial, sans-serif;
    padding: 20px;
    background: #f8fafc;
    min-height: 100vh;
}

.create-header {
    display: flex;
    align-items: center;
    gap: 10px;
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
    font-size: 14px;
}

/* Card */
.form-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    max-width: 500px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/* Section */
.section-label {
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #1e3a8a;
}

/* Field */
.field {
    margin-bottom: 15px;
}

.field label {
    display: block;
    margin-bottom: 5px;
    font-size: 14px;
}

.field input {
    width: 100%;
    padding: 8px;
    border: 1px solid #cbd5f5;
    border-radius: 6px;
}

/* Prefix telp */
.input-prefix-wrap {
    display: flex;
}

.input-prefix {
    background: #e0e7ff;
    padding: 8px;
    border: 1px solid #cbd5f5;
    border-right: none;
    border-radius: 6px 0 0 6px;
}

.input-prefix-wrap input {
    border-radius: 0 6px 6px 0;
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

    <div class="create-wrap">

        {{-- Header --}}
        <div class="create-header">
            <a href="/admin/gerai" class="btn-back">← Kembali</a>
            <div>
                <div class="create-title">
                    Tambah Gerai
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="form-card">
            <form action="{{ route('gerai.store') }}" method="POST">
                @csrf

                <div class="section-label">Identitas Gerai</div>

                {{-- Nama --}}
                <div class="field">
                    <label for="nama">Nama Gerai <span class="req">*</span></label>
                    <input
                        type="text" name="nama" id="nama"
                        placeholder="Contoh: Gerai Verdana Sudirman"
                        value="{{ old('nama') }}"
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
                        placeholder="Contoh: Jl. Sudirman No. 45"
                        value="{{ old('alamat') }}"
                    />
                    @error('alamat')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                {{-- Kota --}}
                <div class="field">
                    <label for="kota">Kota <span class="req">*</span></label>
                    <input
                        type="text" name="kota" id="kota"
                        placeholder="Contoh: Jakarta"
                        value="{{ old('kota') }}"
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
                            value="{{ old('telp') }}"
                        />
                    </div>
                    @error('telp')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-footer">
                    <a href="/admin/gerai" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Gerai →</button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection