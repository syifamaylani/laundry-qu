<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
{
    $paket = Paket::all();
    return view('paket.index', compact('paket'));
}

    public function create()
    {
        return view('paket.create');
    }

    public function store(Request $request)
    {
        Paket::create($request->all());
        return redirect()->route('paket.index');
    }

    public function edit($id)
{
    $paket = Paket::findOrFail($id);
    return view('paket.edit', compact('paket'));
}

    public function update(Request $request, $id)
    {
        $data = Paket::find($id);
        $data->update($request->all());
        return redirect()->route('paket.index');
    }

    public function destroy($id)
    {
        Paket::find($id)->delete();
        return redirect()->route('paket.index');
    }
}