@extends('layout')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-center">✏️ Edit Pelanggan</h2>

    @if ($errors->any())
        <div class="mb-4 text-red-500">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block font-semibold">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $pelanggan->nama) }}" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Telepon</label>
            <input type="text" name="telepon" value="{{ old('telepon', $pelanggan->telepon) }}" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Alamat</label>
            <textarea name="alamat" class="w-full px-4 py-2 border rounded-lg" rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
        </div>

        <button type="submit" class="w-full btn btn-tambah">Simpan Perubahan</button>
    </form>
</div>
@endsection
