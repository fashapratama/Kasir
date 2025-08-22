@extends('layout')

@section('title', 'Registrasi')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-center">📝 Registrasi</h2>

    @if ($errors->any())
        <div class="mb-4 text-red-500">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block font-semibold">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Password</label>
            <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full px-4 py-2 border rounded-lg">
        </div>
        <div>
            <label class="block font-semibold">Role</label>
            <select name="role" class="w-full px-4 py-2 border rounded-lg">
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
            </select>
        </div>
        <button type="submit" class="w-full btn btn-tambah">Daftar</button>
    </form>
</div>
@endsection
