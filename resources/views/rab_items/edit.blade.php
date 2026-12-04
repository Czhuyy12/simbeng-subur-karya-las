@extends('layouts.app')

@section('title', 'Edit RAB')
@section('page-title', 'Edit RAB Proyek')

@section('content')

<div class="card p-4">
    <h5 class="fw-bold mb-4">Form Edit RAB</h5>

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

    <form action="{{ route('rab-items.update', $rabItem) }}"
          method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Pilih Proyek</label>
            <select name="project_id" class="form-select" required>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                        {{ old('project_id', $rabItem->project_id) == $project->id ? 'selected' : '' }}>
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
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('rab_category_id', $rabItem->rab_category_id) == $category->id ? 'selected' : '' }}>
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
            <input type="text" name="nama_item" class="form-control"
                value="{{ old('nama_item', $rabItem->nama_item) }}" required>
            @error('nama_item')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Volume</label>
                <input type="number" step="0.01" min="0.01"
                    name="volume" class="form-control"
                    value="{{ old('volume', $rabItem->volume) }}" required>
                @error('volume')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Satuan</label>
                <input type="text" name="satuan" class="form-control"
                    value="{{ old('satuan', $rabItem->satuan) }}" required>
                @error('satuan')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Harga Satuan (Rp)</label>
                <input type="number" step="0.01" min="0"
                    name="harga_satuan" class="form-control"
                    value="{{ old('harga_satuan', $rabItem->harga_satuan) }}" required>
                @error('harga_satuan')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $rabItem->keterangan) }}</textarea>
            @error('keterangan')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('rab-items.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection