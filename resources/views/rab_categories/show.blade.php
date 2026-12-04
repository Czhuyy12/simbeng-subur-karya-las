@extends('layouts.app')

@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori RAB')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Informasi Kategori</h5>

    <div class="mb-3">
        <strong>Nama Kategori</strong>
        <p>{{ $category->nama_kategori }}</p>
    </div>

    <div class="mb-3">
        <strong>Jenis Kategori</strong>
        <p>
            <span class="badge {{ $category->jenis == 'Material' ? 'bg-primary' : 'bg-success' }}">
                {{ $category->jenis }}
            </span>
        </p>
    </div>

    <div class="mb-4">
        <strong>Deskripsi</strong>
        <p>{{ $category->deskripsi ?? '-' }}</p>
    </div>

    <a href="{{ route('rab-categories.edit', $category) }}"
       class="btn btn-warning">
        Edit Kategori
    </a>

    <a href="{{ route('rab-categories.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</div>

@endsection