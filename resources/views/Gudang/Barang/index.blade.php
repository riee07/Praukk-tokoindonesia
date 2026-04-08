@extends('layouts.sidebar-gudang')

@section('content')
<div>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .container {
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            align-items: center;
        }

        h2 {
            margin: 0;
            color: #1e3a8a;
        }

        /* Search */
        .search input {
            padding: 8px;
            border: 1px solid #cbd5f5;
            border-radius: 6px;
        }

        .search button {
            padding: 8px 12px;
            border: none;
            background: #3b82f6;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .search button:hover {
            background: #2563eb;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #3b82f6;
            color: white;
        }

        tr:hover {
            background: #f1f5f9;
        }

        /* Badge */
        .badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
        }

        .aman { background: #bfdbfe; color: #1e3a8a; }
        .menipis { background: #fde68a; color: #92400e; }
        .kritis { background: #fecaca; color: #991b1b; }

        .empty {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

        p {
            color: #475569;
        }
    </style>

    <div class="container">

        <div class="header">
            <h2 class="text-2xl font-bold text-blue-700 mb-4">Data Barang</h2>

            <form method="GET" class="search">
                <input type="text" name="search" placeholder="Cari barang..." value="{{ $search }}">
                <button type="submit">Cari</button>
            </form>
        </div>

        @if($search)
            <p>Hasil untuk: <b>{{ $search }}</b> ({{ $barang->count() }})</p>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Supplier</th>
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
                            <span class="badge {{ $cls }}">
                                {{ $stok }}
                            </span>
                        </td>
                        <td>{{ $item->supplier->nama }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection