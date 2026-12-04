@extends('layouts.app')

@section('title', 'Jadwal Pekerjaan')
@section('page-title', 'Jadwal Pekerjaan')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Jadwal Pekerjaan</h4>
        <p class="text-muted mb-0">Pantau waktu pelaksanaan dan progres pekerjaan bengkel las.</p>
    </div>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('schedule-items.create') }}"
           class="btn text-white fw-semibold"
           style="background-color: var(--primary); border-color: var(--primary); border-radius: 9px; padding: 9px 16px;">
            + Tambah Jadwal
        </a>
    @endif
</div>

<div class="card p-4">

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Proyek</th>
                    <th>Nama Pekerjaan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th style="min-width: 165px;">Progres</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($schedules as $schedule)
                <tr>
                    <td>{{ $loop->iteration + ($schedules->currentPage() - 1) * $schedules->perPage() }}</td>
                    <td>{{ $schedule->project->nama_proyek }}</td>
                    <td class="fw-medium">{{ $schedule->nama_pekerjaan }}</td>
                    <td class="text-nowrap">{{ $schedule->tanggal_mulai->format('d-m-Y') }}</td>
                    <td class="text-nowrap">{{ $schedule->tanggal_selesai->format('d-m-Y') }}</td>
                    <td>
                        @if ($schedule->status == 'Selesai')
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                        @elseif ($schedule->status == 'Berjalan')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Berjalan</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Belum Dimulai</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1 rounded-pill" style="height: 8px; background-color: #e4e4e7;">
                                <div class="progress-bar rounded-pill"
                                     role="progressbar"
                                     style="width: {{ $schedule->progres }}%; background-color: {{ $schedule->progres == 100 ? '#16a34a' : 'var(--primary)' }};"
                                     aria-valuenow="{{ $schedule->progres }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">
                                </div>
                            </div>
                            <span class="fw-semibold small text-nowrap">{{ $schedule->progres }}%</span>
                        </div>
                    </td>

                    <td class="text-end">
                        <div class="d-inline-flex gap-1 flex-nowrap">
                            <a href="{{ route('schedule-items.show', $schedule) }}"
                               class="btn btn-sm btn-info text-white">Detail</a>

                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('schedule-items.edit', $schedule) }}"
                                   class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('schedule-items.destroy', $schedule) }}"
                                      method="POST"
                                      class="d-inline m-0"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>

                            @elseif(auth()->user()->role === 'operator')
                                <a href="{{ route('schedule-items.edit-progress', $schedule) }}"
                                   class="btn btn-sm btn-success">
                                    Perbarui Progres
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        Belum ada jadwal pekerjaan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($schedules->hasPages())
        <div class="mt-3">
            {{ $schedules->links() }}
        </div>
    @endif

</div>

@endsection