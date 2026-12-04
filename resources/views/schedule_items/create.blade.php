@extends('layouts.app')

@section('title', 'Tambah Jadwal')
@section('page-title', 'Tambah Jadwal Pekerjaan')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Tambah Jadwal</h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('schedule-items.store') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label">Pilih Proyek</label>
            <select name="project_id" class="form-select">
                <option value="">-- Pilih Proyek --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                        {{ old('project_id') == $project->id ? 'selected' : '' }}>
                        {{ $project->kode_proyek }} - {{ $project->nama_proyek }}
                    </option>
                @endforeach
            </select>
            @error('project_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Pekerjaan</label>
            <input type="text"
                   name="nama_pekerjaan"
                   class="form-control"
                   value="{{ old('nama_pekerjaan') }}"
                   placeholder="Contoh: Pembuatan rangka kanopi">
            @error('nama_pekerjaan')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date"
                       name="tanggal_mulai"
                       class="form-control"
                       value="{{ old('tanggal_mulai') }}">
                @error('tanggal_mulai')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date"
                       name="tanggal_selesai"
                       class="form-control"
                       value="{{ old('tanggal_selesai') }}">
                @error('tanggal_selesai')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Pekerjaan</label>
            <select name="status" class="form-select">
                <option value="Belum Dimulai" {{ old('status', 'Belum Dimulai') == 'Belum Dimulai' ? 'selected' : '' }}>Belum Dimulai</option>
                <option value="Berjalan" {{ old('status') == 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            @error('status')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Progres Pekerjaan (%)</label>
            <input type="number"
                   name="progres"
                   class="form-control"
                   value="{{ old('progres', 0) }}"
                   min="0"
                   max="100">
            @error('progres')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan"
                      class="form-control"
                      rows="3">{{ old('keterangan') }}</textarea>
            @error('keterangan')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark">Simpan Jadwal</button>
        <a href="{{ route('schedule-items.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

@endsection