@extends('layouts.admin')

@section('title', 'Data Petugas')

@section('content')

<div class="card shadow-sm border-0">

    {{-- HEADER --}}
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-badge text-primary fs-5"></i>
            <b>Data Petugas</b>
        </div>

        <a href="{{ route('petugas.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Petugas
        </a>
    </div>

    {{-- TABLE --}}
    <div class="card-body table-responsive p-0">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">No</th>
                    <th>Nama Petugas</th>
                    <th>Username</th>
                    <th>No HP</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($petugas as $p)
                <tr>

                    <td class="text-center text-muted">
                        {{ $loop->iteration }}
                    </td>

                    <td class="fw-semibold">
                        <i class="bi bi-person-circle text-primary me-1"></i>
                        {{ $p->nama }}
                    </td>

                    <td>
                        <span class="badge bg-secondary">
                            {{ $p->username }}
                        </span>
                    </td>

                    <td>
                        <i class="bi bi-telephone me-1 text-success"></i>
                        {{ $p->no_hp }}
                    </td>

                    <td class="text-center">

                        {{-- EDIT --}}
                        <a href="{{ route('petugas.edit', $p->id) }}"
                           class="btn btn-sm btn-warning rounded-pill px-3">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('petugas.destroy', $p->id) }}"
                              method="POST"
                              class="d-inline delete-form"
                              data-label="{{ $p->nama }}">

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
                        Data Petugas belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection