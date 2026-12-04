@extends('layouts.app')

@section('title', 'Tambah Proyek')
@section('page-title', 'Tambah Proyek')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Tambah Proyek</h5>

    <form action="{{ route('projects.store') }}" method="POST" novalidate>
        @csrf

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Nama Proyek</label>
                <input type="text" name="nama_proyek"
                       class="form-control"
                       value="{{ old('nama_proyek') }}"
                       placeholder="Contoh: Pembuatan Pagar Besi"
                       required>
                @error('nama_proyek')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan"
                       class="form-control"
                       value="{{ old('nama_pelanggan') }}"
                       required>
                @error('nama_pelanggan')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor HP Pelanggan</label>
                <input type="text" name="no_hp"
                       class="form-control"
                       value="{{ old('no_hp') }}"
                       required>
                @error('no_hp')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Lokasi Proyek</label>
                <input type="text" name="lokasi"
                       class="form-control"
                       value="{{ old('lokasi') }}"
                       required>
                @error('lokasi')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Alamat Pelanggan</label>
                <textarea name="alamat_pelanggan"
                          class="form-control" rows="2">{{ old('alamat_pelanggan') }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Deskripsi Proyek</label>
                <textarea name="deskripsi"
                          class="form-control" rows="3"
                          placeholder="Jelaskan pekerjaan yang akan dilakukan">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai"
                       class="form-control"
                       value="{{ old('tanggal_mulai') }}"
                       required>
                @error('tanggal_mulai')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai"
                       class="form-control"
                       value="{{ old('tanggal_selesai') }}">
                @error('tanggal_selesai')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Status Proyek</label>
                <select name="status" class="form-select" required>
                    <option value="Perencanaan"
                        {{ old('status') == 'Perencanaan' ? 'selected' : '' }}>
                        Perencanaan
                    </option>
                    <option value="Berjalan"
                        {{ old('status') == 'Berjalan' ? 'selected' : '' }}>
                        Berjalan
                    </option>
                    <option value="Selesai"
                        {{ old('status') == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                    <option value="Dibatalkan"
                        {{ old('status') == 'Dibatalkan' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>
                @error('status')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-dark">
                Simpan Proyek
            </button>

            <a href="{{ route('projects.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection