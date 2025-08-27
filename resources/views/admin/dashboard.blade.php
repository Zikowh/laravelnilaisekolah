@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
    
    <h4>Statistik Sekolah:</h4>
    <ul>
        <li>Total Siswa: {{ $totalSiswa }}</li>
        <li>Total Guru: {{ $totalGuru }}</li>
        <!-- Tambahkan statistik lainnya sesuai kebutuhan -->
    </ul>

    <h4>Pengaturan:</h4>
    <ul>
        <!-- Tambahkan link pengaturan lainnya sesuai kebutuhan -->
    </ul>
</div>
@endsection