@extends('layouts.app')

@section('title', 'Edit Akun')
@section('page-title', 'Edit Akun')

@section('content')

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold mb-3">Form Edit Akun Pengguna</h5>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Pengguna</label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $user->name) }}"
                   required>

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $user->email) }}"
                   required>

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password Baru</label>
            <input type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Kosongkan jika tidak ingin mengubah password">

            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="form-text">
                Password minimal 8 karakter jika ingin diganti.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru</label>
            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password baru">
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Pengguna</label>
            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="operator" {{ old('role', $user->role) == 'operator' ? 'selected' : '' }}>
                    Operator Bengkel
                </option>
            </select>

            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">
                Simpan Perubahan
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection
