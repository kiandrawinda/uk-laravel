@extends('layouts.app')

@section('title', 'Manajemen User')

{{-- CSS Khusus untuk halaman ini --}}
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

    /* Badge Role */
    .badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }
    .badge.admin { background: #EEF2FF; color: #4F46E5; }
    .badge.guru { background: #ECFDF5; color: #10B981; }
    .badge.user { background: #F1F5F9; color: #64748B; }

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

    /* Form Inputs */
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: #334155; }
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.2s;
    }
    .form-control:focus { outline: none; border-color: #4F46E5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
</style>

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0; color: #1E293B;">Manajemen User</h2>
    
    <!-- BUTTON TAMBAH -->
    <button onclick="openAdd()" class="btn btn-primary">
        <i class="ph ph-plus-circle" style="font-size: 18px;"></i> Tambah User
    </button>
</div>

<!-- TABEL -->
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Nama Lengkap</th>
                <th>Email Address</th>
                <th>Role</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td style="font-weight: 500;">{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge {{ $user->role }}">{{ $user->role }}</span>
                </td>
                <td style="text-align: right;">
                    <button onclick="openEdit(
                        '{{ $user->id }}',
                        '{{ $user->name }}',
                        '{{ $user->email }}',
                        '{{ $user->role }}'
                    )" class="btn btn-edit">
                        <i class="ph ph-pencil-simple"></i> Edit
                    </button>

                    <form action="{{ route('admin.users.destroy',$user) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">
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
        <h3 style="margin-top:0; margin-bottom: 20px;">Tambah User Baru</h3>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama</label>
                <input name="name" placeholder="Masukkan nama lengkap" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input name="email" type="email" placeholder="contoh@email.com" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-control">
                    <option value="admin">Admin</option>
                    <option value="guru">Guru</option>
                    <option value="user">User / Siswa</option>
                </select>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan</button>
                <button type="button" onclick="closeAdd()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal-overlay" style="display:none">
    <div class="modal-card">
        <h3 style="margin-top:0; margin-bottom: 20px;">Edit Data User</h3>
        <form id="formEdit" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama</label>
                <input id="editName" name="name" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input id="editEmail" name="email" type="email" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select id="editRole" name="role" class="form-control">
                    <option value="admin">Admin</option>
                    <option value="guru">Guru</option>
                    <option value="user">User / Siswa</option>
                </select>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Update</button>
                <button type="button" onclick="closeEdit()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- JAVASCRIPT TETAP SAMA (Hanya sedikit perbaikan selektor jika perlu, tapi di sini saya biarkan persis seperti logika aslinya) --}}
<script>
    // Fungsi Modal Tambah
    function openAdd(){
        modalAdd.style.display='flex' // Ubah ke flex agar overlay centering berfungsi
    }
    function closeAdd(){
        modalAdd.style.display='none'
    }

    // Fungsi Modal Edit
    function openEdit(id,name,email,role){
        modalEdit.style.display='flex' // Ubah ke flex agar overlay centering berfungsi
        editName.value=name
        editEmail.value=email
        editRole.value=role
        formEdit.action='/admin/users/'+id // Pastikan route ini sesuai route list Anda
    }
    function closeEdit(){
        modalEdit.style.display='none'
    }
</script>
@endsection