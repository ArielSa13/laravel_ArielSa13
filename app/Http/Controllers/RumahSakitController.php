<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function index()
    {
        $rumahSakits = RumahSakit::all();
        return view('rumahsakit.index', compact('rumahSakits'));
    }

    public function create()
    {
        return view('rumahsakit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required',
            'alamat' => 'required',
            'email' => 'required|email',
            'telepon' => 'required'
        ]);

        $rs = RumahSakit::create($request->all());

        return redirect()->route('rumah-sakit.index')->with('success', 'Rumah sakit berhasil ditambahkan');
    }

    public function show($id)
    {
        $rs = RumahSakit::findOrFail($id);
        return response()->json($rs);
    }

    public function edit($id)
    {
        $rumahSakit = RumahSakit::findOrFail($id);
        return view('rumahsakit.edit', compact('rumahSakit'));
    }

    public function update(Request $request, $id)
    {
        $rs = RumahSakit::findOrFail($id);
        $rs->update($request->all());

        return redirect()->route('rumah-sakit.index')->with('success', 'Rumah sakit berhasil diupdate');
    }

    public function destroy($id)
    {
        $rs = RumahSakit::findOrFail($id);
        $rs->delete();

        return response()->json(['success' => true]);
    }
}