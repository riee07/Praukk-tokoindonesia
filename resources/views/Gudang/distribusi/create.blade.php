@extends('layouts.sidebar-gudang')

@section('content')
<div class="p-6 max-w-xl mx-auto">

    <h2 class="text-2xl font-bold text-blue-700 mb-4">Tambah Distribusi</h2>

    {{-- ERROR --}}
    @if($errors->any())
        <div class="mb-4 bg-red-100 text-red-600 p-3 rounded">
            @foreach($errors->all() as $e)
                <p>{{ $e }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('distribusi.store') }}" method="POST" class="bg-white p-5 rounded-xl shadow space-y-4">
        @csrf

        {{-- BARANG --}}
        <div>
            <label class="block text-sm mb-1">Pilih Barang</label>
            <select name="id_barang" id="barang" class="w-full border p-2 rounded">
                @foreach($barang as $b)
                    <option value="{{ $b->id }}" data-stok="{{ $b->stok }}">
                        {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- INFO STOK --}}
        <div class="text-sm text-gray-600" id="info-stok"></div>

        {{-- KODE --}}
        <div>
            <label class="block text-sm mb-1">Kode Barang</label>
            <input type="text" name="kode_barang"
                value="BR-{{ now()->format('YmdHis') }}"
                class="w-full border p-2 rounded bg-gray-100"
                readonly>
        </div>

        {{-- JUMLAH --}}
        <div>
            <label class="block text-sm mb-1">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah"
                class="w-full border p-2 rounded"
                placeholder="Masukkan jumlah">
        </div>

        {{-- HARGA --}}
        <div>
            <label class="block text-sm mb-1">Harga</label>
            <input type="number" name="harga"
                class="w-full border p-2 rounded"
                placeholder="Masukkan harga">
        </div>

        {{-- GERAI --}}
        <div>
            <label class="block text-sm mb-1">Gerai</label>
            <select name="id_gerai" class="w-full border p-2 rounded">
                <option value="">-- Pilih Gerai --</option>
                @foreach($gerai as $g)
                    <option value="{{ $g->id }}">
                        {{ $g->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- BUTTON --}}
        <div class="flex gap-2">
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>

            <a href="{{ route('distribusi.index') }}"
                class="px-4 py-2 border rounded text-gray-600">
                Batal
            </a>
        </div>

    </form>
</div>

{{-- SCRIPT --}}
<script>
    const barang = document.getElementById('barang');
    const info = document.getElementById('info-stok');
    const jumlah = document.getElementById('jumlah');

    function updateStok() {
        let stok = barang.options[barang.selectedIndex].dataset.stok;
        info.innerText = "Stok tersedia: " + stok;

        // 🔥 batasi input jumlah
        jumlah.max = stok;
    }

    // 🔥 validasi realtime
    jumlah.addEventListener('input', function () {
        let stok = barang.options[barang.selectedIndex].dataset.stok;

        if (parseInt(this.value) > parseInt(stok)) {
            this.value = stok;
            alert("Jumlah melebihi stok!");
        }
    });

    barang.addEventListener('change', updateStok);
    updateStok();

    .then(data => {
    let barang = document.getElementById('barang');
    barang.innerHTML = '<option value="">-- pilih barang --</option>';

    if (data.length === 0) {
        barang.innerHTML += `<option disabled>Tidak ada barang (belum di-approve)</option>`;
        return;
    }

    data.forEach(item => {
        barang.innerHTML += `
            <option value="${item.id_barang}" 
                data-harga="${item.harga}" 
                data-stok="${item.jumlah}">
                ${item.barang.nama_barang} (Stok: ${item.jumlah})
            </option>
        `;
    });
});
</script>

@endsection