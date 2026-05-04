@extends('layouts.admin')

@section('title', 'Edit Petugas')

@section('content')

<div class="card">
    <div class="card-header bg-warning text-dark d-flex justify-content-between">
        <b>Edit Petugas</b>
    </div>

    <div class="card-body">

        <form action="{{ route('petugas.update', $data->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="mb-3">
                <label class="form-label">Nama Petugas</label>
                <input type="text" name="nama" class="form-control" value="{{ $data->nama }}" required>
            </div>

            {{-- Username --}}
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="{{ $data->username }}" required>
            </div>

            {{-- Role --}}
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" required>
                    <option value="admin" {{ $data->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ $data->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('petugas.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection