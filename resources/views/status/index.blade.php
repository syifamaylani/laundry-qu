@extends('layouts.admin')

@section('title', 'Data Status')

@section('content')

<div class="card shadow-sm border-0">

    {{-- HEADER --}}
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-info-circle text-primary fs-5"></i>
            <b>Status Laundry</b>
        </div>

        <a href="{{ route('status.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Status
        </a>
    </div>

    {{-- BODY --}}
    <div class="card-body table-responsive p-0">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">No</th>
                    <th>Status</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($status as $s)
                <tr>

                    <td class="text-center text-muted">
                        {{ $loop->iteration }}
                    </td>

                    <td class="fw-semibold">
                        <i class="bi bi-flag text-primary me-1"></i>
                        {{ $s->nama_status }}
                    </td>

                    <td class="text-center">

                        {{-- EDIT --}}
                        <a href="{{ route('status.edit', $s->id) }}"
                           class="btn btn-sm btn-warning rounded-pill px-3">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('status.destroy', $s->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin mau hapus status ini?')">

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
                    <td colspan="3" class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Data Status belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection