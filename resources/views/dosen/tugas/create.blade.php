
@extends('layouts.app')

@section('content')

<style>
    .create-task-page {
        max-width: 1050px;
        margin: 0 auto;
        padding: 24px 12px 40px;
    }

    .task-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 25px;
    }

    .task-heading h3 {
        color: #172b4d;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 7px;
        letter-spacing: -0.5px;
    }

    .task-heading p {
        color: #718096;
        font-size: 14px;
        margin: 0;
    }

    .heading-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #eaf1ff;
        color: #3563c9;
        font-size: 23px;
        flex-shrink: 0;
    }

    .task-form-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(25, 42, 70, 0.045);
        overflow: hidden;
    }

    .form-card-header {
        padding: 22px 27px;
        border-bottom: 1px solid #edf0f5;
        background: #fff;
    }

    .form-card-header h5 {
        color: #24344d;
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .form-card-header p {
        color: #8994a5;
        font-size: 13px;
        margin: 0;
    }

    .form-card-body {
        padding: 28px;
    }

    .form-section-title {
        color: #34445c;
        font-size: 14px;
        font-weight: 750;
        margin-bottom: 19px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f5;
    }

    .form-label {
        display: block;
        color: #46556c;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 8px;
    }

    .required-mark {
        color: #dc5555;
    }

    .form-control,
    .form-select {
        min-height: 45px;
        border: 1px solid #dfe5ed;
        border-radius: 9px;
        color: #34445c;
        font-size: 13px;
        padding: 10px 13px;
        box-shadow: none !important;
        transition: border-color .2s, box-shadow .2s;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #7197e9;
        box-shadow: 0 0 0 3px rgba(53, 99, 201, .09) !important;
    }

    .form-control::placeholder {
        color: #a7b0bd;
    }

    .field-help {
        display: block;
        color: #929dad;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .file-upload-box {
        border: 1px dashed #b9c8df;
        background: #f8faff;
        border-radius: 11px;
        padding: 17px;
    }

    .file-upload-box .form-control {
        background: #fff;
    }

    .file-upload-info {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #718096;
        font-size: 12px;
        margin-top: 11px;
    }

    .file-upload-info i {
        color: #4975c8;
        font-size: 17px;
    }

    .deadline-box {
        position: relative;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 23px;
        margin-top: 12px;
        border-top: 1px solid #edf0f5;
    }

    .btn-task {
        min-height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 19px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: all .2s ease;
    }

    .btn-save-task {
        background: #315fc2;
        color: #fff;
        border: 1px solid #315fc2;
    }

    .btn-save-task:hover {
        background: #244fa9;
        border-color: #244fa9;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-back-task {
        background: #fff;
        color: #64748b;
        border: 1px solid #dfe5ed;
    }

    .btn-back-task:hover {
        background: #f5f7fa;
        color: #34445c;
    }

    .alert-validation {
        border: 1px solid #f2caca;
        background: #fff6f6;
        color: #a83e3e;
        border-radius: 10px;
        padding: 15px 18px;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .alert-validation ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    @media (max-width: 768px) {
        .create-task-page {
            padding: 15px 8px 30px;
        }

        .task-heading h3 {
            font-size: 21px;
        }

        .form-card-header,
        .form-card-body {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-task {
            width: 100%;
        }
    }
</style>

<div class="create-task-page">

    {{-- Header --}}
    <div class="task-heading">
        <div>
            <h3>Tambah Tugas Perkuliahan</h3>
            <p>Buat dan publikasikan tugas baru untuk mahasiswa.</p>
        </div>

        <div class="heading-icon">
            <i class="bi bi-journal-plus"></i>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="task-form-card">

        <div class="form-card-header">
            <h5>Informasi Tugas</h5>
            <p>Lengkapi informasi tugas pada formulir berikut.</p>
        </div>

        <div class="form-card-body">

            {{-- Validasi --}}
            @if ($errors->any())
                <div class="alert-validation">
                    <strong>
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Terdapat kesalahan pada pengisian formulir.
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('dosen.tugas.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                {{-- Informasi Dasar --}}
                <div class="form-section-title">
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi Dasar
                </div>

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label">
                            Mata Kuliah <span class="required-mark">*</span>
                        </label>

                        <select name="mata_kuliah_id"
                                class="form-select @error('mata_kuliah_id') is-invalid @enderror"
                                required>

                            <option value="">-- Pilih Mata Kuliah --</option>

                            @foreach ($mataKuliahs as $mk)
                                <option value="{{ $mk->id }}"
                                    {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                                    {{ $mk->nama_mk }}
                                </option>
                            @endforeach

                        </select>

                        @error('mata_kuliah_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="field-help">
                            Pilih mata kuliah yang akan diberikan tugas.
                        </small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">
                            Judul Tugas <span class="required-mark">*</span>
                        </label>

                        <input type="text"
                               name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul') }}"
                               placeholder="Contoh: Tugas Praktikum Pertemuan 5"
                               maxlength="255"
                               required>

                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi Tugas</label>

                        <textarea name="deskripsi"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="5"
                                  placeholder="Tuliskan instruksi, ketentuan, dan penjelasan tugas...">{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="field-help">
                            Jelaskan instruksi pengerjaan agar mudah dipahami mahasiswa.
                        </small>
                    </div>

                </div>

                {{-- Lampiran --}}
                <div class="form-section-title mt-4">
                    <i class="bi bi-paperclip me-2"></i>
                    Lampiran Tugas
                </div>

                <div class="file-upload-box">
                    <label class="form-label">
                        Upload Dokumen Tugas
                    </label>

                    <input type="file"
                           name="file_tugas"
                           class="form-control @error('file_tugas') is-invalid @enderror"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.zip">

                    @error('file_tugas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="file-upload-info">
                        <i class="bi bi-file-earmark-check"></i>
                        <span>Format PDF, DOC, DOCX, PPT, PPTX, atau ZIP. Maksimal 10 MB.</span>
                    </div>
                </div>

                {{-- Deadline --}}
                <div class="form-section-title mt-4">
                    <i class="bi bi-calendar-event me-2"></i>
                    Jadwal Pengumpulan
                </div>

                <div class="row g-3">
                    <div class="col-md-7 col-lg-6">
                        <label class="form-label">
                            Deadline Pengumpulan <span class="required-mark">*</span>
                        </label>

                        <div class="deadline-box">
                            <input type="datetime-local"
                                   name="deadline"
                                   class="form-control @error('deadline') is-invalid @enderror"
                                   value="{{ old('deadline') }}"
                                   required>
                        </div>

                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="field-help">
                            Tentukan tanggal dan waktu terakhir mahasiswa mengumpulkan tugas.
                        </small>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="form-actions">

                    <a href="{{ route('dosen.tugas.index') }}"
                       class="btn-task btn-back-task">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit"
                            class="btn-task btn-save-task">
                        <i class="bi bi-save"></i>
                        Simpan Tugas
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>

@endsection
