@extends('layouts.app')

@section('title', 'Edit Proyek')
@section('page-title', 'Edit Proyek')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Edit Proyek</h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project) }}"
          method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Nama Proyek</label>
                <input type="text" name="nama_proyek"
                       class="form-control"
                       value="{{ old('nama_proyek', $project->nama_proyek) }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan"
                       class="form-control"
                       value="{{ old('nama_pelanggan', $project->nama_pelanggan) }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor HP Pelanggan</label>
                <input type="text" name="no_hp"
                       class="form-control"
                       value="{{ old('no_hp', $project->no_hp) }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Lokasi Proyek</label>
                <input type="text" name="lokasi"
                       class="form-control"
                       value="{{ old('lokasi', $project->lokasi) }}"
                       required>
            </div>

            <div class="col-12">
                <label class="form-label">Alamat Pelanggan</label>
                <textarea name="alamat_pelanggan"
                          class="form-control" rows="2">{{ old('alamat_pelanggan', $project->alamat_pelanggan) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Deskripsi Proyek</label>
                <textarea name="deskripsi"
                          class="form-control" rows="3">{{ old('deskripsi', $project->deskripsi) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai"
                       class="form-control"
                       value="{{ old('tanggal_mulai', $project->tanggal_mulai?->format('Y-m-d')) }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai"
                       class="form-control"
                       value="{{ old('tanggal_selesai', $project->tanggal_selesai?->format('Y-m-d')) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Status Proyek</label>
                <select name="status" class="form-select" required>
                    @foreach(['Perencanaan', 'Berjalan', 'Selesai', 'Dibatalkan'] as $status)
                        <option value="{{ $status }}"
                            {{ old('status', $project->status) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-dark">
                Simpan Perubahan
            </button>

            <a href="{{ route('projects.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection