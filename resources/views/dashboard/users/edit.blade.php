@extends('dashboard.layouts.main')

@section('container')
    <h1 class="h2">Edit User</h1>

    {{-- Notifikasi Sukses --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user->username) }}" required>
            @error('username')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password (opsional)</label>
            {{-- Tambahkan class 'is-invalid' jika ada error pada password --}}
            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            {{-- Pesan error untuk 'confirmed' akan muncul di bawah input 'password' --}}
        </div>

        <div class="form-check mb-2">
            <input type="checkbox" name="is_admin" id="is_admin" class="form-check-input"
                   value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}>
            <label for="is_admin" class="form-check-label">Beri akses Admin?</label>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_superadmin" id="is_superadmin" class="form-check-input"
                   value="1" {{ old('is_superadmin', $user->is_superadmin) ? 'checked' : '' }}>
            <label for="is_superadmin" class="form-check-label">Beri akses Superadmin?</label>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>

    {{-- Hapus akun user lain --}}
    @if (auth()->user()->id !== $user->id)
        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="mt-3"
              onsubmit="return confirm('Yakin ingin menghapus user ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus Akun</button>
        </form>
    @endif
@endsection