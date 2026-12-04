@extends('layouts.app')

@section('title', 'Tambah RAB')
@section('page-title', 'Tambah RAB Proyek')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Tambah RAB</h5>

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

    <form action="{{ route('rab-items.store') }}"
          method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label class="form-label">Pilih Proyek</label>
            <select name="project_id" class="form-select" required>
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
            <label class="form-label">Kategori</label>
            <select name="rab_category_id" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('rab_category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }} ({{ $category->jenis }})
                    </option>
                @endforeach
            </select>
            @error('rab_category_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Item</label>
            <input type="text"
                   name="nama_item"
                   class="form-control"
                   value="{{ old('nama_item') }}"
                   placeholder="Contoh: Besi Hollow 4x4"
                   required>
            @error('nama_item')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Volume</label>
                <input type="number"
                       name="volume"
                       class="form-control"
                       value="{{ old('volume') }}"
                       min="0.01"
                       step="0.01"
                       required>
                @error('volume')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Satuan</label>
                <input type="text"
                       name="satuan"
                       class="form-control"
                       value="{{ old('satuan') }}"
                       placeholder="Batang, meter, unit"
                       required>
                @error('satuan')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number"
                       name="harga_satuan"
                       class="form-control"
                       value="{{ old('harga_satuan') }}"
                       min="0"
                       step="0.01"
                       required>
                @error('harga_satuan')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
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

        <button type="submit" class="btn btn-dark">Simpan RAB</button>
        <a href="{{ route('rab-items.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

@endsection