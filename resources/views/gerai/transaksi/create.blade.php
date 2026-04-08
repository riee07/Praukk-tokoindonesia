@extends('layouts.gerai-sidebar')

@section('content')
<div class="p-6 max-w-xl mx-auto">

    <h2 class="text-2xl font-bold text-blue-700 mb-4">Tambah Transaksi</h2>

    {{-- ERROR --}}
    @if($errors->any())
        <div class="mb-4 bg-red-100 text-red-600 p-3 rounded">
            @foreach($errors->all() as $e)
                <p>{{ $e }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('transaksi.store') }}" method="POST"
          class="bg-white p-5 rounded-xl shadow space-y-4">
        @csrf

        {{-- GERAI --}}
        <div>
            <label class="block text-sm mb-1">Gerai</label>
            <select name="id_gerai" id="gerai" class="w-full border p-2 rounded">
                <option value="">-- pilih gerai --</option>
                @foreach($gerai as $g)
                    <option value="{{ $g->id }}">{{ $g->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- BARANG --}}
        <div>
            <label class="block text-sm mb-1">Barang</label>
            <select name="id_barang" id="barang" class="w-full border p-2 rounded">
                <option value="">-- pilih barang --</option>
            </select>
        </div>

        {{-- INFO STOK --}}
        <div id="info-stok" class="text-sm text-gray-600"></div>

        {{-- JUMLAH --}}
        <div>
            <label class="block text-sm mb-1">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah"
                class="w-full border p-2 rounded">
        </div>

        {{-- HARGA --}}
        <div>
            <label class="block text-sm mb-1">Harga</label>
            <input type="number" name="harga" id="harga"
                class="w-full border p-2 rounded bg-gray-100" readonly>
        </div>

        {{-- TOTAL --}}
        <div>
            <label class="block text-sm mb-1">Total</label>
            <input type="text" id="total"
                class="w-full border p-2 rounded bg-gray-100" readonly>
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>

    </form>
</div>

{{-- SCRIPT --}}
<script>
const gerai = document.getElementById('gerai');
const barang = document.getElementById('barang');
const jumlah = document.getElementById('jumlah');
const harga = document.getElementById('harga');
const total = document.getElementById('total');
const info = document.getElementById('info-stok');

// 🔥 load barang berdasarkan gerai
gerai.addEventListener('change', function() {
    let geraiId = this.value;

    fetch(`/gerai/get-barang/${geraiId}`)
        .then(res => res.json())
        .then(data => {
            barang.innerHTML = '<option value="">-- pilih barang --</option>';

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
});

// 🔥 saat pilih barang
barang.addEventListener('change', function() {
    let selected = this.options[this.selectedIndex];

    let hrg = selected.dataset.harga;
    let stok = selected.dataset.stok;

    harga.value = hrg;
    info.innerText = "Stok tersedia: " + stok;

    jumlah.max = stok;
});

// 🔥 hitung total otomatis
jumlah.addEventListener('input', function() {
    let hrg = harga.value || 0;
    let jml = this.value || 0;

    total.value = jml * hrg;

    let stok = barang.options[barang.selectedIndex]?.dataset.stok;

    if (parseInt(jml) > parseInt(stok)) {
        this.value = stok;
        alert("Jumlah melebihi stok!");
    }
});

gerai.addEventListener('change', function() {
    let geraiId = this.value;

    fetch(`/gerai/get-barang/${geraiId}`)
        .then(res => res.json())
        .then(data => {
            barang.innerHTML = '';
            info.innerText = '';

            // 🔥 kalau tidak ada distribusi
            if (data.length === 0) {
                barang.innerHTML = `<option value="">-- tidak ada barang --</option>`;
                info.innerText = "⚠️ Gerai ini belum memiliki distribusi barang";
                barang.disabled = true;
                return;
            }

            // 🔥 kalau ada data
            barang.disabled = false;
            barang.innerHTML = '<option value="">-- pilih barang --</option>';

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
});
</script>

@endsection