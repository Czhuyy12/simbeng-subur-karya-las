@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal Pekerjaan')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Edit Jadwal</h5>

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

    <form action="{{ route('schedule-items.update', $scheduleItem) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Pilih Proyek</label>
            <select name="project_id" class="form-select">
                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                        {{ old('project_id', $scheduleItem->project_id) == $project->id ? 'selected' : '' }}>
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
                   value="{{ old('nama_pekerjaan', $scheduleItem->nama_pekerjaan) }}">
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
                       value="{{ old('tanggal_mulai', $scheduleItem->tanggal_mulai->format('Y-m-d')) }}">
                @error('tanggal_mulai')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date"
                       name="tanggal_selesai"
                       class="form-control"
                       value="{{ old('tanggal_selesai', $scheduleItem->tanggal_selesai->format('Y-m-d')) }}">
                @error('tanggal_selesai')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Pekerjaan</label>
            <select name="status" class="form-select">
                @foreach(['Belum Dimulai', 'Berjalan', 'Selesai'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $scheduleItem->status) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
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
                   value="{{ old('progres', $scheduleItem->progres) }}"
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
                      rows="3">{{ old('keterangan', $scheduleItem->keterangan) }}</textarea>
            @error('keterangan')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
        <a href="{{ route('schedule-items.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection