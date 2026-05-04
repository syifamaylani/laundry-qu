@extends('layouts.admin')

@section('title', 'Data Transaksi')

@section('content')

<div class="card shadow-sm border-0">

    {{-- HEADER --}}
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-receipt text-primary fs-5"></i>
            <b>Data Transaksi</b>
        </div>

        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Transaksi
        </a>
    </div>

    {{-- BODY --}}
    <div class="card-body table-responsive p-0">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">No</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksi as $t)
                <tr>

                    <td class="text-center text-muted">
                        {{ $loop->iteration }}
                    </td>

                    <td class="fw-semibold">
                        <i class="bi bi-person text-primary me-1"></i>
                        {{ $t->pelanggan->nama ?? '-' }}
                    </td>

                    <td>
                        <i class="bi bi-box text-success me-1"></i>
                        {{ $t->paket->nama_paket ?? '-' }}
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $t->status->nama_status ?? '-' }}
                        </span>
                    </td>

                    <td class="text-muted">
                        {{ $t->created_at->format('d-m-Y') }}
                    </td>

                    <td class="text-center">

                        {{-- EDIT --}}
                        <a href="{{ route('transaksi.edit', $t->id) }}"
                           class="btn btn-sm btn-warning rounded-pill px-3">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('transaksi.destroy', $t->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin mau hapus transaksi ini?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger rounded-pill px-3">
                                <i class="bi bi-trash"></i>
                            </button>

                        </form>

                    </td>

                </tr>
                @empty

                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Data Transaksi belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection