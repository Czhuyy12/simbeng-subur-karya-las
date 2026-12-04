@extends('layouts.app')

@section('title', 'Detail RAB')
@section('page-title', 'Detail RAB Proyek')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Informasi Item RAB</h5>

    <div class="row g-3">
        <div class="col-md-6">
            <strong>Nama Proyek</strong>
            <p>{{ $rabItem->project->nama_proyek }}</p>
        </div>

        <div class="col-md-6">
            <strong>Kode Proyek</strong>
            <p>{{ $rabItem->project->kode_proyek }}</p>
        </div>

        <div class="col-md-6">
            <strong>Nama Item</strong>
            <p>{{ $rabItem->nama_item }}</p>
        </div>

        <div class="col-md-6">
            <strong>Kategori</strong>
            <p>{{ $rabItem->category->nama_kategori }}</p>
        </div>

        <div class="col-md-6">
            <strong>Volume</strong>
            <p>{{ $rabItem->volume }} {{ $rabItem->satuan }}</p>
        </div>

        <div class="col-md-6">
            <strong>Harga Satuan</strong>
            <p>Rp {{ number_format($rabItem->harga_satuan, 0, ',', '.') }}</p>
        </div>

        <div class="col-md-6">
            <strong>Subtotal</strong>
            <h5 class="fw-bold text-success">
                Rp {{ number_format($rabItem->subtotal, 0, ',', '.') }}
            </h5>
        </div>

        <div class="col-12">
            <strong>Keterangan</strong>
            <p>{{ $rabItem->keterangan ?? '-' }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('rab-items.edit', $rabItem) }}"
           class="btn btn-warning">
            Edit RAB
        </a>

        <a href="{{ route('rab-items.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>
</div>

@endsection