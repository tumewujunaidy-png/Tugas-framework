```php
@extends('layouts.app')

@section('title', 'Kelola Pengguna')
@section('heading', 'Kelola Pengguna')

@section('content')

<style>
    .user-page {
        color: #1e293b;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 27px;
        font-weight: 750;
        margin: 0 0 7px;
        color: #172554;
    }

    .page-header p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 18px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        transition: .2s;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .15);
    }

    .btn-add:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-1px);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 14px;
        padding: 21px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .icon-blue {
        background: #eff6ff;
    }

    .icon-purple {
        background: #f3e8ff;
    }

    .icon-green {
        background: #dcfce7;
    }

    .stat-info h3 {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin: 0 0 6px;
    }

    .stat-number {
        color: #172554;
        font-size: 25px;
        font-weight: 750;
        line-height: 1.2;
    }

    .user-panel {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 14px;
        padding: 23px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .panel-header h3 {
        font-size: 18px;
        font-weight: 700;
        color: #172554;
        margin: 0 0 5px;
    }

    .panel-header p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .filter-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding: 15px;
        background: #f8fafc;
        border: 1px solid #edf1f6;
        border-radius: 11px;
    }

    .filter-form input,
    .filter-form select {
        min-height: 42px;
        padding: 9px 12px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        background: white;
        color: #334155;
        font-size: 13px;
        outline: none;
    }

    .filter-form input {
        flex: 1;
        min-width: 220px;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
    }

    .btn-filter,
    .btn-reset {
        min-height: 42px;
        padding: 9px 16px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .btn-filter {
        background: #2563eb;
        color: white;
    }

    .btn-filter:hover {
        background: #1d4ed8;
    }

    .btn-reset {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-reset:hover {
        background: #cbd5e1;
        color: #1e293b;
    }

    .table-wrapper {
        overflow-x: auto;
        border: 1px solid #edf1f6;
        border-radius: 10px;
    }

    .user-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .user-table thead {
        background: #f8fafc;
    }

    .user-table th {
        padding: 14px 15px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .user-table td {
        padding: 14px 15px;
        font-size: 13px;
        color: #475569;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .user-table tbody tr:hover {
        background: #f8fbff;
    }

    .user-table tbody tr:last-child td {
        border-bottom: none;
    }

    .user-name {
        color: #1e293b;
        font-weight: 650;
    }

    .user-email {
        color: #64748b;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .role-dosen {
        color: #0369a1;
        background: #e0f2fe;
    }

    .role-mahasiswa {
        color: #15803d;
        background: #dcfce7;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .btn-edit,
    .btn-delete {
        border: none;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-edit {
        color: #1d4ed8;
        background: #eff6ff;
    }

    .btn-edit:hover {
        background: #dbeafe;
        color: #1e40af;
    }

    .btn-delete {
        color: #dc2626;
        background: #fef2f2;
    }

    .btn-delete:hover {
        background: #fee2e2;
    }

    .empty-state {
        padding: 45px 20px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .empty-icon {
        display: block;
        font-size: 35px;
        margin-bottom: 10px;
    }

    .alert-custom {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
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

    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .pagination-info {
        color: #64748b;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .user-panel {
            padding: 16px;
        }

        .panel-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .filter-form {
            flex-direction: column;
        }

        .filter-form input,
        .filter-form select,
        .filter-form button,
        .filter-form a {
            width: 100%;
        }

        .page-header h1 {
            font-size: 23px;
        }
    }
</style>

<div class="user-page">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <h1>Kelola Pengguna</h1>
            <p>Kelola akun Dosen dan Mahasiswa pada platform EduLearn.</p>
        </div>

        <a href="{{ route('admin.pengguna.create') }}" class="btn-add">
            <span>＋</span> Tambah Pengguna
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
            <div class="stat-icon icon-blue">👥</div>
            <div class="stat-info">
                <h3>Total Pengguna</h3>
                <div class="stat-number">
                    {{ \App\Models\User::whereIn('role', ['dosen', 'mahasiswa'])->count() }}
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-purple">👨‍🏫</div>
            <div class="stat-info">
                <h3>Total Dosen</h3>
                <div class="stat-number">
                    {{ \App\Models\User::where('role', 'dosen')->count() }}
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">👨‍🎓</div>
            <div class="stat-info">
                <h3>Total Mahasiswa</h3>
                <div class="stat-number">
                    {{ \App\Models\User::where('role', 'mahasiswa')->count() }}
                </div>
            </div>
        </div>

    </div>

    {{-- Panel Daftar Pengguna --}}
    <div class="user-panel">

        <div class="panel-header">
            <div>
                <h3>Daftar Pengguna</h3>
                <p>Informasi akun Dosen dan Mahasiswa yang terdaftar.</p>
            </div>
        </div>

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('admin.pengguna.index') }}"
              method="GET"
              class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Cari nama, email, atau nomor induk..."
                value="{{ request('search') }}"
            >

            <select name="role">
                <option value="">Semua Role</option>
                <option value="dosen" {{ request('role') == 'dosen' ? 'selected' : '' }}>
                    Dosen
                </option>
                <option value="mahasiswa" {{ request('role') == 'mahasiswa' ? 'selected' : '' }}>
                    Mahasiswa
                </option>
            </select>

            <button type="submit" class="btn-filter">
                🔍 Cari
            </button>

            <a href="{{ route('admin.pengguna.index') }}" class="btn-reset">
                ↻ Reset
            </a>

        </form>

        {{-- Tabel --}}
        <div class="table-wrapper">
            <table class="user-table">

                <thead>
                    <tr>
                        <th width="55">No</th>
                        <th>Nama Pengguna</th>
                        <th>Nomor Induk</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $index => $user)

                        <tr>
                            <td>
                                {{ $users->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="user-name">
                                    {{ $user->name }}
                                </div>
                            </td>

                            <td>
                                {{ $user->nomor_induk ?? '-' }}
                            </td>

                            <td>
                                <span class="user-email">
                                    {{ $user->email }}
                                </span>
                            </td>

                            <td>
                                @if($user->role === 'dosen')
                                    <span class="role-badge role-dosen">
                                        ● Dosen
                                    </span>
                                @else
                                    <span class="role-badge role-mahasiswa">
                                        ● Mahasiswa
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">

                                    <a href="{{ route('admin.pengguna.edit', $user->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.pengguna.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <span class="empty-icon">👤</span>
                                <strong>Data pengguna tidak ditemukan</strong>
                                <div style="font-size:12px; margin-top:6px;">
                                    Silakan ubah kata kunci pencarian atau filter role.
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="pagination-wrapper">

            <div class="pagination-info">
                @if($users->total() > 0)
                    Menampilkan {{ $users->firstItem() }}
                    sampai {{ $users->lastItem() }}
                    dari {{ $users->total() }} pengguna
                @else
                    Tidak ada data pengguna
                @endif
            </div>

            <div>
                {{ $users->withQueryString()->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
```