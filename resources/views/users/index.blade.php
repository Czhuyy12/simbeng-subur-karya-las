@extends('layouts.app')

@section('title', 'Akun Pengguna')
@section('page-title', 'Akun Pengguna')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Manajemen Akun</h4>
        <p class="text-muted mb-0">
            Kelola akun pengguna SUBUR KARYA LAS.
        </p>
    </div>

    <a href="{{ route('users.create') }}"
       class="btn text-white fw-semibold"
       style="background-color: var(--primary); border-color: var(--primary); border-radius: 9px; padding: 9px 16px;">
        + Tambah Akun
    </a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Dibuat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ strtolower($user->role) === 'admin' ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-success-subtle text-success border border-success-subtle' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="text-nowrap">{{ $user->created_at->format('d-m-Y') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1 flex-nowrap">
                                <a href="{{ route('users.show', $user->id) }}"
                                   class="btn btn-info btn-sm text-white">
                                    Detail
                                </a>

                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user->id) }}"
                                          method="POST"
                                          class="d-inline m-0"
                                          onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada akun pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="mt-3">
            {{ $users->links() }}
        </div>
    @endif
</div>

@endsection