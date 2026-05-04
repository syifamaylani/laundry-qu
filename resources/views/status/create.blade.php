@extends('layouts.admin')

@section('title', 'Tambah Status')

@section('content')

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <b>Tambah Status</b>
    </div>

    <div class="card-body">

        <form action="{{ route('status.store') }}" method="POST">
            @csrf

            {{-- Nama Status --}}
            <div class="mb-3">
                <label class="form-label">Nama Status</label>
                <input type="text" name="nama_status" class="form-control" placeholder="Contoh: Proses / Selesai / Diambil" required>
            </div>

            {{-- Keterangan --}}
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan status"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('status.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection