<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mapel;

class MapelController extends Controller
{
    public function index()
    {
        $mapels = Mapel::all();
        return view('admin.mapel.index', compact('mapels'));
    }

    public function create()
    {
        return view('admin.mapel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'durasi'     => 'required|string|max:255',
        ]);

        Mapel::create($request->only('nama_mapel','durasi'));

        return redirect()->route('admin.mapel.index')->with('success', 'Mapel berhasil ditambahkan');
    }

    public function edit(Mapel $mapel)
    {
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, Mapel $mapel)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'durasi'     => 'required|string|max:255',
        ]);

        $mapel->update($request->only('nama_mapel','durasi'));

        return redirect()->route('admin.mapel.index')->with('success', 'Mapel berhasil diperbarui');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return redirect()->route('admin.mapel.index')->with('success', 'Mapel berhasil dihapus');
    }
}
