@extends('layouts.app')

@section('title', 'Perbarui Progres')
@section('page-title', 'Perbarui Progres Pekerjaan')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Pembaruan Progres</h5>

    <div class="mb-3">
        <strong>Nama Proyek</strong>
        <p>{{ $scheduleItem->project->nama_proyek }}</p>
    </div>

    <div class="mb-3">
        <strong>Nama Pekerjaan</strong>
        <p>{{ $scheduleItem->nama_pekerjaan }}</p>
    </div>

    <form action="{{ route('schedule-items.update-progress', $scheduleItem) }}"
          method="POST">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label class="form-label">Status Pekerjaan</label>
            <select name="status" class="form-select" required>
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
                   max="100"
                   required>

            @error('progres')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            Simpan Progres
        </button>

        <a href="{{ route('schedule-items.show', $scheduleItem) }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

@endsection