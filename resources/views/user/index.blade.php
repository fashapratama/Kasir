@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@section('content')
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold">Daftar Pengguna</h2>
        <a href="{{ route('users.create') }}" class="btn btn-tambah">+ Tambah Pengguna</a>
    </div>

    @if(session('success'))
        <div class="text-green-600 mt-4">{{ session('success') }}</div>
    @endif

    <table class="w-full mt-6 border-collapse shadow rounded-lg overflow-hidden bg-white">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr class="border-b">
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-edit">Edit</a>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="no-data">Tidak ada pengguna.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
