@extends('layout')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="max-w-4xl mx-auto p-8 bg-white rounded-2xl shadow-2xl ring-1 ring-gray-200">

    <h1 class="text-3xl font-extrabold mb-8 text-gray-800">🛒 Tambah Transaksi Baru</h1>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transaksi.storeMultiple') }}" method="POST" class="space-y-8">
        @csrf

      @php
    $today = \Carbon\Carbon::now();
@endphp

@php
    $today = \Carbon\Carbon::now();
@endphp

<div>
    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Transaksi</label>
    <input type="hidden" name="tanggal" value="{{ $today->format('Y-m-d') }}">
    <p class="px-4 py-3 bg-gray-100 rounded-lg border border-gray-300 text-gray-600 select-none cursor-not-allowed">
        {{ $today->translatedFormat('d M Y') }}
    </p>
</div>







        <div>
            <label for="pelanggan_id" class="block text-sm font-semibold text-gray-700 mb-2">Pelanggan (Opsional)</label>
            <select name="pelanggan_id" id="pelanggan_id" 
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}" {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                        {{ $pelanggan->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <hr class="my-6 border-gray-300" />

        <div id="produk-container" class="space-y-6">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Produk & Jumlah</h2>

            <div class="produk-item flex gap-4 items-center">
                <select name="produk_id[]" class="flex-grow rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($produks as $produk)
                        <option value="{{ $produk->id }}" {{ (old('produk_id.0') == $produk->id) ? 'selected' : '' }}>
                            {{ $produk->nama }} (Stok: {{ $produk->stok }})
                        </option>
                    @endforeach
                </select>

                <input type="number" name="jumlah[]" min="1" placeholder="Jumlah" 
                       value="{{ old('jumlah.0', 1) }}" 
                       class="w-24 rounded-lg border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>

                <button type="button" class="btn-remove-produk bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg shadow-lg" title="Hapus produk">&times;</button>
            </div>
        </div>

        <button type="button" id="btn-add-produk" 
                class="inline-flex items-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-lg transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Produk
        </button>

        <div class="pt-6">
            <button type="submit" 
                    class="w-full py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-lg font-extrabold rounded-xl shadow-lg transition duration-200">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>

{{-- Script tambah/hapus input produk --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('produk-container');
        const btnAdd = document.getElementById('btn-add-produk');

        btnAdd.addEventListener('click', () => {
            const produkItems = container.querySelectorAll('.produk-item');
            if (produkItems.length >= 10) {
                alert('Maksimal 10 produk per transaksi.');
                return;
            }

            // Clone first produk-item
            const newProduk = produkItems[0].cloneNode(true);
            // Reset values
            newProduk.querySelector('select').selectedIndex = 0;
            newProduk.querySelector('input').value = 1;
            container.appendChild(newProduk);

            updateRemoveButtons();
        });

        function updateRemoveButtons() {
            const removeButtons = container.querySelectorAll('.btn-remove-produk');
            removeButtons.forEach(btn => {
                btn.style.display = (container.querySelectorAll('.produk-item').length > 1) ? 'inline-block' : 'none';
                btn.onclick = () => {
                    btn.parentElement.remove();
                    updateRemoveButtons();
                };
            });
        }

        updateRemoveButtons();
    });
</script>
@endsection
