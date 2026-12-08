
@extends('layouts.app')

@section('title', 'Daftar Materi')
@section('heading', 'Materi Perkuliahan')

@section('content')

<style>
    .materi-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 22px 12px 40px;
    }

    .materi-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .materi-header h3 {
        color: #172b4d;
        font-size: 25px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .materi-header p {
        color: #7b8798;
        font-size: 14px;
        margin: 0;
    }

    .btn-add-materi {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        background: #315fc2;
        border: 1px solid #315fc2;
        border-radius: 9px;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-add-materi:hover {
        background: #244fa9;
        border-color: #244fa9;
        color: #fff;
        transform: translateY(-1px);
    }

    .materi-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        background: #effaf4;
        color: #23764a;
        border: 1px solid #ccebd9;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .materi-alert i {
        font-size: 18px;
    }

    .materi-card {
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(25, 42, 70, .045);
        overflow: hidden;
    }

    .materi-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 23px;
        border-bottom: 1px solid #edf0f5;
    }

    .materi-card-header h5 {
        color: #293b55;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .materi-card-header p {
        color: #929dad;
        font-size: 12px;
        margin: 0;
    }

    .materi-count {
        padding: 6px 11px;
        border-radius: 20px;
        background: #edf3ff;
        color: #315fc2;
        font-size: 11px;
        font-weight: 700;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .materi-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .materi-table thead th {
        padding: 14px 16px;
        background: #f8faff;
        color: #68778e;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .45px;
        border-bottom: 1px solid #e9eef5;
        white-space: nowrap;
    }

    .materi-table tbody td {
        padding: 16px;
        color: #526177;
        font-size: 13px;
        border-bottom: 1px solid #f0f2f6;
        vertical-align: middle;
    }

    .materi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .materi-table tbody tr:hover {
        background: #fafcff;
    }

    .materi-number {
        color: #8793a5;
        font-weight: 650;
    }

    .materi-name {
        color: #293b55;
        font-weight: 700;
    }

    .materi-subject {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        background: #f0f5ff;
        color: #4166ae;
        font-size: 11px;
        font-weight: 650;
    }

    .materi-description {
        max-width: 230px;
        color: #7b8798;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .btn-file-materi {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #315fc2;
        text-decoration: none;
        font-size: 12px;
        font-weight: 650;
    }

    .btn-file-materi:hover {
        color: #244fa9;
        text-decoration: underline;
    }

    .no-file {
        color: #a1aab7;
        font-size: 12px;
    }

    .materi-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }

    .materi-action-btn {
        min-height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .action-edit {
        color: #3565bd;
        background: #f2f6ff;
        border-color: #dce7fa;
    }

    .action-edit:hover {
        background: #e4edff;
        color: #244fa9;
    }

    .action-delete {
        color: #c94e4e;
        background: #fff5f4;
        border-color: #f3dddd;
    }

    .action-delete:hover {
        color: #a92f2f;
        background: #ffe9e7;
    }

    .materi-empty {
        text-align: center;
        padding: 55px 20px !important;
    }

    .materi-empty i {
        display: block;
        color: #b9c7dc;
        font-size: 38px;
        margin-bottom: 12px;
    }

    .materi-empty strong {
        display: block;
        color: #44546b;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .materi-empty span {
        color: #929dad;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .materi-page {
            padding: 15px 8px 30px;
        }

        .materi-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .materi-header h3 {
            font-size: 21px;
        }

        .btn-add-materi {
            width: 100%;
        }

        .materi-card-header {
            padding: 17px;
        }
    }
</style>

<div class="materi-page">

    {{-- Header --}}
    <div class="materi-header">
        <div>
            <h3>Daftar Materi Perkuliahan</h3>
            <p>Kelola dan bagikan materi pembelajaran pada setiap mata kuliah.</p>
        </div>

        <a href="{{ route('dosen.materi.create') }}"
           class="btn-add-materi">
            <i class="bi bi-plus-lg"></i>
            Tambah Materi
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="materi-alert" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Daftar Materi --}}
    <div class="materi-card">

        <div class="materi-card-header">
            <div>
                <h5>Materi Pembelajaran</h5>
                <p>Daftar seluruh materi yang telah ditambahkan.</p>
            </div>

            <span class="materi-count">
                {{ $materi->count() }} Materi
            </span>
        </div>

        <div class="table-responsive">
            <table class="materi-table">

                <thead>
                    <tr>
                        <th width="55">No</th>
                        <th>Mata Kuliah</th>
                        <th>Judul Materi</th>
                        <th>Deskripsi</th>
                        <th>File Materi</th>
                        <th width="155">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($materi as $item)

                        <tr>
                            <td class="materi-number">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <span class="materi-subject">
                                    {{ $item->mataKuliah->nama_mk ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="materi-name">
                                    {{ $item->judul }}
                                </div>
                            </td>

                            <td>
                                <div class="materi-description">
                                    {{ $item->deskripsi ?: 'Tidak ada deskripsi' }}
                                </div>
                            </td>

                            <td>
                                @if($item->file_materi)
                                    <a href="{{ asset('storage/'.$item->file_materi) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn-file-materi">
                                        <i class="bi bi-file-earmark-arrow-down"></i>
                                        Lihat File
                                    </a>
                                @else
                                    <span class="no-file">
                                        Tidak ada file
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="materi-actions">

                                    <a href="{{ route('dosen.materi.edit', $item->id) }}"
                                       class="materi-action-btn action-edit">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('dosen.materi.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="materi-action-btn action-delete">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="materi-empty">
                                <i class="bi bi-journal-bookmark"></i>
                                <strong>Belum Ada Materi Perkuliahan</strong>
                                <span>Silakan tambahkan materi untuk mulai mengelola pembelajaran.</span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection
