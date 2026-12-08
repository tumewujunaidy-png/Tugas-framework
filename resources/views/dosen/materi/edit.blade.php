
@extends('layouts.app')

@section('title', 'Edit Materi')
@section('heading', 'Edit Materi Perkuliahan')

@section('content')

<div class="container">

    <div style="background:white; padding:25px; border-radius:10px;
                box-shadow:0 2px 8px rgba(0,0,0,0.08);">

        <h2 style="margin-bottom:10px;">Edit Materi Perkuliahan</h2>
        <p style="color:#64748b; margin-bottom:25px;">
            Perbarui informasi materi perkuliahan di bawah ini.
        </p>

        @if($errors->any())
            <div style="background:#fee2e2; color:#991b1b;
                        padding:12px; border-radius:6px; margin-bottom:20px;">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dosen.materi.update', $materi->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div style="margin-bottom:18px;">
                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    Mata Kuliah
                </label>

                <select name="mata_kuliah_id"
                        required
                        style="width:100%; padding:11px; border:1px solid #d1d5db;
                               border-radius:6px;">

                    <option value="">-- Pilih Mata Kuliah --</option>

                    @foreach($mataKuliahs as $mk)
                        <option value="{{ $mk->id }}"
                            {{ old('mata_kuliah_id', $materi->mata_kuliah_id) == $mk->id ? 'selected' : '' }}>
                            {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    Judul Materi
                </label>

                <input type="text"
                       name="judul"
                       value="{{ old('judul', $materi->judul) }}"
                       required
                       maxlength="255"
                       placeholder="Masukkan judul materi"
                       style="width:100%; padding:11px; border:1px solid #d1d5db;
                              border-radius:6px;">
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    Deskripsi Materi
                </label>

                <textarea name="deskripsi"
                          rows="5"
                          placeholder="Masukkan deskripsi materi"
                          style="width:100%; padding:11px; border:1px solid #d1d5db;
                                 border-radius:6px;">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    File Materi Saat Ini
                </label>

                @if($materi->file_materi)
                    <p style="margin-bottom:10px;">
                        <a href="{{ asset('storage/'.$materi->file_materi) }}"
                           target="_blank"
                           style="color:#2563eb;">
                            Lihat File Materi Saat Ini
                        </a>
                    </p>
                @else
                    <p>Belum ada file materi.</p>
                @endif

                <label style="display:block; margin-bottom:8px; font-weight:600;">
                    Ganti File Materi (Opsional)
                </label>

                <input type="file"
                       name="file_materi"
                       accept=".pdf,.doc,.docx,.ppt,.pptx"
                       style="width:100%; padding:10px; border:1px solid #d1d5db;
                              border-radius:6px;">

                <small style="color:#64748b;">
                    Format: PDF, DOC, DOCX, PPT, PPTX. Maksimal 10 MB.
                    Kosongkan jika tidak ingin mengganti file.
                </small>
            </div>

            <div style="display:flex; gap:10px; margin-top:25px;">

                <button type="submit"
                        style="background:#2563eb; color:white; padding:11px 20px;
                               border:none; border-radius:6px; cursor:pointer;">
                    Simpan Perubahan
                </button>

                <a href="{{ route('dosen.materi.index') }}"
                   style="background:#e5e7eb; color:#374151; padding:11px 20px;
                          border-radius:6px; text-decoration:none;">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
