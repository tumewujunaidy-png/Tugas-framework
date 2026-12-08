
@extends('layouts.app')

@section('content')

<style>
    .task-page {
        color: #243247;
        font-family: inherit;
    }

    .task-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 28px;
    }

    .task-eyebrow {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .task-title {
        font-size: 27px;
        font-weight: 750;
        color: #172b4d;
        margin: 0 0 7px;
        letter-spacing: -.6px;
    }

    .task-subtitle {
        color: #7b8798;
        font-size: 14px;
        margin: 0;
    }

    .btn-add-task {
        background: #2457d6;
        color: #fff;
        border: 1px solid #2457d6;
        border-radius: 9px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        transition: .2s ease;
        box-shadow: 0 4px 10px rgba(36, 87, 214, .14);
    }

    .btn-add-task:hover {
        background: #1948bd;
        color: #fff;
        transform: translateY(-1px);
    }

    .task-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 105px;
        box-shadow: 0 2px 8px rgba(20, 35, 60, .025);
    }

    .stat-icon {
        width: 47px;
        height: 47px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .stat-icon.blue {
        background: #edf3ff;
        color: #3265d9;
    }

    .stat-icon.green {
        background: #eaf8f1;
        color: #239765;
    }

    .stat-icon.red {
        background: #fff0ef;
        color: #df625a;
    }

    .stat-label {
        font-size: 12px;
        color: #8792a3;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .stat-number {
        font-size: 25px;
        font-weight: 750;
        color: #1d2e49;
        line-height: 1.1;
    }

    .task-panel {
        background: #fff;
        border: 1px solid #e9edf3;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(20, 35, 60, .035);
        overflow: hidden;
    }

    .task-panel-header {
        padding: 21px 23px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        border-bottom: 1px solid #edf0f4;
    }

    .panel-title {
        color: #1c2e49;
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 5px;
    }

    .panel-description {
        color: #8a95a5;
        font-size: 12px;
        margin: 0;
    }

    .task-count {
        background: #edf3ff;
        color: #2457d6;
        font-size: 12px;
        font-weight: 700;
        padding: 7px 12px;
        border-radius: 7px;
    }

    .task-toolbar {
        padding: 17px 23px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .task-search {
        position: relative;
        width: 280px;
        max-width: 100%;
    }

    .task-search input {
        width: 100%;
        border: 1px solid #e2e7ef;
        background: #fafbfd;
        border-radius: 8px;
        padding: 10px 13px 10px 37px;
        font-size: 12px;
        outline: none;
        color: #34445b;
    }

    .task-search input:focus {
        border-color: #8ba9ed;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(36, 87, 214, .07);
    }

    .task-search i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #98a3b3;
        font-size: 14px;
    }

    .task-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .task-table thead th {
        background: #f8fafd;
        color: #778397;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .65px;
        text-transform: uppercase;
        padding: 14px 15px;
        border-bottom: 1px solid #edf0f4;
        white-space: nowrap;
    }

    .task-table tbody td {
        padding: 17px 15px;
        border-bottom: 1px solid #f0f2f6;
        font-size: 12px;
        color: #536176;
        vertical-align: middle;
    }

    .task-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .task-table tbody tr:hover {
        background: #fbfcff;
    }

    .task-number {
        color: #9aa5b4;
        font-weight: 650;
    }

    .course-name {
        color: #34445c;
        font-weight: 650;
        min-width: 135px;
    }

    .assignment-title {
        color: #1e304c;
        font-weight: 700;
        min-width: 150px;
    }

    .deadline-date {
        color: #34445c;
        font-weight: 650;
        white-space: nowrap;
    }

    .deadline-time {
        display: block;
        color: #9aa4b2;
        font-size: 11px;
        margin-top: 4px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 5px;
        padding: 5px 8px;
        margin-top: 7px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-active {
        color: #21845b;
        background: #eaf7f0;
    }

    .status-expired {
        color: #cf514b;
        background: #fff0ef;
    }

    .file-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #3265d9;
        font-weight: 650;
        font-size: 11px;
        text-decoration: none;
        white-space: nowrap;
    }

    .file-link:hover {
        color: #1948bd;
        text-decoration: underline;
    }

    .no-file {
        color: #a0a9b6;
        font-size: 11px;
    }

    /* TOMBOL AKSI */
    .task-actions {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
        white-space: nowrap;
    }

    .action-btn {
        min-height: 32px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: 1px solid;
        background: #fff;
        font-size: 11px;
        font-weight: 650;
        padding: 0 10px;
        gap: 6px;
        transition: .15s ease;
    }

    .action-submit {
        color: #23885f;
        border-color: #d5eee2;
    }

    .action-edit {
        color: #c58a28;
        border-color: #f2e5c9;
    }

    .action-delete {
        color: #d45b55;
        border-color: #f4dedd;
        cursor: pointer;
    }

    .action-submit:hover {
        color: #176c49;
        background: #effaf4;
    }

    .action-edit:hover {
        color: #a87319;
        background: #fff8e9;
    }

    .action-delete:hover {
        color: #bd3933;
        background: #fff1f0;
        border-color: #e9b5b2;
    }

    .action-btn:hover {
        transform: translateY(-1px);
    }

    .task-actions form {
        display: inline-flex;
        margin: 0;
    }

    .task-empty {
        text-align: center;
        padding: 65px 20px;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 17px;
        border-radius: 17px;
        background: #f1f5fb;
        color: #8292aa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .task-empty h5 {
        color: #243750;
        font-size: 16px;
        font-weight: 750;
        margin-bottom: 7px;
    }

    .task-empty p {
        color: #8994a4;
        font-size: 12px;
        margin-bottom: 19px;
    }

    .task-panel-footer {
        border-top: 1px solid #edf0f4;
        padding: 14px 23px;
        color: #929dad;
        font-size: 11px;
    }

    @media (max-width: 768px) {
        .task-title {
            font-size: 22px;
        }

        .task-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .stat-card {
            min-height: 85px;
            padding: 15px;
        }

        .task-toolbar {
            align-items: stretch;
        }

        .task-search {
            width: 100%;
        }

        .task-panel-header {
            padding: 17px;
        }

        .task-table thead th,
        .task-table tbody td {
            padding: 13px 12px;
        }
    }
</style>

<div class="container-fluid py-4 task-page">

    {{-- HEADER --}}
    <div class="task-header">
        <div>
            <div class="task-eyebrow">Manajemen Akademik</div>
            <h2 class="task-title">Tugas Perkuliahan</h2>
            <p class="task-subtitle">
                Kelola informasi tugas, tenggat waktu, dan pengumpulan mahasiswa.
            </p>
        </div>

        <a href="{{ route('dosen.tugas.create') }}" class="btn-add-task">
            <i class="bi bi-plus-lg"></i>
            Buat Tugas Baru
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4"
             role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="task-stats">

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="bi bi-journal-text"></i>
            </div>
            <div>
                <div class="stat-label">Total Tugas</div>
                <div class="stat-number">{{ $tugas->count() }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-calendar-check"></i>
            </div>
            <div>
                <div class="stat-label">Tugas Aktif</div>
                <div class="stat-number">
                    {{ $tugas->filter(fn($item) => $item->deadline && now()->lessThanOrEqualTo($item->deadline))->count() }}
                </div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">
                <i class="bi bi-calendar-x"></i>
            </div>
            <div>
                <div class="stat-label">Deadline Terlewat</div>
                <div class="stat-number">
                    {{ $tugas->filter(fn($item) => $item->deadline && now()->greaterThan($item->deadline))->count() }}
                </div>
            </div>
        </div>

    </div>

    {{-- PANEL DATA --}}
    <div class="task-panel">

        <div class="task-panel-header">
            <div>
                <h5 class="panel-title">Daftar Tugas</h5>
                <p class="panel-description">
                    Informasi tugas perkuliahan yang telah dibuat.
                </p>
            </div>

            <span class="task-count">
                {{ $tugas->count() }} Data Tugas
            </span>
        </div>

        @if ($tugas->isNotEmpty())

            <div class="task-toolbar">
                <div class="task-search">
                    <i class="bi bi-search"></i>
                    <input type="text"
                           id="searchTugas"
                           placeholder="Cari mata kuliah atau judul tugas...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="task-table" id="tabelTugas">

                    <thead>
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Mata Kuliah</th>
                            <th>Judul Tugas</th>
                            <th>Deadline</th>
                            <th>Dokumen</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tugas as $item)
                            <tr>
                                <td class="ps-4 task-number">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="course-name">
                                        {{ $item->mataKuliah->nama_mk ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="assignment-title">
                                        {{ $item->judul }}
                                    </div>
                                </td>

                                <td>
                                    @if ($item->deadline)
                                        <div class="deadline-date">
                                            {{ $item->deadline->format('d M Y') }}
                                        </div>

                                        <span class="deadline-time">
                                            {{ $item->deadline->format('H:i') }} WIB
                                        </span>

                                        @if (now()->greaterThan($item->deadline))
                                            <span class="status-badge status-expired">
                                                <i class="bi bi-clock-history"></i>
                                                Terlewat
                                            </span>
                                        @else
                                            <span class="status-badge status-active">
                                                <i class="bi bi-check-circle"></i>
                                                Aktif
                                            </span>
                                        @endif
                                    @else
                                        <span class="no-file">Tidak ditentukan</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($item->file_tugas)
                                        <a href="{{ asset('storage/' . $item->file_tugas) }}"
                                           target="_blank"
                                           class="file-link">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                            Lihat Dokumen
                                        </a>
                                    @else
                                        <span class="no-file">
                                            Tidak ada dokumen
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="task-actions">

                                        {{-- PENGUMPULAN --}}
                                        <a href="{{ route('dosen.tugas.pengumpulan', $item->id) }}"
                                           class="action-btn action-submit"
                                           title="Lihat Pengumpulan">
                                            <i class="bi bi-people"></i>
                                            Pengumpulan
                                        </a>

                                        {{-- EDIT TUGAS --}}
                                        <a href="{{ route('dosen.tugas.edit', $item->id) }}"
                                           class="action-btn action-edit"
                                           title="Edit Tugas">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit Tugas
                                        </a>

                                        {{-- HAPUS TUGAS --}}
                                        <form action="{{ route('dosen.tugas.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Data yang dihapus tidak dapat dikembalikan.')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn action-delete"
                                                    title="Hapus Tugas">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="task-panel-footer">
                Menampilkan {{ $tugas->count() }} data tugas perkuliahan.
            </div>

        @else

            <div class="task-empty">
                <div class="empty-icon">
                    <i class="bi bi-folder2-open"></i>
                </div>

                <h5>Belum Ada Tugas Perkuliahan</h5>

                <p>
                    Mulai dengan membuat tugas baru untuk mahasiswa.
                </p>

                <a href="{{ route('dosen.tugas.create') }}"
                   class="btn-add-task">
                    <i class="bi bi-plus-lg"></i>
                    Buat Tugas Baru
                </a>
            </div>

        @endif

    </div>

</div>

{{-- PENCARIAN TABEL --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('searchTugas');
        const rows = document.querySelectorAll('#tabelTugas tbody tr');

        if (input) {
            input.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();

                rows.forEach(function (row) {
                    row.style.display = row.textContent
                        .toLowerCase()
                        .includes(keyword) ? '' : 'none';
                });
            });
        }
    });
</script>

@endsection
