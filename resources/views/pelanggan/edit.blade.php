@extends('layouts.admin')

@section('title', 'Edit Pelanggan')

@section('content')

<div class="card">
    <div class="card-header bg-warning d-flex justify-content-between">
        <b>Edit Pelanggan</b>
    </div>

    <div class="card-body">

        <form action="{{ route('pelanggan.update', $data->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ $data->nama }}"
                       required>
            </div>

            {{-- No HP --}}
            <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text"
                       name="no_hp"
                       class="form-control"
                       value="{{ $data->no_hp }}"
                       required>
            </div>

            {{-- Alamat --}}
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          required>{{ $data->alamat }}</textarea>
            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection