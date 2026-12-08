```blade
@extends('layouts.app')

@section('title', 'Edit Tugas')
@section('heading', 'Edit Tugas')

@section('content')

<style>
    .edit-task {
        --primary: #3157d5;
        --primary-dark: #244481;
        --dark: #17233d;
        --muted: #78849a;
        --border: #e8edf5;

        display: flex;
        flex-direction: column;
        gap: 23px;
        color: var(--dark);
    }

    /* Header */
    .edit-task-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 165px;
        padding: 30px 35px;
        overflow: hidden;
        border-radius: 17px;
        background: linear-gradient(115deg, #1e3a8a, #3157d5 65%, #5576e8);
        color: #fff;
    }

    .edit-task-hero-content {
        position: relative;
        z-index: 2;
        max-width: 600px;
    }

    .edit-task-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        color: #dce6ff;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .edit-task-eyebrow span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #7ee7b4;
    }

    .edit-task-hero h2 {
        margin: 0 0 9px;
        color: #fff;
        font-size: clamp(23px, 3vw, 29px);
        font-weight: 750;
        letter-spacing: -.5px;
    }

    .edit-task-hero p {
        margin: 0;
        max-width: 500px;
        color: #dce6ff;
        font-size: 13px;
        line-height: 1.8;
    }

    .edit-task-hero-icon {
        position: absolute;
        right: 65px;
        top: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 105px;
        height: 105px;
        transform: translateY(-50%);
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 25px;
        background: rgba(255,255,255,.09);
        color: rgba(255,255,255,.85);
        font-size: 48px;
        transform-origin: center;
    }

    /* Alert */
    .edit-task .alert {
        border-radius: 10px;
        font-size: 13px;
    }

    /* Main card */
    .edit-task-card {
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 5px 20px rgba(20, 40, 80, .04);
    }

    .edit-task-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 21px 25px;
        border-bottom: 1px solid #edf0f5;
    }

    .edit-task-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #edf2ff;
        color: var(--primary);
        font-size: 19px;
    }

    .edit-task-card-header h5 {
        margin: 0 0 4px;
        color: #25324a;
        font-size: 15px;
        font-weight: 750;
    }

    .edit-task-card-header p {
        margin: 0;
        color: #98a1b1;
        font-size: 11px;
    }

    .edit-task-card-body {
        padding: 26px;
    }

    /* Section form */
    .edit-task-section {
        margin-bottom: 26px;
    }

    .edit-task-section:last-child {
        margin-bottom: 0;
    }

    .edit-task-section-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-bottom: 12px;
        margin-bottom: 19px;
        border-bottom: 1px solid #edf0f5;
        color: #25324a;
        font-size: 13px;
        font-weight: 750;
    }

    .edit-task-section-heading i {
        color: var(--primary);
        font-size: 16px;
    }

    .edit-task .form-label {
        display: block;
        margin-bottom: 7px;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .edit-task .required {
        color: #dc3545;
    }

    .edit-task .form-control,
    .edit-task .form-select {
        min-height: 43px;
        padding: 10px 13px;
        border: 1px solid #dce2ec;
        border-radius: 8px;
        background-color: #fff;
        color: #334155;
        font-size: 12px;
        transition: border-color .2s, box-shadow .2s;
    }

    .edit-task textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .edit-task .form-control:focus,
    .edit-task .form-select:focus {
        border-color: #718ce8;
        box-shadow: 0 0 0 3px rgba(49, 87, 213, .10);
    }

    .edit-task .form-control::placeholder {
        color: #a5adbb;
    }

    .edit-task-help {
        display: block;
        margin-top: 6px;
        color: #98a1b1;
        font-size: 10px;
        line-height: 1.6;
    }

    /* File attachment */
    .edit-task-file-current {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 15px;
        margin-bottom: 13px;
        border: 1px solid #dce6ff;
        border-radius: 9px;
        background: #f7f9ff;
    }

    .edit-task-file-info {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .edit-task-file-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border-radius: 9px;
        background: #e7edff;
        color: var(--primary);
        font-size: 18px;
    }

    .edit-task-file-name {
        overflow: hidden;
        color: #34415a;
        font-size: 11px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .edit-task-file-caption {
        margin-top: 3px;
        color: #98a1b1;
        font-size: 10px;
    }

    .edit-task-file-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-shrink: 0;
        padding: 7px 10px;
        border: 1px solid #dce6ff;
        border-radius: 7px;
        background: #fff;
        color: var(--primary);
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
    }

    .edit-task-file-link:hover {
        background: #edf2ff;
        color: var(--primary-dark);
    }

    .edit-task-upload-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 11px 13px;
        margin-top: 9px;
        border-radius: 8px;
        background: #f8faff;
        color: #78849a;
        font-size: 10px;
        line-height: 1.7;
    }

    .edit-task-upload-note i {
        color: var(--primary);
        font-size: 14px;
    }

    /* Actions */
    .edit-task-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 21px;
        margin-top: 24px;
        border-top: 1px solid #edf0f5;
    }

    .edit-task-actions-left,
    .edit-task-actions-right {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .edit-task-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 16px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s;
    }

    .edit-task-btn-primary {
        border: 1px solid var(--primary);
        background: var(--primary);
        color: #fff;
    }

    .edit-task-btn-primary:hover {
        border-color: var(--primary-dark);
        background: var(--primary-dark);
        color: #fff;
    }

    .edit-task-btn-secondary {
        border: 1px solid #dce2ec;
        background: #fff;
        color: #64748b;
    }

    .edit-task-btn-secondary:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: #334155;
    }

    .edit-task-footer {
        color: #98a1b1;
        font-size: 10px;
        text-align: center;
    }

    /* Responsive */
    @media (max-width: 700px) {
        .edit-task {
            gap: 17px;
        }

        .edit-task-hero {
            min-height: 155px;
            padding: 23px 20px;
        }

        .edit-task-hero-icon {
            right: -25px;
            width: 100px;
            height: 100px;
            opacity: .35;
        }

        .edit-task-hero-content {
            max-width: 85%;
        }

        .edit-task-card-header {
            padding: 17px;
        }

        .edit-task-card-body {
            padding: 18px;
        }

        .edit-task-actions {
            align-items: stretch;
            flex-direction: column-reverse;
        }

        .edit-task-actions-left,
        .edit-task-actions-right {
            width: 100%;
        }

        .edit-task-actions .edit-task-btn {
            flex: 1;
        }

        .edit-task-file-current {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="edit-task">

    {{-- Header --}}
    <section class="edit-task-hero">
        <div class="edit-task-hero-content">
            <div class="edit-task-eyebrow">
                <span></span>
                EDULEARN LECTURER PORTAL
            </div>

            <h2>Edit Tugas Perkuliahan</h2>

            <p>
                Perbarui informasi tugas, instruksi, batas pengumpulan,
                serta lampiran agar mahasiswa mendapatkan informasi
                perkuliahan yang benar.
            </p>
        </div>

        <div class="edit-task-hero-icon">
            <i class="bi bi-pencil-square"></i>
        </div>
    </section>

    {{-- Notifikasi validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                <div>
                    <strong>Perubahan belum dapat disimpan.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Form edit --}}
    <section class="edit-task-card">

        <div class="edit-task-card-header">
            <div class="edit-task-card-icon">
                <i class="bi bi-journal-text"></i>
            </div>

            <div>
                <h5>Informasi Tugas</h5>
                <p>Lengkapi dan periksa kembali informasi sebelum menyimpan.</p>
            </div>
        </div>

        <div class="edit-task-card-body">

            <form action="{{ route('dosen.tugas.update', $tugas->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Informasi mata kuliah --}}
                <div class="edit-task-section">

                    <div class="edit-task-section-heading">
                        <i class="bi bi-book"></i>
                        Informasi Mata Kuliah
                    </div>

                    <div class="mb-3">
                        <label for="mata_kuliah_id" class="form-label">
                            Mata Kuliah <span class="required">*</span>
                        </label>

                        <select name="mata_kuliah_id"
                                id="mata_kuliah_id"
                                class="form-select @error('mata_kuliah_id') is-invalid @enderror"
                                required>

                            <option value="">Pilih Mata Kuliah</option>

                            @foreach ($mataKuliahs as $mataKuliah)
                                <option value="{{ $mataKuliah->id }}"
                                    {{ old('mata_kuliah_id', $tugas->mata_kuliah_id) == $mataKuliah->id ? 'selected' : '' }}>
                                    {{ $mataKuliah->nama_mk }}
                                </option>
                            @endforeach

                        </select>

                        @error('mata_kuliah_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Detail tugas --}}
                <div class="edit-task-section">

                    <div class="edit-task-section-heading">
                        <i class="bi bi-card-text"></i>
                        Detail Tugas
                    </div>

                    <div class="mb-3">
                        <label for="judul" class="form-label">
                            Judul Tugas <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="judul"
                               id="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $tugas->judul) }}"
                               placeholder="Masukkan judul tugas"
                               maxlength="255"
                               required>

                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            Deskripsi dan Instruksi Tugas
                        </label>

                        <textarea name="deskripsi"
                                  id="deskripsi"
                                  rows="5"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Jelaskan instruksi, ketentuan, dan hal-hal yang harus dikerjakan mahasiswa...">{{ old('deskripsi', $tugas->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="edit-task-help">
                            Tuliskan instruksi dengan jelas agar mahasiswa memahami tugas yang diberikan.
                        </small>
                    </div>

                </div>

                {{-- Deadline --}}
                <div class="edit-task-section">

                    <div class="edit-task-section-heading">
                        <i class="bi bi-calendar-event"></i>
                        Jadwal Pengumpulan
                    </div>

                    <div class="mb-3">
                        <label for="deadline" class="form-label">
                            Batas Pengumpulan <span class="required">*</span>
                        </label>

                        <input type="datetime-local"
                               name="deadline"
                               id="deadline"
                               class="form-control @error('deadline') is-invalid @enderror"
                               value="{{ old('deadline', $tugas->deadline ? \Carbon\Carbon::parse($tugas->deadline)->format('Y-m-d\TH:i') : '') }}"
                               required>

                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="edit-task-help">
                            Tentukan tanggal dan jam terakhir mahasiswa dapat mengumpulkan tugas.
                        </small>
                    </div>

                </div>

                {{-- Lampiran --}}
                <div class="edit-task-section">

                    <div class="edit-task-section-heading">
                        <i class="bi bi-paperclip"></i>
                        Lampiran Tugas
                    </div>

                    @if ($tugas->file_tugas)
                        <div class="edit-task-file-current">

                            <div class="edit-task-file-info">
                                <div class="edit-task-file-icon">
                                    <i class="bi bi-file-earmark-check"></i>
                                </div>

                                <div style="min-width: 0;">
                                    <div class="edit-task-file-name">
                                        {{ basename($tugas->file_tugas) }}
                                    </div>
                                    <div class="edit-task-file-caption">
                                        File tugas yang saat ini tersimpan
                                    </div>
                                </div>
                            </div>

                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($tugas->file_tugas) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="edit-task-file-link">
                                <i class="bi bi-eye"></i>
                                Lihat File
                            </a>

                        </div>
                    @else
                        <div class="alert alert-light border mb-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Belum ada file tugas yang dilampirkan.
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="file_tugas" class="form-label">
                            {{ $tugas->file_tugas ? 'Ganti File Tugas' : 'Unggah File Tugas' }}
                        </label>

                        <input type="file"
                               name="file_tugas"
                               id="file_tugas"
                               class="form-control @error('file_tugas') is-invalid @enderror"
                               accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.zip,.rar">

                        @error('file_tugas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="edit-task-upload-note">
                            <i class="bi bi-info-circle"></i>
                            <span>
                                Kosongkan jika tidak ingin mengganti file yang sudah ada.
                                Format yang didukung: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, ZIP, dan RAR.
                                Ukuran maksimal mengikuti validasi pada controller.
                            </span>
                        </div>
                    </div>

                </div>

                {{-- Tombol --}}
                <div class="edit-task-actions">

                    <div class="edit-task-actions-left">
                        <a href="{{ route('dosen.tugas.index') }}"
                           class="edit-task-btn edit-task-btn-secondary">
                            <i class="bi bi-arrow-left"></i>
                            Kembali
                        </a>
                    </div>

                    <div class="edit-task-actions-right">
                        <button type="submit" class="edit-task-btn edit-task-btn-primary">
                            <i class="bi bi-check2-circle"></i>
                            Simpan Perubahan
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </section>

    <div class="edit-task-footer">
        EduLearn · Learning Management System
    </div>

</div>

@endsection
```