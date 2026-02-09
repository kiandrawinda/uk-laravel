<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengampu;
use App\Models\Mapel;
use App\Models\User;
use App\Models\Nilai;

class GuruController extends Controller
{
    // Dashboard guru
    public function dashboard()
    {
        $guru_id = auth()->id();

        // Ambil daftar mapel yang diampu
        $mapels = Pengampu::with('mapel')
                    ->where('guru_id', $guru_id)
                    ->get();

        // Hitung nilai yang belum diisi
        $nilaiBelum = Nilai::where('guru_id', $guru_id)
                            ->whereNull('nilai')
                            ->count();

        // Contoh: tugas masuk (update sesuai tabel tugasmu)
        $tugasMasuk = 0;

        return view('guru.dashboard', compact('mapels', 'nilaiBelum', 'tugasMasuk'));
    }

    // Tampilkan daftar mapel yang diampu
    public function inputNilai()
    {
        $guru_id = auth()->user()->id;
        $mapels = Pengampu::with('mapel')
                    ->where('guru_id', $guru_id)
                    ->get();

        return view('guru.input-nilai', compact('mapels'));
    }

    // Tampilkan halaman nilai per mapel
    public function nilaiMapel(Mapel $mapel)
    {
        $siswa = User::where('role', 'user')->get();
        $nilai = Nilai::with('siswa')->where('mapel_id', $mapel->id)->get();

        return view('guru.input-nilai-per-mapel', compact('mapel','nilai','siswa'));
    }

    // Simpan nilai
    public function storeNilai(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'siswa_id' => 'required|exists:users,id',
            'nilai'    => 'required|numeric|min:0|max:100',
        ]);

        Nilai::create([
            'mapel_id' => $request->mapel_id,
            'siswa_id' => $request->siswa_id,
            'guru_id'  => auth()->user()->id,
            'nilai'    => $request->nilai,
        ]);

        return back()->with('success','Nilai berhasil ditambahkan');
    }

    // Update nilai
    public function updateNilai(Request $request, Nilai $nilai)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100'
        ]);

        $nilai->update(['nilai' => $request->nilai]);

        return back()->with('success','Nilai berhasil diupdate');
    }

    // Hapus nilai
    public function destroyNilai(Nilai $nilai)
    {
        $nilai->delete();
        return back()->with('success','Nilai berhasil dihapus');
    }
}
