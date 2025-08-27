@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Dashboard Guru</h2>
    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
    <h4>Mata Pelajaran yang Anda Ajar:</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Jumlah Siswa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mapels as $key => $mapel)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $mapel->nama_mapel }}</td>
                    <td>{{ $mapel->siswa->count() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Anda belum mengajar mata pelajaran apapun.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>