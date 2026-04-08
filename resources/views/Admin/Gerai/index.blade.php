@extends('layouts.admin-sidebar')

@section('content')
<div>
    <style>
        .gerai-wrap {
    font-family: Arial, sans-serif;
    padding: 20px;
    background: #f8fafc;
    min-height: 100vh;
}

.gerai-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.gerai-title {
    font-size: 20px;
    font-weight: bold;
    color: #1e3a8a;
}

/* Button tambah */
.btn-tambah {
    padding: 8px 14px;
    background: #3b82f6;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}

/* Table */
.table-card {
    background: white;
    border-radius: 10px;
    padding: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

th {
    text-align: left;
    padding: 10px;
    background: #eff6ff;
    color: #1e3a8a;
}

td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

/* Badge */
.id-badge {
    background: #e0e7ff;
    padding: 3px 8px;
    border-radius: 5px;
    font-size: 12px;
}

/* Action */
.aksi-wrap {
    display: flex;
    gap: 6px;
}

.btn-edit {
    padding: 5px 10px;
    background: #dbeafe;
    color: #1e3a8a;
    border-radius: 5px;
    text-decoration: none;
    font-size: 12px;
}

.btn-hapus {
    padding: 5px 10px;
    background: #fee2e2;
    color: #991b1b;
    border: none;
    border-radius: 5px;
    font-size: 12px;
    cursor: pointer;
}

/* Empty */
.empty-state {
    text-align: center;
    padding: 30px;
}
    </style>

    <div class="gerai-wrap">

        {{-- Header --}}
        <div class="gerai-header">
            <div>
                <div class="gerai-title">
                    Data Gerai
                    <span>Kelola daftar gerai terdaftar</span>
                </div>
            </div>
            <a href="/admin/gerai/create" class="btn-tambah">
                ＋ Tambah Gerai
            </a>
        </div>

        {{-- Table --}}
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Kota</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gerai as $item)
                        <tr>
                            <td>
                                <span class="id-badge">{{ $item->id_gerai }}</span>
                            </td>
                            <td class="nama-cell">{{ $item->nama }}</td>
                            <td class="alamat-cell">{{ $item->alamat }}</td>
                            <td>
                                <span class="kota-badge">📍 {{ $item->kota }}</span>
                            </td>
                            <td class="telp-cell">📞 {{ $item->telp }}</td>
                            <td>
                                <div class="aksi-wrap">
                                    <a href="{{ route('gerai.edit', $item->id) }}" class="btn-edit">
                                        ✏️ Edit
                                    </a>
                                    <form
                                        action="{{ route('gerai.destroy', $item->id) }}"
                                        method="POST"
                                        class="hapus-form"
                                        onsubmit="return confirm('Yakin ingin menghapus gerai ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">🏪</div>
                                    <p>Belum ada data gerai. <a href="/admin/gerai/create" style="color:#34d399;font-weight:600;">Tambah sekarang</a></p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection