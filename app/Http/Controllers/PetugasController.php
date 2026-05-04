<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = Petugas::all();
        return view('petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        Petugas::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()->route('petugas.index');
    }

    public function edit($id)
    {
        $data = Petugas::find($id);
        return view('petugas.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Petugas::find($id);

        $data->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'role' => $request->role
        ]);

        return redirect()->route('petugas.index');
    }

    public function destroy($id)
    {
        Petugas::find($id)->delete();

        return redirect()->route('petugas.index');
    }
}