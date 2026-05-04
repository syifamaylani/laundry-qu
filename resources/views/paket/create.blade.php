@extends('layouts.admin')

@section('title', 'Tambah Paket Laundry')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header bg-primary text-white">
        <b><i class="fas fa-box"></i> Tambah Paket Laundry</b>
    </div>

    <div class="card-body">

        <form action="{{ route('paket.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- Nama Paket --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Paket</label>
                    <input type="text"
                           name="nama_paket"
                           class="form-control"
                           placeholder="Contoh: Cuci Kering"
                           required>
                </div>

                {{-- Harga --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga per Kg</label>
                    <input type="number"
                           name="harga_per_kg"
                           class="form-control"
                           placeholder="Contoh: 7000"
                           required>
                </div>

                {{-- Estimasi --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estimasi Hari</label>
                    <input type="number"
                           name="estimasi_hari"
                           class="form-control"
                           placeholder="Contoh: 2"
                           required>
                </div>

            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-end gap-2 mt-3">

                <a href="{{ route('paket.index') }}"
                   class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>

            </div>

        </form>

    </div>
</div>

@endsection