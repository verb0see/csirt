@extends('dashboard.layouts.main')

@section('container')
<h1 class="h2 mb-4">Tambah User Baru</h1>

<form action="{{ route('users.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="text" id="name" name="name" class="form-control" required value="{{ old('name') }}">
    </div>

    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" id="username" name="username" class="form-control" required value="{{ old('username') }}">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" required value="{{ old('email') }}">
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
    </div>

    <div class="form-check mb-2">
        <input type="checkbox" name="is_admin" id="is_admin" class="form-check-input" value="1">
        <label for="is_admin" class="form-check-label">Beri akses Admin?</label>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="is_superadmin" id="is_superadmin" class="form-check-input" value="1">
        <label for="is_superadmin" class="form-check-label">Beri akses Superadmin?</label>
    </div>


    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
