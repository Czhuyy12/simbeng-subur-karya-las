@extends('layouts.app')

@section('title', 'Tambah Kategori RAB')
@section('page-title', 'Tambah Kategori RAB')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Tambah Kategori</h5>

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

    <form action="{{ route('rab-categories.store') }}"
          method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   value="{{ old('nama_kategori') }}"
                   placeholder="Contoh: Besi Hollow"
                   required>

            @error('nama_kategori')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kategori</label>
            <select name="jenis" class="form-select" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="Material" {{ old('jenis') == 'Material' ? 'selected' : '' }}>Material</option>
                <option value="Jasa" {{ old('jenis') == 'Jasa' ? 'selected' : '' }}>Jasa</option>
            </select>

            @error('jenis')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="3"
                      placeholder="Keterangan kategori (opsional)">{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark">Simpan</button>
        <a href="{{ route('rab-categories.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

@endsection