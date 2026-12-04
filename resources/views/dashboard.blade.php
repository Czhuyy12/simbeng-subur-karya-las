@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

@php
    $persenSelesai = $totalPekerjaan > 0 ? round(($pekerjaanSelesai / $totalPekerjaan) * 100) : 0;

    // Maksimal 5 jadwal terbaru
    $limaTerbaru = $jadwalTerbaru->take(5);

    // 1 jadwal terakhir yang mencapai progres 100%
    $terakhirSelesai = $jadwalTerbaru->where('progres', 100)->last();

    // Gabungkan tanpa duplikat ID (maksimal 5 terbaru + 1 yang 100% terakhir)
    $itemTampil = $limaTerbaru->when($terakhirSelesai, function ($collection) use ($terakhirSelesai) {
        return $collection->push($terakhirSelesai);
    })->unique('id')->values();

    $countSelesai = $itemTampil->where('status', 'Selesai')->count();
    $countBerjalan = $itemTampil->where('status', 'Berjalan')->count();
    $countBelum = $itemTampil->where('status', '!=', 'Selesai')->where('status', '!=', 'Berjalan')->count();

    $jadwalLabels = $itemTampil->map(function ($item) use ($terakhirSelesai) {
        $label = \Illuminate\Support\Str::limit($item->nama_pekerjaan, 18);
        return ($terakhirSelesai && $item->id === $terakhirSelesai->id)
            ? $label . ' (100%)'
            : $label;
    })->values();

    $jadwalProgress = $itemTampil->pluck('progres')->values();
@endphp

<div class="dashboard-theme">

    {{-- Header Sambutan + Ringkasan Cepat --}}
    <div class="card p-4 mb-4" style="background: linear-gradient(135deg, #ffffff 0%, #fff8f8 100%);">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle mb-2">
                    SIMBENG &bull; SUBUR KARYA LAS
                </span>
                <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h4>
                <p class="text-muted mb-0">
                    Sistem Informasi Manajemen Proyek dan RAB Bengkel Las. Pantau proyek, anggaran, dan jadwal pekerjaan secara terpusat.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                <a href="{{ route('projects.create') }}"
                   class="btn text-white fw-semibold text-nowrap"
                   style="background-color: var(--primary); border-color: var(--primary); border-radius: 9px; padding: 9px 15px;">
                    + Proyek Baru
                </a>
                <a href="{{ route('rab-items.index') }}"
                   class="btn btn-outline-secondary fw-semibold text-nowrap"
                   style="border-radius: 9px; padding: 9px 15px;">
                    Lihat RAB
                </a>
            </div>
        </div>
    </div>

    {{-- Statistik Utama (4 Kartu KPI) --}}
    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="min-w-0">
                        <div class="text-muted small fw-bold text-uppercase">Total Proyek</div>
                        <h3 class="fw-bold mt-2 mb-1">{{ $totalProyek }}</h3>
                    </div>
                    <div class="d-flex align-items-center justify-content-center rounded-3 fw-bold flex-shrink-0"
                         style="width: 40px; height: 40px; background: #fee2e2; color: var(--primary);">
                        ▣
                    </div>
                </div>
                <div class="mt-auto pt-3 border-top">
                    <a href="{{ route('projects.index') }}"
                       class="small fw-semibold text-decoration-none"
                       style="color: var(--primary);">
                        Lihat Data Proyek →
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="min-w-0">
                        <div class="text-muted small fw-bold text-uppercase">Total Anggaran RAB</div>
                        <div class="fw-bold mt-2 mb-1 text-nowrap" style="font-size: clamp(1.1rem, 1.45vw, 1.45rem);">
                            Rp {{ number_format($totalAnggaran, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-center rounded-3 fw-bold flex-shrink-0"
                         style="width: 40px; height: 40px; background: #dcfce7; color: #15803d; font-size: 13px;">
                        Rp
                    </div>
                </div>
                <div class="mt-auto pt-3 border-top">
                    <a href="{{ route('rab-items.index') }}"
                       class="small fw-semibold text-decoration-none"
                       style="color: var(--primary);">
                        Lihat Rincian RAB →
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="min-w-0">
                        <div class="text-muted small fw-bold text-uppercase">Total Pekerjaan</div>
                        <h3 class="fw-bold mt-2 mb-1">{{ $totalPekerjaan }}</h3>
                    </div>
                    <div class="d-flex align-items-center justify-content-center rounded-3 fw-bold flex-shrink-0"
                         style="width: 40px; height: 40px; background: #e0f2fe; color: #0369a1;">
                        ◷
                    </div>
                </div>
                <div class="mt-auto pt-3 border-top">
                    <a href="{{ route('schedule-items.index') }}"
                       class="small fw-semibold text-decoration-none"
                       style="color: var(--primary);">
                        Lihat Jadwal →
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div class="min-w-0">
                        <div class="text-muted small fw-bold text-uppercase">Pekerjaan Selesai</div>
                        <h3 class="fw-bold mt-2 mb-1">{{ $pekerjaanSelesai }}</h3>
                    </div>
                    <div class="d-flex align-items-center justify-content-center rounded-3 fw-bold flex-shrink-0"
                         style="width: 40px; height: 40px; background: #fef3c7; color: #b45309;">
                        ✓
                    </div>
                </div>
                <div class="mt-auto pt-3 border-top">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Tingkat Penyelesaian</span>
                        <span class="fw-semibold text-dark">{{ $persenSelesai }}%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 6px; background-color: #e4e4e7;">
                        <div class="progress-bar bg-success rounded-pill" style="width: {{ $persenSelesai }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Visualisasi Grafik --}}
    <div class="row g-4 mb-4">

        {{-- Grafik Progres Pekerjaan (Maks 5 Terbaru + 1 Terakhir 100%) --}}
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0">Progres Pekerjaan Terpilih</h5>
                        <small class="text-muted">Maksimal 5 jadwal terbaru + 1 jadwal terakhir 100%</small>
                    </div>
                    <span class="badge bg-light text-dark border text-nowrap">Persen (%)</span>
                </div>
                <div style="position: relative; height: 255px;">
                    <canvas id="progressBarChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Grafik Distribusi Status Jadwal --}}
        <div class="col-lg-5">
            <div class="card p-4 h-100">
                <div class="mb-3">
                    <h5 class="fw-bold mb-0">Distribusi Status Jadwal</h5>
                    <small class="text-muted">Ringkasan status pada jadwal yang ditampilkan</small>
                </div>
                <div style="position: relative; height: 255px;">
                    <canvas id="statusDoughnutChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    {{-- Menu Pengelolaan --}}
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Menu Pengelolaan</h5>
        <p class="text-muted small mb-0">Akses cepat modul utama sistem informasi.</p>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100 d-flex flex-column">
                <div class="text-muted small fw-semibold">Manajemen Proyek</div>
                <h5 class="fw-bold mt-2">Data Proyek</h5>
                <p class="small text-muted mb-4">
                    Kelola informasi proyek dan pelanggan SUBUR KARYA LAS.
                </p>
                <a href="{{ route('projects.index') }}"
                   class="btn btn-sm mt-auto text-white fw-semibold"
                   style="background-color: var(--primary); border-color: var(--primary); border-radius: 8px; padding: 8px 12px;">
                    Buka Data Proyek
                </a>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100 d-flex flex-column">
                <div class="text-muted small fw-semibold">Pengelompokan RAB</div>
                <h5 class="fw-bold mt-2">Kategori RAB</h5>
                <p class="small text-muted mb-4">
                    Kelola kategori material dan jasa.
                </p>
                <a href="{{ route('rab-categories.index') }}"
                   class="btn btn-sm mt-auto text-white fw-semibold"
                   style="background-color: var(--primary); border-color: var(--primary); border-radius: 8px; padding: 8px 12px;">
                    Buka Kategori
                </a>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100 d-flex flex-column">
                <div class="text-muted small fw-semibold">Anggaran Biaya</div>
                <h5 class="fw-bold mt-2">Rincian RAB</h5>
                <p class="small text-muted mb-4">
                    Catat volume, harga satuan, dan subtotal.
                </p>
                <a href="{{ route('rab-items.index') }}"
                   class="btn btn-sm mt-auto text-white fw-semibold"
                   style="background-color: var(--primary); border-color: var(--primary); border-radius: 8px; padding: 8px 12px;">
                    Buka Rincian RAB
                </a>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100 d-flex flex-column">
                <div class="text-muted small fw-semibold">Manajemen Waktu</div>
                <h5 class="fw-bold mt-2">Jadwal Pekerjaan</h5>
                <p class="small text-muted mb-4">
                    Pantau jadwal dan progres pekerjaan.
                </p>
                <a href="{{ route('schedule-items.index') }}"
                   class="btn btn-sm mt-auto text-white fw-semibold"
                   style="background-color: var(--primary); border-color: var(--primary); border-radius: 8px; padding: 8px 12px;">
                    Buka Jadwal
                </a>
            </div>
        </div>

    </div>

    {{-- Proyek Terbaru --}}
    <div class="card mt-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Proyek Terbaru</h5>
            <a href="{{ route('projects.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--primary);">
                Semua Proyek →
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode Proyek</th>
                        <th>Nama Proyek</th>
                        <th>Pelanggan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proyekTerbaru->take(5) as $proyek)
                        <tr>
                            <td class="fw-semibold text-nowrap">{{ $proyek->kode_proyek }}</td>
                            <td class="fw-medium">{{ $proyek->nama_proyek }}</td>
                            <td>{{ $proyek->nama_pelanggan }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $proyek->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada data proyek.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Jadwal Pekerjaan Terpilih (Maks 5 Terbaru + 1 Terakhir 100%) --}}
    <div class="card mt-4 p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0">Jadwal Pekerjaan Terbaru</h5>
                <small class="text-muted">Menampilkan maks. 5 jadwal terbaru dan 1 jadwal terakhir yang mencapai 100%</small>
            </div>
            <a href="{{ route('schedule-items.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--primary);">
                Semua Jadwal →
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Pekerjaan</th>
                        <th>Proyek</th>
                        <th>Status</th>
                        <th>Progres</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($itemTampil as $jadwal)
                        <tr>
                            <td class="fw-medium">
                                {{ $jadwal->nama_pekerjaan }}
                                @if ($terakhirSelesai && $jadwal->id === $terakhirSelesai->id)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-1">
                                        100% Terakhir
                                    </span>
                                @endif
                            </td>
                            <td>{{ $jadwal->project?->nama_proyek ?? '-' }}</td>
                            <td>
                                @if ($jadwal->status == 'Selesai')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                                @elseif ($jadwal->status == 'Berjalan')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Berjalan</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Belum Dimulai</span>
                                @endif
                            </td>
                            <td style="min-width: 170px;">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Progres Pekerjaan</span>
                                    <span class="fw-semibold">{{ $jadwal->progres }}%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 8px; background-color: #e4e4e7;">
                                    <div class="progress-bar rounded-pill"
                                         role="progressbar"
                                         style="width: {{ $jadwal->progres }}%; background-color: {{ $jadwal->progres == 100 ? '#16a34a' : 'var(--primary)' }};"
                                         aria-valuenow="{{ $jadwal->progres }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada jadwal pekerjaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tentang Sistem --}}
    <div class="card mt-4 p-4">
        <h5 class="fw-bold mb-2">Tentang Sistem</h5>
        <p class="text-muted mb-0" style="line-height: 1.65;">
            SIMBENG merupakan Sistem Informasi Manajemen Proyek dan RAB
            Bengkel Las yang membantu proses pencatatan dan pengelolaan
            kegiatan SUBUR KARYA LAS, mulai dari pendataan proyek,
            penyusunan Rencana Anggaran Biaya (RAB), hingga penjadwalan
            dan pemantauan progres pekerjaan.
        </p>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const barCtx = document.getElementById('progressBarChart');
        if (barCtx) {
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: @json($jadwalLabels),
                    datasets: [{
                        label: 'Progres (%)',
                        data: @json($jadwalProgress),
                        backgroundColor: 'rgba(167, 25, 32, 0.85)',
                        hoverBackgroundColor: '#871218',
                        borderRadius: 6,
                        barThickness: 18
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) { return value + '%'; }
                            },
                            grid: { color: '#f1f5f9' }
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                font: { size: 11.5 }
                            }
                        }
                    }
                }
            });
        }

        const doughnutCtx = document.getElementById('statusDoughnutChart');
        if (doughnutCtx) {
            new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Selesai', 'Berjalan', 'Belum Dimulai'],
                    datasets: [{
                        data: [{{ $countSelesai }}, {{ $countBerjalan }}, {{ $countBelum }}],
                        backgroundColor: ['#16a34a', '#eab308', '#94a3b8'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 16,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush