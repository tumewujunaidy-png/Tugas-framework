
@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('heading', 'Dashboard Dosen')

@section('content')

<div class="content-title">
    <h1>Selamat Datang, {{ auth()->user()->name }} 👋</h1>
    <p>Kelola kegiatan pembelajaran dan materi perkuliahan Anda.</p>
</div>

<div class="cards">

    <a href="{{ route('mata-kuliah.index') }}"
       class="card"
       style="text-decoration:none; color:inherit; cursor:pointer;">
        <div class="icon">📚</div>
        <h3>Mata Kuliah</h3>
        <div class="number">{{ $jumlahMataKuliah }}</div>
        <p>Lihat daftar mata kuliah</p>
    </a>

    <a href="{{ route('dosen.materi.index') }}"
       class="card"
       style="text-decoration:none; color:inherit; cursor:pointer;">
        <div class="icon">📖</div>
        <h3>Materi Pembelajaran</h3>
        <div class="number">{{ $jumlahMateri }}</div>
        <p>Kelola materi perkuliahan</p>
    </a>

    <a href="{{ route('dosen.tugas.index') }}"
       class="card"
       style="text-decoration:none; color:inherit; cursor:pointer;">
        <div class="icon">📝</div>
        <h3>Tugas</h3>
        <div class="number">{{ $jumlahTugas ?? 0 }}</div>
        <p>Kelola tugas mahasiswa</p>
    </a>

</div>

<div class="panel">
    <h3>Informasi Dosen</h3>
    <p>Nama: {{ auth()->user()->name }}</p>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Nomor Induk: {{ auth()->user()->nomor_induk ?? '-' }}</p>
    <p>Status: Dosen</p>
</div>

@endsection
