@extends('layouts.gerai-sidebar')

@section('content')
<div class="p-6 max-w-xl mx-auto bg-white rounded shadow">

    <h2 class="text-xl font-bold mb-4 text-blue-700">Edit Transaksi</h2>

    {{-- ERROR --}}
    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-600 rounded">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- GERAI --}}
        <div class="mb-3">
            <label class="block mb-1">Gerai</label>
            <select name="id_gerai" id="gerai" class="w-full border p-2 rounded">
                @foreach($gerai as $g)
                    <option value="{{ $g->id }}"
                        {{ $transaksi->id_gerai == $g->id ? 'selected' : '' }}>
                        {{ $g->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- BARANG --}}
        <div class="mb-3">
            <label class="block mb-1">Barang</label>
            <select name="id_barang" id="barang" class="w-full border p-2 rounded">
                <option value="">-- pilih barang --</option>
            </select>
        </div>

        {{-- INFO --}}
        <div id="info-stok" class="text-sm text-gray-600 mb-2"></div>

        {{-- JUMLAH --}}
        <div class="mb-3">
            <label class="block mb-1">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah"
                value="{{ $transaksi->jumlah }}"
                class="w-full border p-2 rounded">
        </div>

        {{-- HARGA --}}
        <div class="mb-3">
            <label class="block mb-1">Harga</label>
            <input type="number" name="harga" id="harga"
                value="{{ $transaksi->harga }}"
                class="w-full border p-2 rounded">
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Update
        </button>

        <a href="{{ route('transaksi.index') }}"
            class="ml-2 text-gray-600">Kembali</a>

    </form>

</div>

{{-- JS --}}
<script>
const gerai = document.getElementById('gerai');
const barang = document.getElementById('barang');
const info = document.getElementById('info-stok');
const jumlah = document.getElementById('jumlah');

// 🔥 load barang + handle kosong
function loadBarang(geraiId, selectedBarang = null) {
    fetch(`/gerai/get-barang/${geraiId}`)
        .then(res => res.json())
        .then(data => {
            barang.innerHTML = '';
            info.innerText = '';

            // ❌ kalau kosong
            if (data.length === 0) {
                barang.innerHTML = `<option value="">-- tidak ada barang --</option>`;
                info.innerHTML = `<span class="text-red-500">⚠️ Gerai ini belum memiliki distribusi barang</span>`;
                barang.disabled = true;
                return;
            }

            // ✅ kalau ada
            barang.disabled = false;
            barang.innerHTML = '<option value="">-- pilih barang --</option>';

            data.forEach(item => {
                let selected = selectedBarang == item.id_barang ? 'selected' : '';

                barang.innerHTML += `
                    <option value="${item.id_barang}" 
                        data-stok="${item.jumlah}"
                        ${selected}>
                        ${item.barang.nama_barang} (Stok: ${item.jumlah})
                    </option>
                `;
            });

            updateStok();
        });
}

// 🔥 update info stok
function updateStok() {
    let selected = barang.options[barang.selectedIndex];
    let stok = selected?.dataset?.stok;

    if (stok) {
        info.innerText = "Stok tersedia: " + stok;
        jumlah.max = stok;
    }
}

// 🔥 load awal (biar data lama muncul)
loadBarang(gerai.value, {{ $transaksi->id_barang }});

// 🔥 kalau ganti gerai
gerai.addEventListener('change', function() {
    loadBarang(this.value);
});

// 🔥 kalau ganti barang
barang.addEventListener('change', updateStok);

// 🔥 validasi jumlah
jumlah.addEventListener('input', function () {
    let stok = barang.options[barang.selectedIndex]?.dataset?.stok;

    if (parseInt(this.value) > parseInt(stok)) {
        this.value = stok;
        alert("Jumlah melebihi stok!");
    }
});
</script>

@endsection