@extends('layouts.admin')

@section('title', 'Edit Transaksi')

@section('content')

<div class="card">
    <div class="card-header bg-warning text-white">
        <b>Edit Transaksi</b>
    </div>

    <div class="card-body">

        <form action="{{ route('transaksi.update', $data->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Pelanggan --}}
            <div class="mb-3">
                <label>Pelanggan</label>
                <select name="pelanggan_id" class="form-control" required>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}"
                            {{ $data->pelanggan_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Paket --}}
            <div class="mb-3">
                <label>Paket</label>
                <select name="paket_id" class="form-control" required>
                    @foreach($paket as $pk)
                        <option value="{{ $pk->id }}"
                            {{ $data->paket_id == $pk->id ? 'selected' : '' }}>
                            {{ $pk->nama_paket }} - Rp {{ $pk->harga_per_kg }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Petugas --}}
            <div class="mb-3">
                <label>Petugas</label>
                <select name="petugas_id" class="form-control" required>
                    @foreach($petugas as $pt)
                        <option value="{{ $pt->id }}"
                            {{ $data->petugas_id == $pt->id ? 'selected' : '' }}>
                            {{ $pt->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label>Status</label>
                <select name="status_id" class="form-control" required>
                    @foreach($status as $s)
                        <option value="{{ $s->id }}"
                            {{ $data->status_id == $s->id ? 'selected' : '' }}>
                            {{ $s->nama_status }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Berat --}}
            <div class="mb-3">
                <label>Berat (Kg)</label>
                <input type="number" name="berat" class="form-control"
                       value="{{ $data->berat }}" required>
            </div>

            {{-- Tanggal (opsional kalau mau tampil) --}}
            <div class="mb-3">
                <label>Tanggal Masuk</label>
                <input type="text" class="form-control"
                       value="{{ $data->tgl_masuk }}" disabled>
            </div>

            <button type="submit" class="btn btn-warning">Update</button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection