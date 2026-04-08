@extends('layouts.admin-sidebar')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="p-6">

    <h2 class="text-2xl font-bold text-blue-700 mb-4">Data Transaksi</h2>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-2">No</th>
                    <th class="px-4 py-2">Kode</th>
                    <th class="px-4 py-2">Barang</th>
                    <th class="px-4 py-2">Jumlah</th>
                    <th class="px-4 py-2">Harga</th>
                    <th class="px-4 py-2">Total</th>
                    <th class="px-4 py-2">Gerai</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksi as $key => $t)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $key + 1 }}</td>
                    <td class="px-4 py-2 font-semibold">{{ $t->kode_transaksi }}</td>
                    <td class="px-4 py-2">{{ $t->barang->nama_barang ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $t->jumlah }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 font-bold text-green-600">
                        Rp {{ number_format($t->total, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-2">{{ $t->gerai->nama ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-gray-500">
                        Data transaksi belum ada
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
@endsection