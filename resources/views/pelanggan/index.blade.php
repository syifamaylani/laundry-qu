@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')

<div class="card shadow-sm border-0">

    {{-- HEADER --}}
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-people text-primary fs-5"></i>
            <b>Data Pelanggan</b>
        </div>

        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
        </a>
    </div>

    {{-- BODY --}}
    <div class="card-body table-responsive p-0">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">No</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($data as $i => $row)
                <tr>

                    <td class="text-center text-muted">
                        {{ $i + 1 }}
                    </td>

                    <td class="fw-semibold">
                        <i class="bi bi-person text-primary me-1"></i>
                        {{ $row->nama }}
                    </td>

                    <td>
                        <span class="text-dark">
                            {{ $row->no_hp }}
                        </span>
                    </td>

                    <td>
                        <span class="text-muted">
                            {{ $row->alamat }}
                        </span>
                    </td>

                    <td class="text-center">

                        {{-- EDIT --}}
                        <a href="{{ route('pelanggan.edit', $row->id) }}"
                           class="btn btn-sm btn-warning rounded-pill px-3">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('pelanggan.destroy', $row->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Yakin mau hapus pelanggan {{ $row->nama }}?')">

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
                        Data Pelanggan belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection