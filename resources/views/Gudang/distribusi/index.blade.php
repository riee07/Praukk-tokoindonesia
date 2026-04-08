@extends('layouts.sidebar-gudang')

@section('content')
<div class="p-6">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-blue-700">Data Distribusi</h2>

        <a href="{{ route('distribusi.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + Tambah
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-sm">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 text-left">Kode</th>
                    <th class="p-3 text-left">Barang</th>
                    <th class="p-3 text-left">Jumlah</th>
                    <th class="p-3 text-left">Harga</th>
                    <th class="p-3 text-left">Gerai</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Catatan Admin</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($distribusi as $d)
                    @php
                        $cls = $d->jumlah > 50 ? 'bg-blue-100 text-blue-700' :
                              ($d->jumlah > 10 ? 'bg-yellow-100 text-yellow-700' :
                              'bg-red-100 text-red-700');
                    @endphp

                    <tr class="border-b hover:bg-gray-50 transition">

                        {{-- KODE --}}
                        <td class="p-3 font-semibold">
                            {{ $d->kode_barang }}
                        </td>

                        {{-- BARANG --}}
                        <td class="p-3">
                            {{ $d->barang->nama_barang ?? '-' }}
                        </td>

                        {{-- JUMLAH --}}
                        <td class="p-3">
                            <span class="px-2 py-1 rounded text-xs {{ $cls }}">
                                {{ $d->jumlah }}
                            </span>
                        </td>

                        {{-- HARGA --}}
                        <td class="p-3">
                            Rp {{ number_format($d->harga, 0, ',', '.') }}
                        </td>

                        {{-- GERAI --}}
                        <td class="p-3">
                            {{ $d->gerai->nama ?? '-' }}
                        </td>

                        {{-- STATUS --}}
                        <td class="p-3">
                            @if($d->status == 'pending')
                                <span class="bg-yellow-200 text-yellow-700 px-2 py-1 rounded text-xs">Pending</span>
                            @elseif($d->status == 'approved')
                                <span class="bg-green-200 text-green-700 px-2 py-1 rounded text-xs">Approved</span>
                            @else
                                <span class="bg-red-200 text-red-700 px-2 py-1 rounded text-xs">Rejected</span>
                            @endif
                        </td>

                        {{-- CATATAN ADMIN --}}
                        <td class="p-3 text-gray-600">
                            {{ $d->catatan ?? '-' }}
                        </td>

                        {{-- AKSI --}}
                        <td class="p-3 text-center">
                            <div class="flex justify-center gap-2">

                                @if($d->status == 'pending')
                                    {{-- EDIT --}}
                                    <a href="{{ route('distribusi.edit', $d->id) }}"
                                       class="bg-yellow-400 text-white px-3 py-1 rounded text-xs hover:bg-yellow-500">
                                        Edit
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('distribusi.destroy', $d->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus data?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400 text-xs">Terkunci</span>
                                @endif

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="text-center p-5 text-gray-500">
                            Tidak ada data distribusi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>
@endsection