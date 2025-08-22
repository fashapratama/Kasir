@extends('layout')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-2xl ring-1 ring-gray-200 space-y-6">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">✏️ Edit Produk</h1>

    <form action="{{ route('produk.update', $produk->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700 font-medium mb-1">Nama Produk</label>
            <input type="text" name="nama" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-200" value="{{ $produk->nama }}" required>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Harga</label>
            <input type="number" name="harga" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-200" value="{{ $produk->harga }}" required>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Stok</label>
            <input type="number" name="stok" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none transition duration-200" value="{{ $produk->stok }}" required>
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('produk.index') }}" class="inline-block px-4 py-2 text-sm font-semibold text-gray-600 hover:text-blue-600 transition duration-200">Batal</a>
            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow transition duration-200">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
