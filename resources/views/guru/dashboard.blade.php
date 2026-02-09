@extends('layouts.app')

@section('title', 'Dashboard Guru')
@section('header-title', 'Panel Guru')

<style>
    .cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:24px; margin-bottom:30px; }
    .card {
        background:white; padding:24px; border-radius:16px;
        box-shadow:0 1px 3px rgba(0,0,0,0.05); border:1px solid #E2E8F0;
        display: flex; flex-direction: column; justify-content: space-between;
        transition: 0.25s ease;
    }
    .card:hover { transform: translateY(-4px); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    
    .card-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; }
    .card-icon {
        width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;
    }

    .card h3 { margin: 0 0 8px 0; font-size: 14px; color: #64748B; font-weight: 600; }
    .card .value { margin: 0; font-size: 28px; font-weight: 800; color: #1E293B; }
</style>

@section('content')
<div class="cards">
    {{-- CARD 1: Biru --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Mapel Diampu</h3>
                <p class="value">{{ $mapels->count() }}</p>
            </div>
            <div class="card-icon" style="background-color:#EEF2FF; color:#4F46E5;">
                <i class="ph ph-chalkboard"></i>
            </div>
        </div>
        <div style="font-size:13px; margin-top:12px; color: #64748B;">
            Semester Ganjil 2023
        </div>
    </div>

    {{-- CARD 2: Merah --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Perlu Dinilai</h3>
                <p class="value">{{ $nilaiBelum }}</p>
            </div>
            <div class="card-icon" style="background-color:#FEF2F2; color:#EF4444;">
                <i class="ph ph-pencil-simple-slash"></i>
            </div>
        </div>
        <div style="font-size:13px; margin-top:12px; color: #EF4444; font-weight:600;">
            Segera selesaikan
        </div>
    </div>

    {{-- CARD 3: Kuning --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3>Tugas Masuk</h3>
                <p class="value">{{ $tugasMasuk }}</p>
            </div>
            <div class="card-icon" style="background-color:#FFFBEB; color:#F59E0B;">
                <i class="ph ph-files"></i>
            </div>
        </div>
        <div style="font-size:13px; margin-top:12px; color: #64748B;">
            Hari ini
        </div>
    </div>
</div>
@endsection
