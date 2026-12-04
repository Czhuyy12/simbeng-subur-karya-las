@extends('layouts.app')

@section('title', 'Tambah Akun')
@section('page-title', 'Tambah Akun')

@section('content')

<div class="card border-0 shadow-sm p-4">
    <h5 class="fw-bold mb-3">Form Tambah Akun Pengguna</h5>

    <form action="{{ route('users.store') }}" method="POST" autocomplete="off">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Pengguna</label>
            <input type="text" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Masukkan nama pengguna"
                   autocomplete="off" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Masukkan email"
                   autocomplete="off" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter"
                       autocomplete="new-password" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="togglePassword('password', this)">👁</button>
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <div class="input-group">
                <input type="password" id="password_confirmation"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Ulangi password"
                       autocomplete="new-password" required>
                <button type="button" class="btn btn-outline-secondary"
                        onclick="togglePassword('password_confirmation', this)">👁</button>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Pengguna</label>
            <select name="role"
                    class="form-select @error('role') is-invalid @enderror"
                    required>
                <option value="">Pilih Jenis Pengguna</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="operator" {{ old('role') == 'operator' ? 'selected' : '' }}>Operator Bengkel</option>
            </select>
            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan Akun</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = '🙈';
        } else {
            input.type = 'password';
            button.textContent = '👁';
        }
    }
</script>

@endsection