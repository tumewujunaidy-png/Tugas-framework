```blade
@extends('layouts.app')

@section('title', 'Edit Pengumpulan Tugas')
@section('heading', 'Edit Pengumpulan Tugas')

@section('content')

<style>
    .edit-page {
        --primary: #3157d5;
        --primary-dark: #2446b8;
        --navy: #172554;
        --text: #243247;
        --muted: #8491a5;
        --border: #e8edf4;
        --surface: #ffffff;
        color: var(--text);
        padding-bottom: 30px;
    }

    .edit-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .edit-page .breadcrumb-text {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 8px;
    }

    .edit-page .breadcrumb-text span {
        color: var(--primary);
        font-weight: 600;
    }

    .edit-page .page-title {
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -.6px;
        color: var(--navy);
        margin: 0 0 7px;
    }

    .edit-page .page-description {
        font-size: 13px;
        color: #7b8799;
        margin: 0;
    }

    .edit-page .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: white;
        color: #526078;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .edit-page .back-button:hover {
        background: #f5f7fc;
        color: var(--primary);
        border-color: #cbd7fa;
    }

    .edit-page .main-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: 0 5px 22px rgba(30, 50, 90, .045);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .edit-page .card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 20px 24px;
        border-bottom: 1px solid #edf0f5;
    }

    .edit-page .heading-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #edf2ff;
        color: var(--primary);
        font-size: 19px;
        flex-shrink: 0;
    }

    .edit-page .heading-icon.green {
        background: #eaf8f1;
        color: #159461;
    }

    .edit-page .heading-icon.orange {
        background: #fff5e8;
        color: #d97706;
    }

    .edit-page .card-heading h5 {
        color: var(--navy);
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .edit-page .card-heading p {
        color: var(--muted);
        font-size: 12px;
        margin: 0;
    }

    .edit-page .card-content {
        padding: 24px;
    }

    .edit-page .form-label {
        display: block;
        color: #43516a;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .edit-page .form-control {
        border: 1px solid #dfe5ee;
        border-radius: 9px;
        padding: 11px 13px;
        font-size: 13px;
        color: #334155;
        background-color: #fff;
        transition: .2s;
    }

    .edit-page .form-control:focus {
        border-color: #819af0;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .09);
    }

    .edit-page .form-control[readonly] {
        background: #f7f9fc;
        color: #64748b;
        border-color: #e8edf4;
    }

    .edit-page textarea.form-control {
        resize: vertical;
        min-height: 105px;
    }

    .edit-page .field-hint {
        display: block;
        font-size: 11px;
        color: #98a2b3;
        margin-top: 7px;
        line-height: 1.6;
    }

    .edit-page .file-panel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px;
        background: #f8faff;
        border: 1px solid #e4eafb;
        border-radius: 11px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .edit-page .file-details {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .edit-page .file-icon {
        width: 42px;
        height: 42px;
        background: #e8efff;
        color: var(--primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .edit-page .file-details strong {
        font-size: 12px;
        color: #34415a;
        display: block;
        margin-bottom: 4px;
    }

    .edit-page .file-details small {
        color: #94a0b2;
        font-size: 11px;
    }

    .edit-page .file-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #d5dfff;
        background: white;
        color: var(--primary);
        text-decoration: none;
        font-size: 12px;
        font-weight: 650;
    }

    .edit-page .file-link:hover {
        background: #edf2ff;
    }

    .edit-page .empty-file {
        padding: 13px 15px;
        background: #fafbfc;
        border: 1px dashed #dce3ed;
        border-radius: 9px;
        color: #8491a5;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .edit-page .grade-info {
        display: flex;
        gap: 11px;
        padding: 13px 15px;
        background: #f1f5ff;
        border: 1px solid #e0e8ff;
        color: #405caa;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 22px;
    }

    .edit-page .grade-info i {
        font-size: 17px;
        flex-shrink: 0;
    }

    .edit-page .score-input {
        max-width: 260px;
    }

    .edit-page .input-group-text {
        background: #f7f9fc;
        color: #718096;
        border-color: #dfe5ee;
        border-radius: 0 9px 9px 0;
        font-size: 12px;
    }

    .edit-page .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-top: 1px solid #edf0f5;
        padding: 20px 24px;
        background: #fcfdff;
        flex-wrap: wrap;
    }

    .edit-page .footer-note {
        font-size: 11px;
        color: #9aa5b5;
    }

    .edit-page .action-buttons {
        display: flex;
        gap: 10px;
    }

    .edit-page .btn-cancel,
    .edit-page .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .edit-page .btn-cancel {
        background: white;
        border: 1px solid #dfe5ee;
        color: #64748b;
    }

    .edit-page .btn-cancel:hover {
        background: #f4f6fa;
        color: #334155;
    }

    .edit-page .btn-submit {
        background: var(--primary);
        border: 1px solid var(--primary);
        color: white;
        cursor: pointer;
    }

    .edit-page .btn-submit:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        box-shadow: 0 4px 12px rgba(49, 87, 213, .2);
    }

    .edit-page .alert {
        border-radius: 10px;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .edit-page .page-title {
            font-size: 21px;
        }

        .edit-page .card-content {
            padding: 18px;
        }

        .edit-page .card-heading {
            padding: 17px 18px;
        }

        .edit-page .form-footer {
            padding: 17px 18px;
        }

        .edit-page .footer-note {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .edit-page .action-buttons {
            width: 100%;
            flex-direction: column-reverse;
        }

        .edit-page .action-buttons a,
        .edit-page .action-buttons button {
            width: 100%;
        }

        .edit-page .back-button {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container-fluid edit-page py-3">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div>
            <div class="breadcrumb-text">
                Dashboard <i class="bi bi-chevron-right mx-1"></i>
                Tugas <i class="bi bi-chevron-right mx-1"></i>
                <span>Edit Pengumpulan</span>
            </div>

            <h3 class="page-title">Edit Pengumpulan Tugas</h3>

            <p class="page-description">
                Kelola dokumen jawaban dan lakukan penyesuaian penilaian mahasiswa.
            </p>
        </div>

        <a href="{{ route('dosen.tugas.pengumpulan', $tugas->id) }}"
           class="back-button">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Daftar Pengumpulan
        </a>
    </div>

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-exclamation-circle-fill"></i>
                <strong>Data belum dapat disimpan</strong>
            </div>

            <ul class="mb-0 ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('dosen.tugas.pengumpulan.update', $pengumpulanTugas->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        {{-- INFORMASI MAHASISWA --}}
        <div class="main-card">
            <div class="card-heading">
                <div class="heading-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div>
                    <h5>Informasi Pengumpulan</h5>
                    <p>Identitas mahasiswa dan tugas yang dikumpulkan</p>
                </div>
            </div>

            <div class="card-content">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input
                            type="text"
                            class="form-control"
                            value="{{ $pengumpulanTugas->mahasiswa->name ?? 'Mahasiswa' }}"
                            readonly
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Judul Tugas</label>
                        <input
                            type="text"
                            class="form-control"
                            value="{{ $tugas->judul }}"
                            readonly
                        >
                    </div>
                </div>
            </div>
        </div>

        {{-- DOKUMEN DAN CATATAN --}}
        <div class="main-card">
            <div class="card-heading">
                <div class="heading-icon green">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                </div>
                <div>
                    <h5>Dokumen Jawaban</h5>
                    <p>Perbarui file dan catatan pengumpulan mahasiswa</p>
                </div>
            </div>

            <div class="card-content">

                <div class="mb-4">
                    <label class="form-label">File Jawaban Saat Ini</label>

                    @if ($pengumpulanTugas->file_jawaban)
                        <div class="file-panel">
                            <div class="file-details">
                                <div class="file-icon">
                                    <i class="bi bi-file-earmark-check"></i>
                                </div>

                                <div>
                                    <strong>Dokumen jawaban tersedia</strong>
                                    <small>File tersimpan pada sistem pengumpulan tugas</small>
                                </div>
                            </div>

                            <a
                                href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pengumpulanTugas->file_jawaban) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="file-link"
                            >
                                <i class="bi bi-eye"></i>
                                Lihat Dokumen
                            </a>
                        </div>
                    @else
                        <div class="empty-file">
                            <i class="bi bi-info-circle me-1"></i>
                            Mahasiswa belum mengunggah file jawaban.
                        </div>
                    @endif
                </div>

                <div class="mb-4">
                    <label class="form-label">Ganti File Jawaban</label>

                    <input
                        type="file"
                        name="file_jawaban"
                        class="form-control @error('file_jawaban') is-invalid @enderror"
                        accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar,.jpg,.jpeg,.png"
                    >

                    @error('file_jawaban')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="field-hint">
                        Kosongkan apabila tidak ingin mengganti dokumen.
                        Maksimal 10 MB. Format PDF, DOC, DOCX, PPT, PPTX,
                        XLS, XLSX, ZIP, RAR, JPG, dan PNG.
                    </small>
                </div>

                <div>
                    <label class="form-label">Catatan Mahasiswa</label>

                    <textarea
                        name="catatan"
                        class="form-control @error('catatan') is-invalid @enderror"
                        rows="4"
                        placeholder="Catatan atau keterangan yang disampaikan mahasiswa..."
                    >{{ old('catatan', $pengumpulanTugas->catatan) }}</textarea>

                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- PENILAIAN DOSEN --}}
        <div class="main-card">
            <div class="card-heading">
                <div class="heading-icon orange">
                    <i class="bi bi-clipboard2-check"></i>
                </div>
                <div>
                    <h5>Penilaian dan Feedback</h5>
                    <p>Berikan hasil evaluasi terhadap pekerjaan mahasiswa</p>
                </div>
            </div>

            <div class="card-content">

                <div class="grade-info">
                    <i class="bi bi-info-circle-fill"></i>
                    <div>
                        <strong>Informasi penilaian</strong><br>
                        Nilai menggunakan rentang 0–100. Feedback dapat berisi
                        evaluasi, koreksi, dan saran perbaikan untuk mahasiswa.
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label">Nilai Mahasiswa</label>

                        <div class="input-group score-input">
                            <input
                                type="number"
                                name="nilai"
                                class="form-control @error('nilai') is-invalid @enderror"
                                min="0"
                                max="100"
                                step="0.01"
                                value="{{ old('nilai', $pengumpulanTugas->nilai) }}"
                                placeholder="Masukkan nilai"
                            >
                            <span class="input-group-text">/ 100</span>
                        </div>

                        @error('nilai')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                        <small class="field-hint">
                            Contoh: 85 atau 92.50
                        </small>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Feedback Dosen</label>

                        <textarea
                            name="feedback"
                            class="form-control @error('feedback') is-invalid @enderror"
                            rows="4"
                            placeholder="Tuliskan komentar, evaluasi, atau saran untuk mahasiswa..."
                        >{{ old('feedback', $pengumpulanTugas->feedback) }}</textarea>

                        @error('feedback')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>

            {{-- FOOTER ACTION --}}
            <div class="form-footer">
                <div class="footer-note">
                    <i class="bi bi-shield-check me-1"></i>
                    Pastikan data sudah benar sebelum menyimpan perubahan.
                </div>

                <div class="action-buttons">
                    <a
                        href="{{ route('dosen.tugas.pengumpulan', $tugas->id) }}"
                        class="btn-cancel"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check2-circle"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>

    </form>

</div>

@endsection
```