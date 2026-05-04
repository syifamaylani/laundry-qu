<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
   public function index()
{
    $status = Status::all();
    return view('status.index', compact('status'));
}

    public function create()
    {
        return view('status.create');
    }

    public function store(Request $request)
    {
        Status::create($request->all());
        return redirect()->route('status.index');
    }

    public function edit($id)
{
    $status = Status::find($id);
    return view('status.edit', compact('status'));
}

    public function update(Request $request, $id)
{
    $status = Status::find($id);
    $status->update($request->all());
    return redirect()->route('status.index');
}

public function destroy($id)
{
    Status::find($id)->delete();
    return redirect()->route('status.index');
}
}