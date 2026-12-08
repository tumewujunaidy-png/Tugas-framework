
@extends('layouts.app')

@section('title', 'Pengumpulan Tugas')

@section('content')

@php
    $totalPengumpulan = $pengumpulan->count();
    $sudahDinilai = $pengumpulan->whereNotNull('nilai')->count();
    $belumDinilai = $totalPengumpulan - $sudahDinilai;

    $persentasePenilaian = $totalPengumpulan > 0
        ? round(($sudahDinilai / $totalPengumpulan) * 100)
        : 0;
@endphp

<style>
    .submission-page {
        --blue: #3157d5;
        --blue-dark: #2445b5;
        --ink: #19243a;
        --muted: #7b8799;
        --line: #e9edf3;
        color: var(--ink);
        font-family: inherit;
    }

    .submission-page .page-heading {
        margin-bottom: 24px;
    }

    .submission-page .eyebrow {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        color: var(--blue);
        font-size: 11px;
        font-weight: 750;
        letter-spacing: 1.1px;
        text-transform: uppercase;
    }

    .submission-page .page-title {
        margin: 0;
        color: var(--ink);
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -.6px;
    }

    .submission-page .page-description {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: 13px;
    }

    .submission-page .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: white;
        color: #526078;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        transition: .2s;
    }

    .submission-page .back-button:hover {
        border-color: var(--blue);
        color: var(--blue);
        background: #f7f9ff;
    }

    .submission-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .submission-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 100px;
        padding: 19px;
        border: 1px solid var(--line);
        border-radius: 13px;
        background: white;
        box-shadow: 0 2px 8px rgba(25, 36, 58, .025);
    }

    .stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 43px;
        width: 43px;
        height: 43px;
        border-radius: 11px;
        font-size: 19px;
    }

    .stat-icon.blue {
        background: #edf2ff;
        color: #3157d5;
    }

    .stat-icon.green {
        background: #eaf7ef;
        color: #25945a;
    }

    .stat-icon.orange {
        background: #fff5e8;
        color: #d58a23;
    }

    .stat-label {
        margin-bottom: 5px;
        color: var(--muted);
        font-size: 11px;
        font-weight: 600;
    }

    .stat-number {
        color: var(--ink);
        font-size: 24px;
        font-weight: 750;
        line-height: 1;
    }

    .submission-card {
        margin-bottom: 20px;
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: white;
        box-shadow: 0 3px 12px rgba(25, 36, 58, .025);
    }

    .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 19px 22px;
        border-bottom: 1px solid var(--line);
    }

    .card-heading h5 {
        margin: 0;
        color: var(--ink);
        font-size: 14px;
        font-weight: 750;
    }

    .card-heading p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 11px;
    }

    .card-content {
        padding: 22px;
    }

    .assignment-title {
        margin-bottom: 17px;
        color: var(--ink);
        font-size: 18px;
        font-weight: 750;
    }

    .assignment-details {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .assignment-detail {
        padding: 13px 15px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: #fafbfe;
    }

    .assignment-detail span {
        display: block;
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 10px;
        font-weight: 650;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .assignment-detail strong {
        color: var(--ink);
        font-size: 12px;
        font-weight: 700;
    }

    .grading-progress {
        margin-top: 19px;
    }

    .progress-heading {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
        color: #68758a;
        font-size: 11px;
        font-weight: 650;
    }

    .progress-track {
        height: 6px;
        overflow: hidden;
        border-radius: 20px;
        background: #edf0f5;
    }

    .progress-fill {
        height: 100%;
        border-radius: 20px;
        background: #3157d5;
    }

    .submission-table-wrap {
        overflow-x: auto;
    }

    .submission-table {
        width: 100%;
        min-width: 1250px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .submission-table thead th {
        padding: 13px 15px;
        border-bottom: 1px solid var(--line);
        background: #f8f9fc;
        color: #758198;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .55px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .submission-table tbody td {
        padding: 16px 15px;
        border-bottom: 1px solid #f0f2f6;
        color: #536078;
        font-size: 12px;
        vertical-align: middle;
    }

    .submission-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .submission-table tbody tr:hover {
        background: #fbfcff;
    }

    .student-profile {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 155px;
    }

    .student-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #edf2ff;
        color: var(--blue);
        font-size: 13px;
        font-weight: 750;
        text-transform: uppercase;
    }

    .student-name {
        color: var(--ink);
        font-size: 12px;
        font-weight: 700;
    }

    .student-id {
        margin-top: 3px;
        color: var(--muted);
        font-size: 10px;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status.success {
        background: #eaf7ef;
        color: #21834b;
    }

    .status.warning {
        background: #fff5e5;
        color: #ad751b;
    }

    .status.danger {
        background: #fff0f0;
        color: #c34a4a;
    }

    .file-buttons {
        display: flex;
        gap: 6px;
    }

    .file-buttons a {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 8px;
        border: 1px solid var(--line);
        border-radius: 6px;
        color: #536078;
        background: white;
        font-size: 10px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
    }

    .file-buttons a:hover {
        border-color: var(--blue);
        color: var(--blue);
    }

    .file-name {
        display: block;
        max-width: 150px;
        margin-top: 6px;
        color: var(--muted);
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .grade-value {
        color: #21834b;
        font-size: 13px;
        font-weight: 750;
    }

    .feedback-text {
        display: block;
        max-width: 170px;
        color: #66738a;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .grading-form {
        width: 225px;
        padding: 12px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: #fafbfe;
    }

    .grading-form label {
        display: block;
        margin-bottom: 5px;
        color: #647087;
        font-size: 10px;
        font-weight: 700;
    }

    .grading-form .form-control {
        margin-bottom: 10px;
        border-color: #e4e8ef;
        border-radius: 7px;
        background: white;
        font-size: 11px;
    }

    .grading-form .form-control:focus {
        border-color: var(--blue);
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .08);
    }

    .grading-form button {
        width: 100%;
        padding: 8px;
        border: 0;
        border-radius: 7px;
        background: var(--blue);
        color: white;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .grading-form button:hover {
        background: var(--blue-dark);
    }

    .edit-submission-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 11px;
        border: 1px solid #f0d58c;
        border-radius: 7px;
        background: #fff7df;
        color: #956510;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s;
    }

    .edit-submission-button:hover {
        background: #ffedbd;
        color: #76500b;
        border-color: #e8c56c;
    }

    .empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin-bottom: 14px;
        border-radius: 15px;
        background: #edf2ff;
        color: var(--blue);
        font-size: 24px;
    }

    .empty-state h6 {
        margin-bottom: 6px;
        color: var(--ink);
        font-size: 14px;
        font-weight: 750;
    }

    .empty-state p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
    }

    @media(max-width: 900px) {
        .assignment-details {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 600px) {
        .submission-page .page-title {
            font-size: 21px;
        }

        .submission-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .submission-stat {
            min-height: 78px;
            padding: 14px;
        }

        .card-heading,
        .card-content {
            padding: 16px;
        }

        .page-heading {
            align-items: flex-start !important;
        }
    }
</style>

<div class="container-fluid py-4 submission-page">

    {{-- PAGE HEADING --}}
    <div class="page-heading d-flex justify-content-between align-items-center gap-3">
        <div>
            <div class="eyebrow">
                <i class="bi bi-mortarboard-fill"></i>
                Sistem Informasi Akademik
            </div>

            <h3 class="page-title">Pengumpulan Tugas</h3>

            <p class="page-description">
                Pantau pengumpulan dan kelola penilaian tugas mahasiswa.
            </p>
        </div>

        <a href="{{ route('dosen.tugas.index') }}" class="back-button">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTICS --}}
    <div class="submission-stats">

        <div class="submission-stat">
            <div class="stat-icon blue">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="stat-label">Total Pengumpulan</div>
                <div class="stat-number">{{ $totalPengumpulan }}</div>
            </div>
        </div>

        <div class="submission-stat">
            <div class="stat-icon green">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <div class="stat-label">Sudah Dinilai</div>
                <div class="stat-number">{{ $sudahDinilai }}</div>
            </div>
        </div>

        <div class="submission-stat">
            <div class="stat-icon orange">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <div class="stat-label">Belum Dinilai</div>
                <div class="stat-number">{{ $belumDinilai }}</div>
            </div>
        </div>

    </div>

    {{-- TASK INFORMATION --}}
    <section class="submission-card">

        <div class="card-heading">
            <div>
                <h5>Informasi Tugas</h5>
                <p>Detail tugas yang sedang diperiksa.</p>
            </div>

            <i class="bi bi-journal-text text-primary fs-5"></i>
        </div>

        <div class="card-content">

            <h4 class="assignment-title">
                {{ $tugas->judul }}
            </h4>

            <div class="assignment-details">

                <div class="assignment-detail">
                    <span>Mata Kuliah</span>
                    <strong>
                        <i class="bi bi-book me-1 text-primary"></i>
                        {{ $tugas->mataKuliah->nama_mk ?? '-' }}
                    </strong>
                </div>

                <div class="assignment-detail">
                    <span>Deadline Pengumpulan</span>
                    <strong>
                        <i class="bi bi-calendar-event me-1 text-primary"></i>
                        {{ $tugas->deadline
                            ? \Carbon\Carbon::parse($tugas->deadline)->format('d M Y, H:i')
                            : '-' }}
                    </strong>
                </div>

                <div class="assignment-detail">
                    <span>Jumlah Mahasiswa Mengumpulkan</span>
                    <strong>
                        <i class="bi bi-people me-1 text-primary"></i>
                        {{ $totalPengumpulan }} Mahasiswa
                    </strong>
                </div>

            </div>

            <div class="grading-progress">
                <div class="progress-heading">
                    <span>Progres Penilaian</span>
                    <span>{{ $persentasePenilaian }}%</span>
                </div>

                <div class="progress-track">
                    <div class="progress-fill"
                         style="width: {{ $persentasePenilaian }}%">
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- SUBMISSION LIST --}}
    <section class="submission-card">

        <div class="card-heading">
            <div>
                <h5>Daftar Pengumpulan Mahasiswa</h5>
                <p>Periksa jawaban, edit pengumpulan, dan berikan penilaian.</p>
            </div>

            <span class="status success">
                {{ $totalPengumpulan }} Data
            </span>
        </div>

        @if ($pengumpulan->isEmpty())

            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-inbox"></i>
                </div>

                <h6>Belum Ada Pengumpulan</h6>

                <p>
                    Belum ada mahasiswa yang mengumpulkan tugas ini.
                </p>
            </div>

        @else

            <div class="submission-table-wrap">
                <table class="submission-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Mahasiswa</th>
                            <th>File Jawaban</th>
                            <th>Catatan</th>
                            <th>Waktu Pengumpulan</th>
                            <th>Nilai</th>
                            <th>Feedback</th>
                            <th>Penilaian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($pengumpulan as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                {{-- MAHASISWA --}}
                                <td>
                                    <div class="student-profile">

                                        <div class="student-avatar">
                                            {{ substr(
                                                $item->mahasiswa->name
                                                ?? $item->mahasiswa->nama
                                                ?? 'M', 0, 1
                                            ) }}
                                        </div>

                                        <div>
                                            <div class="student-name">
                                                {{ $item->mahasiswa->name
                                                    ?? $item->mahasiswa->nama
                                                    ?? 'Nama tidak ditemukan' }}
                                            </div>

                                            <div class="student-id">
                                                ID: {{ $item->mahasiswa_id }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                {{-- FILE --}}
                                <td>
                                    @if (
                                        $item->file_jawaban &&
                                        \Illuminate\Support\Facades\Storage::disk('public')->exists($item->file_jawaban)
                                    )

                                        <div class="file-buttons">

                                            <a href="{{ asset('storage/' . $item->file_jawaban) }}"
                                               target="_blank"
                                               rel="noopener noreferrer">
                                                <i class="bi bi-eye"></i>
                                                Lihat
                                            </a>

                                            <a href="{{ asset('storage/' . $item->file_jawaban) }}"
                                               download>
                                                <i class="bi bi-download"></i>
                                                Unduh
                                            </a>

                                        </div>

                                        <span class="file-name">
                                            {{ basename($item->file_jawaban) }}
                                        </span>

                                    @else

                                        <span class="status danger">
                                            File tidak ditemukan
                                        </span>

                                    @endif
                                </td>

                                {{-- CATATAN --}}
                                <td>
                                    {{ $item->catatan ?: '-' }}
                                </td>

                                {{-- WAKTU --}}
                                <td>
                                    {{ $item->dikumpulkan_pada
                                        ? \Carbon\Carbon::parse($item->dikumpulkan_pada)->format('d M Y, H:i')
                                        : '-' }}
                                </td>

                                {{-- NILAI --}}
                                <td>
                                    @if ($item->nilai !== null)
                                        <span class="grade-value">
                                            {{ $item->nilai }}
                                        </span>
                                    @else
                                        <span class="status warning">
                                            Belum Dinilai
                                        </span>
                                    @endif
                                </td>

                                {{-- FEEDBACK --}}
                                <td>
                                    <span class="feedback-text">
                                        {{ $item->feedback ?: '-' }}
                                    </span>
                                </td>

                                {{-- FORM PENILAIAN --}}
                                <td>
                                    <form action="{{ route('dosen.tugas.nilai.update', [
                                            'pengumpulanTugas' => $item->id
                                        ]) }}"
                                          method="POST"
                                          class="grading-form">

                                        @csrf
                                        @method('PUT')

                                        <label>Nilai (0–100)</label>

                                        <input type="number"
                                               name="nilai"
                                               class="form-control form-control-sm"
                                               min="0"
                                               max="100"
                                               step="0.01"
                                               value="{{ old('nilai', $item->nilai) }}"
                                               placeholder="Masukkan nilai"
                                               required>

                                        <label>Feedback Dosen</label>

                                        <textarea name="feedback"
                                                  class="form-control form-control-sm"
                                                  rows="2"
                                                  placeholder="Masukkan feedback">{{ old('feedback', $item->feedback) }}</textarea>

                                        <button type="submit">
                                            <i class="bi bi-check2-circle me-1"></i>
                                            Simpan Penilaian
                                        </button>

                                    </form>
                                </td>

                                {{-- AKSI EDIT PENGUMPULAN --}}
                                <td>
                                    <a href="{{ route('dosen.tugas.pengumpulan.edit', [
                                            'pengumpulanTugas' => $item->id
                                        ]) }}"
                                       class="edit-submission-button">

                                        <i class="bi bi-pencil-square"></i>
                                        Edit Pengumpulan
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

        @endif

    </section>

</div>

@endsection
