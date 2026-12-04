@extends('layouts.app')

@section('title', 'Detail Proyek')
@section('page-title', 'Detail Proyek')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">{{ $project->nama_proyek }}</h4>
            <span class="text-muted">{{ $project->kode_proyek }}</span>
        </div>

        <span class="badge bg-secondary fs-6">
            {{ $project->status }}
        </span>
    </div>

    <h5 class="fw-bold border-bottom pb-2">Informasi Proyek</h5>

    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <strong>Nama Pelanggan</strong>
            <p>{{ $project->nama_pelanggan }}</p>
        </div>

        <div class="col-md-6">
            <strong>Nomor HP</strong>
            <p>{{ $project->no_hp }}</p>
        </div>

        <div class="col-md-6">
            <strong>Alamat Pelanggan</strong>
            <p>{{ $project->alamat_pelanggan ?? '-' }}</p>
        </div>

        <div class="col-md-6">
            <strong>Lokasi Proyek</strong>
            <p>{{ $project->lokasi }}</p>
        </div>

        <div class="col-md-6">
            <strong>Tanggal Mulai</strong>
            <p>{{ $project->tanggal_mulai->format('d-m-Y') }}</p>
        </div>

        <div class="col-md-6">
            <strong>Tanggal Selesai</strong>
            <p>{{ $project->tanggal_selesai?->format('d-m-Y') ?? '-' }}</p>
        </div>

        <div class="col-12">
            <strong>Deskripsi Proyek</strong>
            <p>{{ $project->deskripsi ?? '-' }}</p>
        </div>
    </div>

    <hr>

    <h5 class="fw-bold mb-3">Daftar RAB Proyek</h5>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Item</th>
                    <th>Kategori</th>
                    <th>Volume</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rabItems as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_item }}</td>
                        <td>{{ $item->category->nama_kategori ?? '-' }}</td>
                        <td>{{ number_format($item->volume, 2, ',', '.') }} {{ $item->satuan }}</td>
                        <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada rincian RAB untuk proyek ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end mt-3">
        <div class="card bg-light p-3" style="min-width: 280px;">
            <span class="text-muted">Total Anggaran Proyek</span>
            <h4 class="fw-bold text-success mb-0">
                Rp {{ number_format($totalRab, 0, ',', '.') }}
            </h4>
        </div>
    </div>

    <hr>

    <div class="mt-2">
        <a href="{{ route('projects.edit', $project) }}"
           class="btn btn-warning">
            Edit Proyek
        </a>

        <a href="{{ route('projects.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

</div>

@endsection