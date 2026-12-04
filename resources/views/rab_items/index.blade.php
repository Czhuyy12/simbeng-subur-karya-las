@extends('layouts.app')

@section('title', 'Rincian RAB')
@section('page-title', 'Rincian RAB')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Rincian RAB</h4>
        <p class="text-muted mb-0">Daftar rincian material dan jasa pada setiap proyek.</p>
    </div>

    <a href="{{ route('rab-items.create') }}"
       class="btn text-white fw-semibold"
       style="background-color: var(--primary); border-color: var(--primary); border-radius: 9px; padding: 9px 16px;">
        + Tambah RAB
    </a>
</div>

<div class="card p-4">

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Proyek</th>
                    <th>Nama Item</th>
                    <th>Kategori</th>
                    <th class="text-end">Volume</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $loop->iteration + ($items->currentPage() - 1) * $items->perPage() }}</td>
                    <td>{{ $item->project->nama_proyek }}</td>
                    <td class="fw-medium">{{ $item->nama_item }}</td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            {{ $item->category->nama_kategori }}
                        </span>
                    </td>
                    <td class="text-end text-nowrap">{{ $item->volume }} {{ $item->satuan }}</td>
                    <td class="text-end text-nowrap">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-end text-nowrap fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1 flex-nowrap">
                            <a href="{{ route('rab-items.show', $item) }}"
                               class="btn btn-sm btn-info text-white">Detail</a>

                            <a href="{{ route('rab-items.edit', $item) }}"
                               class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('rab-items.destroy', $item) }}"
                                  method="POST"
                                  class="d-inline m-0"
                                  onsubmit="return confirm('Yakin ingin menghapus item RAB ini?')">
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
                    <td colspan="8" class="text-center text-muted py-4">
                        Belum ada data RAB proyek.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 pt-3 border-top">
        <div>
            <h5 class="fw-bold mb-1">Total Keseluruhan RAB</h5>
            <small class="text-muted">Akumulasi seluruh item RAB</small>
        </div>

        <h4 class="fw-bold text-success mb-0 text-nowrap">
            Rp {{ number_format($totalRab, 0, ',', '.') }}
        </h4>
    </div>

    @if($items->hasPages())
        <div class="mt-3">
            {{ $items->links() }}
        </div>
    @endif

</div>

@endsection