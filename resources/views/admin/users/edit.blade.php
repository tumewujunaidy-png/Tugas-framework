
@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('heading', 'Edit Pengguna')

@section('content')

<div class="content-title">
    <h1>Edit Pengguna</h1>
    <p>Perbarui informasi akun Dosen atau Mahasiswa.</p>
</div>

<div class="panel" style="max-width:800px;">

    <div style="margin-bottom:20px;">
        <h3>Formulir Edit Pengguna</h3>
        <p>Perbarui data pengguna sesuai kebutuhan.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.pengguna.update', $pengguna->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div style="margin-bottom:18px;">
            <label>Nama Lengkap</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $pengguna->name) }}"
                   required
                   style="width:100%; padding:12px; margin-top:7px; border:1px solid #ddd; border-radius:8px;">
        </div>

        <div style="margin-bottom:18px;">
            <label>Nomor Induk</label>
            <input type="text"
                   name="nomor_induk"
                   value="{{ old('nomor_induk', $pengguna->nomor_induk) }}"
                   style="width:100%; padding:12px; margin-top:7px; border:1px solid #ddd; border-radius:8px;">
        </div>

        <div style="margin-bottom:18px;">
            <label>Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email', $pengguna->email) }}"
                   required
                   style="width:100%; padding:12px; margin-top:7px; border:1px solid #ddd; border-radius:8px;">
        </div>

        <div style="margin-bottom:18px;">
            <label>Role Pengguna</label>
            <select name="role"
                    required
                    style="width:100%; padding:12px; margin-top:7px; border:1px solid #ddd; border-radius:8px;">

                <option value="dosen"
                    {{ old('role', $pengguna->role) == 'dosen' ? 'selected' : '' }}>
                    Dosen
                </option>

                <option value="mahasiswa"
                    {{ old('role', $pengguna->role) == 'mahasiswa' ? 'selected' : '' }}>
                    Mahasiswa
                </option>

            </select>
        </div>

        <div style="margin-bottom:18px;">
            <label>Password Baru</label>
            <input type="password"
                   name="password"
                   placeholder="Kosongkan jika tidak ingin mengganti password"
                   style="width:100%; padding:12px; margin-top:7px; border:1px solid #ddd; border-radius:8px;">
            <small style="color:#777;">
                Isi hanya jika ingin mengubah password. Minimal 8 karakter.
            </small>
        </div>

        <div style="margin-bottom:25px;">
            <label>Konfirmasi Password Baru</label>
            <input type="password"
                   name="password_confirmation"
                   placeholder="Ulangi password baru"
                   style="width:100%; padding:12px; margin-top:7px; border:1px solid #ddd; border-radius:8px;">
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.pengguna.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
