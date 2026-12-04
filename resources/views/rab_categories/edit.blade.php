
@extends('layouts.app')

@section('title', 'Edit Kategori RAB')
@section('page-title', 'Edit Kategori RAB')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Edit Kategori</h5>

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

    <form action="{{ route('rab-categories.update', $category) }}"
          method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   value="{{ old('nama_kategori', $category->nama_kategori) }}"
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
                <option value="Material" {{ old('jenis', $category->jenis) == 'Material' ? 'selected' : '' }}>Material</option>
                <option value="Jasa" {{ old('jenis', $category->jenis) == 'Jasa' ? 'selected' : '' }}>Jasa</option>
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
                      rows="3">{{ old('deskripsi', $category->deskripsi) }}</textarea>

            @error('deskripsi')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
        <a href="{{ route('rab-categories.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

@endsection