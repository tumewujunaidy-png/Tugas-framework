
@extends('layouts.app')

@section('title', 'Tambah Materi Perkuliahan')
@section('heading', 'Tambah Materi Perkuliahan')

@section('menu')
    <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
    <a href="{{ route('dosen.materi.index') }}" class="active">
        📚 Materi Perkuliahan
    </a>
@endsection

@section('content')
<div class="container">
    <div class="form-card">
        <h2>Form Tambah Materi</h2>
        <p>Lengkapi informasi materi perkuliahan berikut.</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dosen.materi.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="mata_kuliah_id">Mata Kuliah</label>
                <select name="mata_kuliah_id" id="mata_kuliah_id" required>
                    <option value="">-- Pilih Mata Kuliah --</option>

                    @foreach ($mataKuliahs as $mataKuliah)
                        <option value="{{ $mataKuliah->id }}"
                            {{ old('mata_kuliah_id') == $mataKuliah->id ? 'selected' : '' }}>
                            {{ $mataKuliah->kode_mk }} -
                            {{ $mataKuliah->nama_mk }}
                        </option>
                    @endforeach
                </select>

                @if ($mataKuliahs->isEmpty())
                    <small>Belum ada mata kuliah yang ditugaskan kepada Anda.</small>
                @endif
            </div>

            <div class="form-group">
                <label for="judul">Judul Materi</label>
                <input type="text"
                       name="judul"
                       id="judul"
                       value="{{ old('judul') }}"
                       placeholder="Masukkan judul materi"
                       required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Materi</label>
                <textarea name="deskripsi"
                          id="deskripsi"
                          rows="4"
                          placeholder="Masukkan deskripsi materi">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label for="file_materi">File Materi</label>
                <input type="file"
                       name="file_materi"
                       id="file_materi"
                       accept=".pdf,.doc,.docx,.ppt,.pptx"
                       required>
                <small>Format: PDF, DOC, DOCX, PPT, PPTX. Maksimal 10 MB.</small>
            </div>

            <div class="form-actions">
                <a href="{{ route('dosen.materi.index') }}" class="btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Materi
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .container {
        padding: 25px;
    }

    .form-card {
        max-width: 750px;
        margin: 0 auto;
        padding: 25px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.08);
    }

    .form-card h2 {
        margin-bottom: 8px;
    }

    .form-card p {
        color: #666;
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 11px;
        border: 1px solid #ccc;
        border-radius: 7px;
        font-size: 14px;
    }

    .form-group small {
        display: block;
        margin-top: 6px;
        color: #777;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-primary,
    .btn-secondary {
        padding: 11px 18px;
        border: none;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #333;
    }

    .alert-danger {
        padding: 12px;
        margin-bottom: 20px;
        color: #991b1b;
        background: #fee2e2;
        border-radius: 7px;
    }
</style>
@endsection
