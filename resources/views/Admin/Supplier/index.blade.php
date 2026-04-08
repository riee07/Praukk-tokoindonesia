@extends('layouts.admin-sidebar')

@section('content')
<div class="supplier-wrap">

    <style>
        .supplier-wrap {
            padding: 24px;
            background: #f9fafb;
            min-height: 100vh;
            font-family: sans-serif;
        }

        .supplier-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .supplier-title {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .btn-tambah {
            padding: 8px 14px;
            border-radius: 6px;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 16px;
            border: 1px solid #e5e7eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            text-align: left;
            padding: 10px;
            background: #f3f4f6;
        }

        td {
            padding: 10px;
            border-top: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f9fafb;
        }

        .btn-edit {
            padding: 5px 10px;
            border-radius: 6px;
            background: #dbeafe;
            color: #1e40af;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-hapus {
            padding: 5px 10px;
            border-radius: 6px;
            background: #fee2e2;
            color: #991b1b;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        .aksi {
            display: flex;
            gap: 6px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #6b7280;
        }
    </style>

    {{-- Header --}}
    <div class="supplier-header">
        <div class="supplier-title">Data Supplier</div>
        <a href="/admin/supplier/create" class="btn-tambah">+ Tambah</a>
    </div>

    {{-- Table --}}
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th>Telp</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($supplier as $item)
                    <tr>
                        <td>{{ $item->id_supplier }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->kota }}</td>
                        <td>{{ $item->telp }}</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('supplier.edit', $item->id) }}" class="btn-edit">Edit</a>

                                <form action="{{ route('supplier.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin?')" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty">
                                Belum ada data supplier
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection