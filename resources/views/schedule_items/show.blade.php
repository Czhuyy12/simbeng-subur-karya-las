@extends('layouts.app')

@section('title', 'Detail Jadwal')
@section('page-title', 'Detail Jadwal Pekerjaan')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Informasi Jadwal Pekerjaan</h5>

    <div class="row g-3">
        <div class="col-md-6">
            <strong>Nama Proyek</strong>
            <p>{{ $scheduleItem->project->nama_proyek }}</p>
        </div>

        <div class="col-md-6">
            <strong>Kode Proyek</strong>
            <p>{{ $scheduleItem->project->kode_proyek }}</p>
        </div>

        <div class="col-md-6">
            <strong>Nama Pekerjaan</strong>
            <p>{{ $scheduleItem->nama_pekerjaan }}</p>
        </div>

        <div class="col-md-6">
            <strong>Status</strong>
            <p>{{ $scheduleItem->status }}</p>
        </div>

        <div class="col-md-6">
            <strong>Tanggal Mulai</strong>
            <p>{{ $scheduleItem->tanggal_mulai->format('d-m-Y') }}</p>
        </div>

        <div class="col-md-6">
            <strong>Tanggal Selesai</strong>
            <p>{{ $scheduleItem->tanggal_selesai->format('d-m-Y') }}</p>
        </div>

        <div class="col-md-6">
            <strong>Progres Pekerjaan</strong>

            <div class="d-flex align-items-center gap-2">
                <div class="progress flex-grow-1" style="height: 25px;">
                    <div class="progress-bar bg-success"
                        role="progressbar"
                        style="width: {{ $scheduleItem->progres }}%;"
                        aria-valuenow="{{ $scheduleItem->progres }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                </div>

                <strong>{{ $scheduleItem->progres }}%</strong>
            </div>
        </div>

        <div class="col-12">
            <strong>Keterangan</strong>
            <p>{{ $scheduleItem->keterangan ?? '-' }}</p>
        </div>
    </div>

    <div class="mt-3">

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('schedule-items.edit', $scheduleItem) }}"
           class="btn btn-warning">
            Edit Jadwal
        </a>

    @elseif(auth()->user()->role === 'operator')
        <a href="{{ route('schedule-items.edit-progress', $scheduleItem) }}"
           class="btn btn-success">
            Perbarui Progres
        </a>
    @endif

    <a href="{{ route('schedule-items.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection