
@extends('layouts.app')

@section('title', 'Tambah Pendaftaran')
@section('heading', 'Tambah Pendaftaran Mata Kuliah')

@section('content')

<div style="max-width:750px; background:white; padding:25px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">

    <h2 style="margin-bottom:8px; color:#1e293b;">
        Form Pendaftaran Mahasiswa
    </h2>

    <p style="color:#64748b; margin-bottom:25px;">
        Silakan pilih mahasiswa dan mata kuliah yang akan didaftarkan.
    </p>

    {{-- Notifikasi Pendaftaran Ganda atau Gagal --}}
    @if(session('error'))
        <div style="background:#fee2e2; color:#991b1b; padding:14px; margin-bottom:20px; border-radius:6px; border-left:4px solid #dc2626;">
            <strong>⚠ Pendaftaran Gagal!</strong>
            <p style="margin-top:5px;">
                {{ session('error') }}
            </p>
        </div>
    @endif

    {{-- Notifikasi Berhasil --}}
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:14px; margin-bottom:20px; border-radius:6px; border-left:4px solid #16a34a;">
            <strong>✓ Berhasil!</strong>
            <p style="margin-top:5px;">
                {{ session('success') }}
            </p>
        </div>
    @endif

    {{-- Notifikasi Validasi --}}
    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:14px; margin-bottom:20px; border-radius:6px;">
            <strong>Periksa kembali data pendaftaran:</strong>

            <ul style="padding-left:20px; margin-top:8px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Pendaftaran --}}
    <form action="{{ route('admin.pendaftaran-mata-kuliah.store') }}"
          method="POST">

        @csrf

        {{-- Pilihan Mahasiswa --}}
        <div style="margin-bottom:22px;">

            <label for="mahasiswa_id"
                   style="display:block; margin-bottom:8px; font-weight:bold; color:#334155;">
                Pilih Mahasiswa
            </label>

            <select name="mahasiswa_id"
                    id="mahasiswa_id"
                    required
                    style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:6px; background:white;">

                <option value="">-- Pilih Mahasiswa --</option>

                @foreach($mahasiswas as $mahasiswa)
                    <option value="{{ $mahasiswa->id }}"
                        {{ old('mahasiswa_id') == $mahasiswa->id ? 'selected' : '' }}>

                        {{ $mahasiswa->name }}
                        (ID: {{ $mahasiswa->id }})

                    </option>
                @endforeach

            </select>

            @error('mahasiswa_id')
                <small style="color:#dc2626;">{{ $message }}</small>
            @enderror

        </div>

        {{-- Pilihan Mata Kuliah --}}
        <div style="margin-bottom:25px;">

            <label for="mata_kuliah_id"
                   style="display:block; margin-bottom:8px; font-weight:bold; color:#334155;">
                Pilih Mata Kuliah
            </label>

            <select name="mata_kuliah_id"
                    id="mata_kuliah_id"
                    required
                    style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:6px; background:white;">

                <option value="">-- Pilih Mata Kuliah --</option>

                @foreach($mataKuliahs as $mataKuliah)
                    <option value="{{ $mataKuliah->id }}"
                        {{ old('mata_kuliah_id') == $mataKuliah->id ? 'selected' : '' }}>

                        {{ $mataKuliah->kode_mk ?? '-' }}
                        - {{ $mataKuliah->nama_mk }}

                    </option>
                @endforeach

            </select>

            @error('mata_kuliah_id')
                <small style="color:#dc2626;">{{ $message }}</small>
            @enderror

        </div>

        {{-- Tombol --}}
        <div style="display:flex; gap:10px; flex-wrap:wrap;">

            <button type="submit"
                    style="background:#2563eb; color:white; border:none; padding:12px 20px; border-radius:6px; cursor:pointer; font-weight:bold;">

                Simpan Pendaftaran

            </button>

            <a href="{{ route('admin.pendaftaran-mata-kuliah.index') }}"
               style="background:#64748b; color:white; padding:12px 20px; border-radius:6px; text-decoration:none;">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection
