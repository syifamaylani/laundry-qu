@extends('layouts.admin')

@section('title', 'Data Paket Laundry')

@section('content')

<div class="card shadow-sm border-0">

    {{-- HEADER --}}
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-box-seam text-primary fs-5"></i>
            <b>Data Paket Laundry</b>
        </div>

        <a href="{{ route('paket.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Paket
        </a>
    </div>

    {{-- BODY --}}
    <div class="card-body table-responsive p-0">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">No</th>
                    <th>Nama Paket</th>
                    <th>Harga / Kg</th>
                    <th>Estimasi</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($paket as $p)
                <tr>

                    <td class="text-center text-muted">
                        {{ $loop->iteration }}
                    </td>

                    <td class="fw-semibold">
                        <i class="bi bi-tag text-primary me-1"></i>
                        {{ $p->nama_paket }}
                    </td>

                    <td>
                        <span class="badge bg-success">
                            Rp {{ number_format($p->harga_per_kg) }}
                        </span>
                    </td>

                    <td>
                        <span class="badge bg-warning text-dark">
                            {{ $p->estimasi_hari }} Hari
                        </span>
                    </td>

                    <td class="text-center">

                        {{-- EDIT --}}
                        <a href="{{ route('paket.edit', $p->id) }}"
                           class="btn btn-sm btn-warning rounded-pill px-3">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('paket.destroy', $p->id) }}"
                              method="POST"
                              class="d-inline delete-form"
                              data-label="{{ $p->nama_paket }}">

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
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Data Paket belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection