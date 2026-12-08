

@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('heading', 'Dashboard')

@section('menu')
   
    <a href="{{ route('admin.pengguna.index') }}"
       class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
        👥 Manajemen Pengguna
    </a>

    <a href="{{ route('mata-kuliah.index') }}"
       class="{{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}">
        📚 Mata Kuliah
    </a>
@endsection

@section('content')

<style>
    .admin-dashboard {
        color: #1e293b;
        padding-bottom: 30px;
    }

    .admin-dashboard * {
        box-sizing: border-box;
    }

    .welcome-banner {
        background: linear-gradient(120deg, #172554, #1d4ed8);
        color: white;
        padding: 32px;
        border-radius: 16px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner h1 {
        font-size: 27px;
        margin: 0 0 10px;
        font-weight: 700;
    }

    .welcome-banner p {
        color: #dbeafe;
        margin: 0;
        font-size: 14px;
    }

    .welcome-label {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 16px;
    }

    .section-heading {
        margin-bottom: 16px;
    }

    .section-heading h2 {
        font-size: 18px;
        margin: 0 0 5px;
        color: #172554;
    }

    .section-heading p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 13px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 16px;
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15,23,42,.07);
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .icon-blue {
        background: #dbeafe;
    }

    .icon-purple {
        background: #ede9fe;
    }

    .icon-green {
        background: #dcfce7;
    }

    .stat-card h3 {
        font-size: 14px;
        color: #64748b;
        margin: 0 0 6px;
        font-weight: 500;
    }

    .stat-card p {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .management-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .management-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
    }

    .management-icon {
        width: 46px;
        height: 46px;
        border-radius: 11px;
        background: #eff6ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 17px;
    }

    .management-card h3 {
        font-size: 17px;
        color: #172554;
        margin: 0 0 9px;
    }

    .management-card p {
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 20px;
        min-height: 44px;
    }

    .button-group {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .admin-dashboard .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .admin-dashboard .primary-btn {
        background: #2563eb;
        color: white;
    }

    .admin-dashboard .primary-btn:hover {
        background: #1d4ed8;
    }

    .admin-dashboard .secondary-btn {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .admin-dashboard .secondary-btn:hover {
        background: #dbeafe;
    }

    .profile-panel {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
    }

    .profile-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #dbeafe;
        color: #1d4ed8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
    }

    .profile-header h3 {
        margin: 0 0 5px;
        font-size: 16px;
    }

    .profile-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .profile-details {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .profile-item {
        padding: 14px;
        background: #f8fafc;
        border-radius: 9px;
    }

    .profile-item span {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .profile-item strong {
        color: #1e293b;
        font-size: 14px;
        word-break: break-word;
    }

    @media(max-width: 900px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 600px) {
        .welcome-banner {
            padding: 24px 20px;
        }

        .welcome-banner h1 {
            font-size: 21px;
        }

        .stats-grid,
        .management-grid,
        .profile-details {
            grid-template-columns: 1fr;
        }

        .management-card {
            padding: 20px;
        }
    }
</style>

<div class="admin-dashboard">

    {{-- Welcome Banner --}}
    <div class="welcome-banner">

        <div class="welcome-label">
            ADMINISTRATOR PANEL
        </div>

        <h1>
            Selamat Datang, {{ auth()->user()->name }}!
        </h1>

        <p>
            Selamat bekerja. Kelola aktivitas akademik dan
            pembelajaran melalui sistem EduLearn.
        </p>

    </div>


    {{-- Statistik --}}
    <div class="section-heading">
        <h2>Ringkasan Sistem</h2>
        <p>Menu utama pengelolaan sistem akademik.</p>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon icon-blue">👨‍🎓</div>
            <div>
                <h3>Data Mahasiswa</h3>
                <p>Pengelolaan Pengguna</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-purple">👨‍🏫</div>
            <div>
                <h3>Data Dosen</h3>
                <p>Pengelolaan Pengguna</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">📚</div>
            <div>
                <h3>Mata Kuliah</h3>
                <p>Manajemen Akademik</p>
            </div>
        </div>

    </div>


    {{-- Menu Pengelolaan --}}
    <div class="section-heading">
        <h2>Menu Pengelolaan</h2>
        <p>Pilih layanan yang ingin Anda kelola.</p>
    </div>

    <div class="management-grid">

        {{-- Manajemen Pengguna --}}
        <div class="management-card">

            <div class="management-icon">
                👥
            </div>

            <h3>Manajemen Pengguna</h3>

            <p>
                Kelola akun Administrator, Dosen, dan Mahasiswa
                yang terdaftar dalam sistem EduLearn.
            </p>

            <div class="button-group">

                <a href="{{ route('admin.pengguna.index') }}"
                   class="action-btn primary-btn">
                    Kelola Pengguna →
                </a>

                <a href="{{ route('admin.pengguna.create') }}"
                   class="action-btn secondary-btn">
                    + Tambah Pengguna
                </a>

            </div>

        </div>


        {{-- Manajemen Mata Kuliah --}}
        <div class="management-card">

            <div class="management-icon">
                📖
            </div>

            <h3>Manajemen Mata Kuliah</h3>

            <p>
                Kelola data mata kuliah, kode mata kuliah,
                jumlah SKS, semester, dan dosen pengampu.
            </p>

            <div class="button-group">

                <a href="{{ route('mata-kuliah.index') }}"
                   class="action-btn primary-btn">
                    Kelola Mata Kuliah →
                </a>

                <a href="{{ route('mata-kuliah.create') }}"
                   class="action-btn secondary-btn">
                    + Tambah Mata Kuliah
                </a>

            </div>

        </div>

    </div>


    {{-- Informasi Administrator --}}
    <div class="section-heading">
        <h2>Profil Administrator</h2>
        <p>Informasi akun yang sedang digunakan.</p>
    </div>

    <div class="profile-panel">

        <div class="profile-header">

            <div class="profile-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <h3>{{ auth()->user()->name }}</h3>
                <p>Administrator EduLearn</p>
            </div>

        </div>

        <div class="profile-details">

            <div class="profile-item">
                <span>Nama Lengkap</span>
                <strong>{{ auth()->user()->name }}</strong>
            </div>

            <div class="profile-item">
                <span>Email</span>
                <strong>{{ auth()->user()->email }}</strong>
            </div>

            <div class="profile-item">
                <span>Role Pengguna</span>
                <strong>Administrator</strong>
            </div>

            <div class="profile-item">
                <span>Nomor Induk</span>
                <strong>
                    {{ auth()->user()->nomor_induk ?? '-' }}
                </strong>
            </div>

        </div>

    </div>

</div>

@endsection
