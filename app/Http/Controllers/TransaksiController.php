<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\Petugas;
use App\Models\Status;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
{
    $transaksi = Transaksi::all();
    return view('transaksi.index', compact('transaksi'));
}

    public function create()
    {
        return view('transaksi.create', [
            'pelanggan' => Pelanggan::all(),
            'paket' => Paket::all(),
            'petugas' => Petugas::all(),
            'status' => Status::all(),
        ]);
    }

    public function store(Request $request)
    {
       $paket = Paket::findOrFail($request->paket_id);
$total = $request->berat * $paket->harga_per_kg;
        Transaksi::create([
            'pelanggan_id' => $request->pelanggan_id,
            'paket_id' => $request->paket_id,
            'petugas_id' => $request->petugas_id,
            'status_id' => $request->status_id,
            'tgl_masuk' => now(),
            'berat' => $request->berat,
            'total_harga' => $total,
        ]);

        return redirect()->route('transaksi.index');
    }

    public function edit($id)
    {
        $data = Transaksi::find($id);

        return view('transaksi.edit', [
            'data' => $data,
            'pelanggan' => Pelanggan::all(),
            'paket' => Paket::all(),
            'petugas' => Petugas::all(),
            'status' => Status::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = Transaksi::find($id);

        $paket = Paket::find($request->paket_id);
        $total = $request->berat * $paket->harga_per_kg;

        $data->update([
            'pelanggan_id' => $request->pelanggan_id,
            'paket_id' => $request->paket_id,
            'petugas_id' => $request->petugas_id,
            'status_id' => $request->status_id,
            'berat' => $request->berat,
            'total_harga' => $total,
        ]);

        return redirect()->route('transaksi.index');
    }

    public function destroy($id)
    {
        Transaksi::find($id)->delete();
        return redirect()->route('transaksi.index');
    }
}