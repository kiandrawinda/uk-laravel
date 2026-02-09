@extends('layouts.app')

@section('title', 'Nilai Mapel '.$mapel->nama)

{{-- CSS Khusus Halaman --}}
<style>
    /* --- Tombol --- */
    .btn {
        padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer;
        font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s;
    }
    .btn-primary { background: #4F46E5; color: white; }
    .btn-primary:hover { background: #4338ca; }
    .btn-secondary { background: #E2E8F0; color: #334155; }
    .btn-secondary:hover { background: #cbd5e1; }
    .btn-danger { background: #FEE2E2; color: #DC2626; font-size: 12px; padding: 6px 12px; }
    .btn-danger:hover { background: #FECACA; }
    .btn-warning { background: #FEF3C7; color: #92400E; font-size: 12px; padding: 6px 12px; margin-right: 5px; }
    .btn-warning:hover { background: #FDE68A; }

    /* --- Header Mapel Info --- */
    .subject-header {
        background: white;
        padding: 24px;
        border-radius: 16px;
        border: 1px solid #E2E8F0;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .subject-info h2 {
        margin: 0 0 8px 0; color: #1E293B; font-size: 20px; font-weight: 700;
    }
    .subject-info p {
        margin: 0; color: #64748B; font-size: 14px;
    }

    /* --- Tabel --- */
    .table-wrapper {
        background: white; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        overflow: hidden; border: 1px solid #E2E8F0;
    }
    table { width: 100%; border-collapse: collapse; }
    thead { background: #F8FAFC; border-bottom: 1px solid #E2E8F0; }
    th { text-align: left; padding: 16px 24px; font-size: 12px; text-transform: uppercase; color: #64748B; font-weight: 700; }
    td { padding: 16px 24px; border-bottom: 1px solid #E2E8F0; color: #1E293B; font-size: 14px; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background-color: #F8FAFC; }

    /* Style khusus kolom nilai agar menonjol */
    .score-cell {
        font-size: 18px;
        font-weight: 800;
        color: #4F46E5;
        text-align: center;
    }

    /* --- Modal --- */
    .modal-overlay {
        position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5);
        display: flex; align-items: center; justify-content: center;
        z-index: 100; backdrop-filter: blur(2px);
    }
    .modal-card {
        background: white; padding: 32px; border-radius: 16px;
        width: 100%; max-width: 400px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        animation: modalPop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    @keyframes modalPop {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
    
    /* Form */
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: #334155; }
    .form-control {
        width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px;
        font-size: 14px; transition: 0.2s; appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748B'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 1rem center; background-size: 1em;
    }
    .form-control:focus { outline: none; border-color: #4F46E5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
    /* Hilangkan icon panah untuk input number biasa */
    input[type=number].form-control { background-image: none; -moz-appearance: textfield; }
    input[type=number]::-webkit-outer-spin-button, input[type=number]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
</style>

@section('content')

{{-- Header Info Mapel --}}
<div class="subject-header">
    <div class="subject-info">
        <h2>{{ $mapel->nama }}</h2>
        <p>{{ $mapel->deskripsi ?? 'Tidak ada deskripsi tersedia' }}</p>
    </div>
    <button onclick="openAdd()" class="btn btn-primary">
        <i class="ph ph-plus-circle" style="font-size: 18px;"></i> Tambah Nilai
    </button>
</div>

{{-- Tabel Nilai --}}
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th width="15%" style="text-align: center;">Nilai Angka</th>
                <th width="20%" style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if($nilai->count() > 0)
                @foreach($nilai as $n)
                <tr>
                    <td>
                        <div style="font-weight: 500;">{{ $n->siswa->name }}</div>
                    </td>
                    <td class="score-cell">
                        {{ $n->nilai }}
                    </td>
                    <td style="text-align: right;">
                        <button onclick="openEdit({{ $n->id }}, {{ $n->nilai }})" class="btn btn-warning">
                            <i class="ph ph-pencil-simple"></i> Edit
                        </button>
                        <form action="{{ route('guru.nilai.destroy', $n->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Yakin ingin menghapus nilai ini?')" class="btn btn-danger">
                                <i class="ph ph-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3" style="text-align: center; padding: 40px; color: #64748B;">
                        Belum ada data nilai untuk mapel ini.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

{{-- MODAL TAMBAH --}}
<div id="modalAdd" class="modal-overlay" style="display:none">
    <div class="modal-card">
        <h3 style="margin-top:0; margin-bottom: 20px;">Input Nilai Baru</h3>
        <form method="POST" action="{{ route('guru.nilai.store') }}">
            @csrf
            {{-- Input Hidden Mapel ID --}}
            <input type="hidden" name="mapel_id" value="{{ $mapel->id }}">
            
            <div class="form-group">
                <label class="form-label">Pilih Siswa</label>
                <select name="siswa_id" class="form-control" required>
                    <option value="">-- Cari Nama Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Nilai (0-100)</label>
                <input type="number" name="nilai" class="form-control" placeholder="0" min="0" max="100" required>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan</button>
                <button type="button" onclick="closeAdd()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="modalEdit" class="modal-overlay" style="display:none">
    <div class="modal-card">
        <h3 style="margin-top:0; margin-bottom: 20px;">Update Nilai</h3>
        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Nilai Baru (0-100)</label>
                <input type="number" name="nilai" id="editNilai" class="form-control" placeholder="0" min="0" max="100" required>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Update</button>
                <button type="button" onclick="closeEdit()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
// Logika JS tetap sama, hanya menyesuaikan display='flex'
function openAdd(){ 
    document.getElementById('modalAdd').style.display='flex' 
}
function closeAdd(){ 
    document.getElementById('modalAdd').style.display='none' 
}

function openEdit(id, nilai){
    document.getElementById('modalEdit').style.display='flex';
    document.getElementById('editNilai').value = nilai;
    document.getElementById('formEdit').action = '/guru/nilai/' + id;
}
function closeEdit(){ 
    document.getElementById('modalEdit').style.display='none' 
}
</script>

@endsection