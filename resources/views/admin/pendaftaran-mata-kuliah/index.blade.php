
@extends('layouts.app')

@section('title', 'Pendaftaran Mata Kuliah')
@section('heading', 'Pendaftaran Mata Kuliah')

@section('content')

<style>
    .registration-page {
        color: #1e293b;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 26px;
        font-weight: 750;
        color: #172554;
        margin: 0 0 7px;
    }

    .page-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
        box-shadow: 0 4px 10px rgba(37,99,235,.15);
        transition: .2s;
    }

    .btn-add:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-1px);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 13px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 3px 12px rgba(15,23,42,.035);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
        flex-shrink: 0;
    }

    .blue-icon {
        background: #eff6ff;
    }

    .purple-icon {
        background: #f3e8ff;
    }

    .green-icon {
        background: #dcfce7;
    }

    .stat-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .stat-number {
        color: #172554;
        font-size: 24px;
        font-weight: 750;
    }

    .content-panel {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 14px;
        padding: 23px;
        box-shadow: 0 3px 12px rgba(15,23,42,.035);
    }

    .panel-heading {
        margin-bottom: 20px;
    }

    .panel-heading h3 {
        color: #172554;
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .panel-heading p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .alert-custom {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
        font-weight: 500;
    }

    .alert-success-custom {
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .alert-danger-custom {
        color: #991b1b;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    .table-wrapper {
        overflow-x: auto;
        border: 1px solid #edf1f6;
        border-radius: 10px;
    }

    .registration-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }

    .registration-table thead {
        background: #f8fafc;
    }

    .registration-table th {
        padding: 14px 15px;
        text-align: left;
        color: #475569;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .registration-table td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .registration-table tbody tr:hover {
        background: #f8fbff;
    }

    .registration-table tbody tr:last-child td {
        border-bottom: none;
    }

    .number-cell {
        color: #94a3b8 !important;
        font-weight: 650;
    }

    .course-code {
        display: inline-block;
        padding: 5px 9px;
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .course-name {
        color: #1e293b;
        font-weight: 650;
    }

    .person-name {
        color: #334155;
        font-weight: 550;
    }

    .person-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .person-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        font-size: 14px;
    }

    .empty-badge {
        display: inline-block;
        padding: 6px 10px;
        background: #f1f5f9;
        color: #64748b;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 11px;
        background: #fef2f2;
        color: #dc2626;
        border: none;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        transition: .2s;
    }

    .btn-delete:hover {
        background: #fee2e2;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px !important;
        color: #94a3b8 !important;
    }

    .empty-icon {
        display: block;
        font-size: 35px;
        margin-bottom: 10px;
    }

    @media(max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .content-panel {
            padding: 15px;
        }

        .page-header h1 {
            font-size: 22px;
        }

        .btn-add {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="registration-page">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1>Pendaftaran Mata Kuliah</h1>
            <p>Kelola dan pantau mahasiswa yang terdaftar pada setiap mata kuliah.</p>
        </div>

        <a href="{{ route('admin.pendaftaran-mata-kuliah.create') }}"
           class="btn-add">
            <span>＋</span> Tambah Pendaftaran
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert-custom alert-success-custom">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-custom alert-danger-custom">
            ⚠ {{ session('error') }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue-icon">📚</div>
            <div>
                <div class="stat-label">Total Mata Kuliah</div>
                <div class="stat-number">
                    {{ $mataKuliahs->count() }}
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon purple-icon">👨‍🎓</div>
            <div>
                <div class="stat-label">Total Pendaftaran</div>
                <div class="stat-number">
                    {{ $mataKuliahs->sum(fn($mk) => $mk->mahasiswas->count()) }}
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green-icon">📋</div>
            <div>
                <div class="stat-label">Mata Kuliah Terisi</div>
                <div class="stat-number">
                    {{ $mataKuliahs->filter(fn($mk) => $mk->mahasiswas->isNotEmpty())->count() }}
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Pendaftaran --}}
    <div class="content-panel">

        <div class="panel-heading">
            <h3>Daftar Pendaftaran Mahasiswa</h3>
            <p>Informasi mata kuliah, dosen pengampu, dan mahasiswa yang mengikuti perkuliahan.</p>
        </div>

        <div class="table-wrapper">

            <table class="registration-table">

                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Dosen Pengampu</th>
                        <th>Mahasiswa Terdaftar</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $nomor = 1;
                    @endphp

                    @forelse($mataKuliahs as $mataKuliah)

                        @forelse($mataKuliah->mahasiswas as $mahasiswa)

                            <tr>
                                <td class="number-cell">
                                    {{ $nomor++ }}
                                </td>

                                <td>
                                    <span class="course-code">
                                        {{ $mataKuliah->kode_mk ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="course-name">
                                        {{ $mataKuliah->nama_mk }}
                                    </span>
                                </td>

                                <td>
                                    <span class="person-label">
                                        <span class="person-icon">👨‍🏫</span>
                                        <span class="person-name">
                                            {{ $mataKuliah->dosen->name ?? '-' }}
                                        </span>
                                    </span>
                                </td>

                                <td>
                                    <span class="person-label">
                                        <span class="person-icon">👨‍🎓</span>
                                        <span class="person-name">
                                            {{ $mahasiswa->name }}
                                        </span>
                                    </span>
                                </td>

                                <td>
                                    <form action="{{ route('admin.pendaftaran-mata-kuliah.destroy', [
                                            'mataKuliahId' => $mataKuliah->id,
                                            'mahasiswaId' => $mahasiswa->id
                                        ]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus pendaftaran {{ $mahasiswa->name }} dari mata kuliah {{ $mataKuliah->nama_mk }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            🗑 Hapus
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td class="number-cell">
                                    {{ $nomor++ }}
                                </td>

                                <td>
                                    <span class="course-code">
                                        {{ $mataKuliah->kode_mk ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="course-name">
                                        {{ $mataKuliah->nama_mk }}
                                    </span>
                                </td>

                                <td>
                                    <span class="person-label">
                                        <span class="person-icon">👨‍🏫</span>
                                        <span class="person-name">
                                            {{ $mataKuliah->dosen->name ?? '-' }}
                                        </span>
                                    </span>
                                </td>

                                <td>
                                    <span class="empty-badge">
                                        Belum ada mahasiswa
                                    </span>
                                </td>

                                <td>
                                    <span style="color:#cbd5e1;">—</span>
                                </td>
                            </tr>

                        @endforelse

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <span class="empty-icon">📚</span>
                                <strong>Belum ada data mata kuliah</strong>
                                <div style="font-size:12px; margin-top:6px;">
                                    Tambahkan mata kuliah terlebih dahulu untuk mengelola pendaftaran.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
