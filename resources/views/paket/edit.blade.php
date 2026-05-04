@extends('layouts.admin')

@section('title', 'Edit Paket Laundry')

@section('content')

<div class="card shadow-sm border-0">

    {{-- HEADER --}}
    <div class="card-header bg-warning text-dark d-flex align-items-center">
        <i class="fas fa-edit me-2"></i>
        <b>Edit Paket Laundry</b>
    </div>

    <div class="card-body">

        <form action="{{ route('paket.update', $paket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- Nama Paket --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nama Paket</label>
                    <input type="text"
                           name="nama_paket"
                           class="form-control shadow-sm"
                           value="{{ $paket->nama_paket }}"
                           placeholder="Contoh: Cuci Kering"
                           required>
                </div>

                {{-- Harga --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Harga per Kg</label>
                    <div class="input-group shadow-sm">
                        <span class="input-group-text">Rp</span>
                        <input type="number"
                               name="harga_per_kg"
                               class="form-control"
                               value="{{ $paket->harga_per_kg }}"
                               placeholder="7000"
                               required>
                    </div>
                </div>

                {{-- Estimasi --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Estimasi Hari</label>
                    <div class="input-group shadow-sm">
                        <input type="number"
                               name="estimasi_hari"
                               class="form-control"
                               value="{{ $paket->estimasi_hari }}"
                               placeholder="2"
                               required>
                        <span class="input-group-text">Hari</span>
                    </div>
                </div>

            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-between mt-4">

                <a href="{{ route('paket.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>

                <button type="submit" class="btn btn-warning text-white shadow-sm">
                    <i class="fas fa-save"></i> Update Data
                </button>

            </div>

        </form>

    </div>
</div>

@endsection