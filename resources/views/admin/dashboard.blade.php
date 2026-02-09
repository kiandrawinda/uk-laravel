@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header-title', 'Panel Admin')

@section('content')
@php
    use App\Models\User;
    use App\Models\Mapel;

    $totalSiswa = User::where('role','user')->count();
    $totalGuru  = User::where('role','guru')->count();
    $totalMapel = Mapel::count();
    $totalAdmin = User::where('role','admin')->count();
@endphp

<div class="cards">
    <div class="card">
        <div style="display:flex; justify-content:space-between;">
            <div><h3>Total Siswa</h3><p class="value">{{ $totalSiswa }}</p></div>
            <div style="background:#EEF2FF; color:var(--primary); padding:10px; border-radius:10px;">
                <i class="ph ph-student" style="font-size:24px;"></i>
            </div>
        </div>
        <small style="color:var(--success);">Aktif semua</small>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between;">
            <div><h3>Total Guru</h3><p class="value">{{ $totalGuru }}</p></div>
            <div style="background:#ECFDF5; color:var(--success); padding:10px; border-radius:10px;">
                <i class="ph ph-chalkboard-teacher" style="font-size:24px;"></i>
            </div>
        </div>
        <small style="color:var(--text-muted);">Aktif semua</small>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between;">
            <div><h3>Total Mapel</h3><p class="value">{{ $totalMapel }}</p></div>
            <div style="background:#FFFBEB; color:var(--warning); padding:10px; border-radius:10px;">
                <i class="ph ph-book" style="font-size:24px;"></i>
            </div>
        </div>
        <small style="color:var(--success);">Tersedia semua</small>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between;">
            <div><h3>Total Admin</h3><p class="value">{{ $totalAdmin }}</p></div>
            <div style="background:#FEF2F2; color:var(--danger); padding:10px; border-radius:10px;">
                <i class="ph ph-user-circle" style="font-size:24px;"></i>
            </div>
        </div>
        <small style="color:var(--danger);">Aktif semua</small>
    </div>
</div>
@endsection
