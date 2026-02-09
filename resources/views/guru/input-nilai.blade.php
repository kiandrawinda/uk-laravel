@extends('layouts.app')

@section('title', 'Input Nilai Mapel')

{{-- CSS Khusus Halaman --}}
<style>
    .page-header {
        margin-bottom: 32px;
    }
    .page-header h2 {
        margin: 0;
        color: #1E293B;
        font-size: 24px;
        font-weight: 700;
    }
    .page-header p {
        margin: 8px 0 0 0;
        color: #64748B;
    }

    /* Grid Layout untuk Kartu */
    .mapel-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 24px;
    }

    /* Desain Kartu Mapel */
    .mapel-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #E2E8F0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    /* Efek Hover */
    .mapel-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        border-color: #4F46E5;
    }

    /* Dekorasi Icon Background */
    .card-icon-bg {
        position: absolute;
        top: -10px;
        right: -10px;
        width: 80px;
        height: 80px;
        background: #EEF2FF;
        border-radius: 50%;
        z-index: 0;
        opacity: 0.5;
    }
    
    .card-icon-main {
        font-size: 32px;
        color: #4F46E5;
        margin-bottom: 16px;
        position: relative;
        z-index: 1;
    }

    .mapel-name {
        font-size: 18px;
        font-weight: 700;
        color: #1E293B;
        margin: 0 0 8px 0;
        position: relative;
        z-index: 1;
    }

    .mapel-info {
        font-size: 13px;
        color: #64748B;
        margin-bottom: 24px;
        position: relative;
        z-index: 1;
    }

    /* Tombol Full Width */
    .btn-full {
        display: block;
        text-align: center;
        text-decoration: none;
        width: 100%;
        padding: 12px;
        background: #4F46E5;
        color: white;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        transition: background 0.2s;
        position: relative;
        z-index: 1;
    }
    .btn-full:hover {
        background: #4338ca;
    }

    /* State Kosong (Jika tidak ada data) */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px;
        background: white;
        border-radius: 16px;
        color: #64748B;
        border: 1px dashed #CBD5E1;
    }
</style>

@section('content')
<div class="page-header">
    <h2>Daftar Mata Pelajaran</h2>
    <p>Pilih mata pelajaran untuk melihat detail atau memasukkan nilai siswa.</p>
</div>

@if($mapels->count() > 0)
    <div class="mapel-grid">
        @foreach($mapels as $p)
        <div class="mapel-card">
            {{-- Dekorasi --}}
            <div class="card-icon-bg"></div>
            
            {{-- Konten --}}
            <div>
                <div class="card-icon-main">
                    <i class="ph ph-books"></i>
                </div>
                <h3 class="mapel-name">
                    {{ $p->mapel->nama_mapel ?? 'Nama mapel tidak ditemukan' }}
                </h3>
                <div class="mapel-info">
                    Anda bertugas sebagai pengampu pada mapel ini.
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <a href="{{ route('guru.mapel.nilai', $p->mapel->id) }}" class="btn-full">
                <i class="ph ph-pencil-simple-line"></i> Lihat / Input Nilai
            </a>
        </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <i class="ph ph-warning-circle" style="font-size: 48px; margin-bottom: 16px;"></i>
        <h3>Belum ada mata pelajaran</h3>
        <p>Anda belum diampu ke mata pelajaran manapun saat ini.</p>
    </div>
@endif

@endsection