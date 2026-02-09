@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('header-title', 'Portal Siswa')

@section('content')
    {{-- CARDS --}}
    <div class="cards">
        <div class="card">
            <div style="display:flex; justify-content:space-between;">
                <div><h3>IPK Semester</h3><p class="value">3.85</p></div>
                <div style="background:#EEF2FF; color:var(--primary); padding:10px; border-radius:10px;"><i class="ph ph-trend-up" style="font-size:24px;"></i></div>
            </div>
            <small style="color:var(--success);">Naik 0.2 dari sblmnya</small>
        </div>
        <div class="card">
            <div style="display:flex; justify-content:space-between;">
                <div><h3>Kehadiran</h3><p class="value">98%</p></div>
                <div style="background:#ECFDF5; color:var(--success); padding:10px; border-radius:10px;"><i class="ph ph-check-fat" style="font-size:24px;"></i></div>
            </div>
            <small>Sangat Baik</small>
        </div>
        <div class="card">
            <div style="display:flex; justify-content:space-between;">
                <div><h3>Tugas Belum</h3><p class="value">1</p></div>
                <div style="background:#FEF2F2; color:var(--danger); padding:10px; border-radius:10px;"><i class="ph ph-warning-circle" style="font-size:24px;"></i></div>
            </div>
            <small style="color:var(--danger);">Deadline besok</small>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="table-container">
        <div class="table-header">Tugas & Nilai Terbaru</div>
        <table>
            <thead><tr><th>Mapel</th><th>Tugas / Ujian</th><th>Nilai</th><th>Status</th></tr></thead>
            <tbody>
                <tr>
                    <td style="font-weight:600;">Matematika</td>
                    <td>Ujian Tengah Semester</td>
                    <td style="font-weight:bold;">90</td>
                    <td><span class="status success">Selesai</span></td>
                </tr>
                <tr>
                    <td style="font-weight:600;">Bahasa Inggris</td>
                    <td>Ujian Tengah Semester</td>
                    <td style="font-weight:bold;">85</td>
                    <td><span class="status success">Selesai</span></td>
                </tr>
                <tr>
                    <td style="font-weight:600;">Fisika</td>
                    <td>Laporan Praktikum Listrik</td>
                    <td>-</td>
                    <td><span class="status warning">Menunggu Nilai</span></td>
                </tr>
                <tr>
                    <td style="font-weight:600;">Biologi</td>
                    <td>Tugas Makalah Sel</td>
                    <td>-</td>
                    <td><span class="status danger">Belum Dikumpul</span></td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection