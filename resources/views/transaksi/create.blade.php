@extends('layouts.admin')

@section('title', 'Tambah Transaksi')

@section('content')

<div class="card">
    <div class="card-header bg-primary text-white">
        <b>Tambah Transaksi</b>
    </div>

    <div class="card-body">

        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            {{-- Pelanggan --}}
            <div class="mb-3">
                <label>Pelanggan</label>
                <select name="pelanggan_id" class="form-control" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Paket --}}
            <div class="mb-3">
                <label>Paket</label>
                <select name="paket_id" class="form-control" required>
                    <option value="">-- Pilih Paket --</option>
                    @foreach($paket as $pk)
                        <option value="{{ $pk->id }}">
                            {{ $pk->nama_paket }} - Rp {{ $pk->harga_per_kg }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Petugas --}}
            <div class="mb-3">
                <label>Petugas</label>
                <select name="petugas_id" class="form-control" required>
                    <option value="">-- Pilih Petugas --</option>
                    @foreach($petugas as $pt)
                        <option value="{{ $pt->id }}">{{ $pt->nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label>Status</label>
                <select name="status_id" class="form-control" required>
                    <option value="">-- Pilih Status --</option>
                    @foreach($status as $s)
                        <option value="{{ $s->id }}">{{ $s->nama_status }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Berat --}}
            <div class="mb-3">
                <label>Berat (Kg)</label>
                <input type="number" name="berat" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection