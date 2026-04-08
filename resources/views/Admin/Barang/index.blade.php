@extends('layouts.admin-sidebar')

@section('content')

<div>
    <style>
        .container {
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        h2 {
            margin: 0;
        }

        .btn {
            padding: 8px 12px;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #2563eb;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        th {
            background: #3b82f6;
            color: white;
            text-align: left;
        }

        /* Badge stok */
        .badge {
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 12px;
        }

        .aman { background: #bfdbfe; color: #1e3a8a; }
        .menipis { background: #fef08a; color: #854d0e; }
        .kritis { background: #fecaca; color: #991b1b; }

        /* Action */
        .aksi a, .aksi button {
            font-size: 12px;
            padding: 5px 8px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .edit {
            background: #60a5fa;
            color: white;
        }

        .edit:hover {
            background: #3b82f6;
        }

        .hapus {
            background: #ef4444;
            color: white;
        }

        .hapus:hover {
            background: #dc2626;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #888;
        }
    </style>

    <div class="container">

        <div class="header">
            <h2 class="text-2xl font-bold text-blue-700 mb-4">Data Barang</h2>
            <a href="/admin/barang/create" class="btn">+ Tambah</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Supplier</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barang as $item)
                    @php
                        $stok = $item->stok;
                        $cls = $stok > 50 ? 'aman' : ($stok > 10 ? 'menipis' : 'kritis');
                    @endphp
                    <tr>
                        <td>{{ $item->id_unique }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->nama_barang }}</td>
                        <td>Rp {{ number_format($item->harga) }}</td>
                        <td>
                            <span class="badge {{ $cls }}">{{ $stok }}</span>
                        </td>
                        <td>{{ $item->supplier->nama }}</td>
                        <td class="aksi">
                            <a href="{{ route('barang.edit', $item->id) }}" class="edit">Edit</a>

                            <form action="{{ route('barang.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="hapus" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Tidak ada data
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection