@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard Siswa</h2>
    <p>Selamat datang, <strong>{{ $user->name }}</strong>!</p>
    
    <h4>Daftar Nilai Anda:</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            
        </tbody>
    </table>
</div>
@endsection