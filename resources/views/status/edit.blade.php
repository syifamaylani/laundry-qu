@extends('layouts.admin')

@section('title', 'Edit Status')

@section('content')

<div class="card shadow-sm border-0">

    {{-- HEADER --}}
    <div class="card-header bg-warning text-white">
        <b>Edit Status Laundry</b>
    </div>

    {{-- BODY --}}
    <div class="card-body">

        <form action="{{ route('status.update', $status->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nama Status --}}
            <div class="mb-3">
                <label class="form-label">Nama Status</label>
                <input type="text"
                       name="nama_status"
                       class="form-control"
                       value="{{ $status->nama_status }}"
                       required>
            </div>

            <button type="submit" class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('status.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection