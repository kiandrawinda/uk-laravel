<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengampu;
use App\Models\Mapel;
use App\Models\User; // misal guru

class PengampuController extends Controller
{
    public function index()
    {
        $pengampus = Pengampu::with('mapel','guru')->get();
        $mapels = Mapel::all();
        $gurus = User::where('role','guru')->get();
        return view('admin.pengampu.index', compact('pengampus','mapels','gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'guru_id'  => 'required|exists:users,id',
        ]);

        Pengampu::create($request->only('mapel_id','guru_id'));

        return redirect()->route('admin.pengampu.index')->with('success','Pengampu berhasil ditambahkan');
    }

    public function edit(Pengampu $pengampu)
    {
        $mapels = Mapel::all();
        $gurus = User::where('role','guru')->get();
        return view('admin.pengampu.edit', compact('pengampu','mapels','gurus'));
    }

    public function update(Request $request, Pengampu $pengampu)
    {
        $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'guru_id'  => 'required|exists:users,id',
        ]);

        $pengampu->update($request->only('mapel_id','guru_id'));

        return redirect()->route('admin.pengampu.index')->with('success','Pengampu berhasil diperbarui');
    }

    public function destroy(Pengampu $pengampu)
    {
        $pengampu->delete();
        return redirect()->route('admin.pengampu.index')->with('success','Pengampu berhasil dihapus');
    }
}
