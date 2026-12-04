@extends('layouts.app')

@section('title', 'Kategori RAB')
@section('page-title', 'Kategori RAB')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Kategori RAB</h4>
        <p class="text-muted mb-0">Kelola kategori material dan jasa untuk penyusunan RAB.</p>
    </div>

    <a href="{{ route('rab-categories.create') }}"
       class="btn text-white fw-semibold"
       style="background-color: var(--primary); border-color: var(--primary); border-radius: 9px; padding: 9px 16px;">
        + Tambah Kategori
    </a>
</div>

<div class="card p-4">

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jenis</th>
                    <th>Deskripsi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                    <td class="fw-semibold text-nowrap">{{ $category->nama_kategori }}</td>
                    <td class="text-nowrap">
                        <span class="badge {{ strtolower($category->jenis) === 'material' ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-info-subtle text-info-emphasis border border-info-subtle' }}">
                            {{ $category->jenis }}
                        </span>
                    </td>
                    <td>{{ $category->deskripsi ?? '-' }}</td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1 flex-nowrap">
                            <a href="{{ route('rab-categories.show', $category) }}"
                               class="btn btn-sm btn-info text-white">
                                Detail
                            </a>

                            <a href="{{ route('rab-categories.edit', $category) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('rab-categories.destroy', $category) }}"
                                  method="POST"
                                  class="d-inline m-0"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Belum ada kategori RAB.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="mt-3">
            {{ $categories->links() }}
        </div>
    @endif

</div>

@endsection