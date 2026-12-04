@extends('layouts.app')

@section('title', 'Data Proyek')
@section('page-title', 'Data Proyek')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Proyek</h4>
        <p class="text-muted mb-0">Daftar proyek bengkel las listrik.</p>
    </div>

    <a href="{{ route('projects.create') }}"
       class="btn text-white fw-semibold"
       style="background-color: var(--primary); border-color: var(--primary); border-radius: 9px; padding: 9px 16px;">
        + Tambah Proyek
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Proyek</th>
                    <th>Nama Proyek</th>
                    <th>Pelanggan</th>
                    <th>Tanggal Mulai</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td>{{ $projects->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold text-nowrap">{{ $project->kode_proyek }}</td>
                        <td>{{ $project->nama_proyek }}</td>
                        <td>{{ $project->nama_pelanggan }}</td>
                        <td class="text-nowrap">{{ $project->tanggal_mulai->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">
                                {{ $project->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1 flex-nowrap">
                                <a href="{{ route('projects.show', $project) }}"
                                   class="btn btn-info btn-sm text-white">
                                    Detail
                                </a>

                                <a href="{{ route('projects.edit', $project) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('projects.destroy', $project) }}"
                                      method="POST"
                                      class="d-inline m-0"
                                      onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data proyek.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($projects->hasPages())
        <div class="mt-3">
            {{ $projects->links() }}
        </div>
    @endif
</div>

@endsection