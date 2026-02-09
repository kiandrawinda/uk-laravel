@extends('layouts.app')

@section('title', 'Manajemen Pengampu')

{{-- CSS Modern (Konsisten dengan User & Mapel) --}}
<style>
    /* Tombol Modern */
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }
    .btn-primary { background: #4F46E5; color: white; }
    .btn-primary:hover { background: #4338ca; }
    
    .btn-secondary { background: #E2E8F0; color: #334155; }
    .btn-secondary:hover { background: #cbd5e1; }

    .btn-danger { background: #FEE2E2; color: #DC2626; font-size: 12px; padding: 6px 12px; }
    .btn-danger:hover { background: #FECACA; }

    .btn-edit { background: #DBEAFE; color: #2563EB; font-size: 12px; padding: 6px 12px; margin-right: 5px; }
    .btn-edit:hover { background: #BFDBFE; }

    /* Tabel Modern */
    .table-wrapper {
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-top: 24px;
        border: 1px solid #E2E8F0;
    }
    table { width: 100%; border-collapse: collapse; }
    thead { background: #F8FAFC; border-bottom: 1px solid #E2E8F0; }
    th {
        text-align: left;
        padding: 16px 24px;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748B;
        font-weight: 700;
    }
    td {
        padding: 16px 24px;
        border-bottom: 1px solid #E2E8F0;
        color: #1E293B;
        font-size: 14px;
    }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background-color: #F8FAFC; }

    /* Modal Overlay */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 100;
        backdrop-filter: blur(2px);
    }

    /* Modal Content Card */
    .modal-card {
        background: white;
        padding: 32px;
        border-radius: 16px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        animation: modalPop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    @keyframes modalPop {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    /* Form Inputs & Select */
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: #334155; }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.2s;
        appearance: none; /* Menghilangkan style default browser pada select */
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748B'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1em;
    }
    .form-control:focus { outline: none; border-color: #4F46E5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
</style>

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0; color: #1E293B;">Manajemen Pengampu</h2>
    
    <!-- BUTTON TAMBAH -->
    <button onclick="openAdd()" class="btn btn-primary">
        <i class="ph ph-plus-circle" style="font-size: 18px;"></i> Tambah Pengampu
    </button>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pengampus as $pengampu)
            <tr>
                <td style="font-weight: 500;">{{ $pengampu->guru->name }}</td>
                <td>{{ $pengampu->mapel->nama_mapel }}</td>
                <td style="text-align: right;">
                    <button onclick="openEdit('{{ $pengampu->id }}','{{ $pengampu->guru_id }}','{{ $pengampu->mapel_id }}')" class="btn btn-edit">
                        <i class="ph ph-pencil-simple"></i> Edit
                    </button>
                    <form action="{{ route('admin.pengampu.destroy',$pengampu) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data pengampu ini?')">
                            <i class="ph ph-trash"></i> Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- MODAL TAMBAH -->
<div id="modalAdd" class="modal-overlay" style="display:none">
    <div class="modal-card">
        <h3 style="margin-top:0; margin-bottom: 20px;">Tambah Pengampu Baru</h3>
        <form method="POST" action="{{ route('admin.pengampu.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Guru</label>
                <select name="guru_id" class="form-control" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}">{{ $guru->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Mapel</label>
                <select name="mapel_id" class="form-control" required>
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($mapels as $mapel)
                        <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Simpan</button>
                <button type="button" onclick="closeAdd()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal-overlay" style="display:none">
    <div class="modal-card">
        <h3 style="margin-top:0; margin-bottom: 20px;">Edit Data Pengampu</h3>
        <form id="formEdit" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Guru</label>
                <select id="editGuru" name="guru_id" class="form-control" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}">{{ $guru->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Mapel</label>
                <select id="editMapel" name="mapel_id" class="form-control" required>
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($mapels as $mapel)
                        <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Update</button>
                <button type="button" onclick="closeEdit()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAdd(){ modalAdd.style.display='flex' }
function closeAdd(){ modalAdd.style.display='none' }

function openEdit(id,guru_id,mapel_id){
    modalEdit.style.display='flex'
    document.getElementById('editGuru').value=guru_id
    document.getElementById('editMapel').value=mapel_id
    formEdit.action='/admin/pengampu/'+id
}
function closeEdit(){ modalEdit.style.display='none' }
</script>
@endsection