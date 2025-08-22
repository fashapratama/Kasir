@extends('layouts.app')

@section('content')
<h2>Edit Pengguna</h2>

<form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf @method('PUT')
    <input type="text" name="name" value="{{ $user->name }}" required><br><br>
    <input type="email" name="email" value="{{ $user->email }}" required><br><br>
    <select name="role" required>
        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
        <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
    </select><br><br>
    <button type="submit">Update</button>
</form>
@endsection
