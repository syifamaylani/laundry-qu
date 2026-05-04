@extends('layouts.admin')

@section('title', 'Dashboard Laundry-Qu')

@section('content')

@php
    use Illuminate\Support\Str;
@endphp

{{-- HEADER --}}
<div class="card mb-4 text-white"
     style="background: linear-gradient(135deg,#2563eb,#3b82f6); border-radius:12px;">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">Dashboard Laundry-Qu</h4>
            <small>Sistem Manajemen Laundry</small>
        </div>
        <span class="badge bg-light text-primary">Admin Panel</span>
    </div>
</div>

{{-- STAT BOX --}}
<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalPelanggan ?? 0 }}</h3>
                <p>Pelanggan</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalPaket ?? 0 }}</h3>
                <p>Paket Laundry</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalTransaksi ?? 0 }}</h3>
                <p>Transaksi</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalPetugas ?? 0 }}</h3>
                <p>Petugas</p>
            </div>
        </div>
    </div>

</div>

{{-- TABLE TRANSAKSI --}}
<div class="card mt-4">
    <div class="card-header">
        Transaksi Terbaru
    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksi ?? [] as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->pelanggan->nama ?? '-' }}</td>
                    <td>{{ $t->status->nama ?? '-' }}</td>
                    <td>{{ $t->created_at->format('d-m-Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

@endsection