@extends('layouts.app')

@section('title', 'Detail Akun')
@section('page-title', 'Detail Akun')

@section('content')

<div class="card border-0 shadow-sm p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Detail Akun Pengguna</h5>

        <span class="badge bg-success">
            {{ ucfirst($user->role) }}
        </span>
    </div>

    <table class="table table-bordered">
        <tr>
            <th style="width: 30%;">ID Pengguna</th>
            <td>{{ $user->id }}</td>
        </tr>

        <tr>
            <th>Nama Pengguna</th>
            <td>{{ $user->name }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $user->email }}</td>
        </tr>

        <tr>
            <th>Role</th>
            <td>{{ ucfirst($user->role) }}</td>
        </tr>

        <tr>
            <th>Tanggal Dibuat</th>
            <td>{{ $user->created_at->format('d-m-Y H:i') }}</td>
        </tr>

        <tr>
            <th>Terakhir Diperbarui</th>
            <td>{{ $user->updated_at->format('d-m-Y H:i') }}</td>
        </tr>
    </table>

    <div class="d-flex gap-2">
        <a href="{{ route('users.edit', $user->id) }}"
           class="btn btn-warning">
            Edit Akun
        </a>

        <a href="{{ route('users.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

</div>

@endsection
