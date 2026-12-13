@extends('layouts.app')

@section('title', 'Data Pembimbing Kemasyarakatan - ThinkPas')
@section('page-title', 'Data Pembimbing Kemasyarakatan')
@section('breadcrumb', 'Data PK')

@section('content')

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DAFTAR PEMBIMBING KEMASYARAKATAN --}}
    <div class="dashboard-panel pk-panel">

        {{-- JUDUL DAN TOMBOL --}}
        <div class="pk-toolbar">

            <div>
                <h2>Daftar Pembimbing Kemasyarakatan</h2>
                <p>Kelola data pembimbing kemasyarakatan Bapas.</p>
            </div>

            <div class="d-flex flex-wrap gap-2">

                {{-- KEMBALI KE DATA KLIEN --}}
                <a href="{{ route('klien.index') }}" class="pk-back-button">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>

                {{-- TAMBAH PK --}}
                <button
                    type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambahPK">
                    <i class="bi bi-plus-lg"></i>
                    Tambah PK
                </button>

            </div>

        </div>

        {{-- TABEL DATA PK --}}
        <div class="table-responsive">

            <table class="table align-middle pk-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pembimbing Kemasyarakatan</th>
                        <th>Nomor WhatsApp</th>
                        <th>Tanggal Ditambahkan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataPK as $index => $pk)

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                {{ $dataPK->firstItem() + $index }}
                            </td>

                            {{-- NAMA PK --}}
                            <td>
                                <div class="pk-name">
                                    <i class="bi bi-person-badge"></i>
                                    {{ $pk->nama_pk }}
                                </div>
                            </td>

                            {{-- NOMOR WHATSAPP --}}
                            <td>
                                @if($pk->nomor_whatsapp)
                                    <div class="pk-name">
                                        <i class="bi bi-whatsapp text-success"></i>
                                        {{ $pk->nomor_whatsapp }}
                                    </div>
                                @else
                                    <span class="text-muted">Belum tersedia</span>
                                @endif
                            </td>

                            {{-- TANGGAL DITAMBAHKAN --}}
                            <td>
                                {{ $pk->created_at->format('d-m-Y') }}
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="d-flex gap-2">

                                    {{-- EDIT PK --}}
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Edit PK"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditPK{{ $pk->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    {{-- HAPUS PK --}}
                                    <form
                                        action="{{ route('pk.destroy', $pk->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data PK ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus PK">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-secondary"></i>
                                <p class="mt-2 mb-0">
                                    Belum ada data Pembimbing Kemasyarakatan.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION BOOTSTRAP 5 --}}
        @if($dataPK->hasPages())
            <div class="px-3 pb-3 pt-2">
                {{ $dataPK->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

    {{-- MODAL EDIT PK --}}
    @foreach($dataPK as $pk)

        <div
            class="modal fade"
            id="modalEditPK{{ $pk->id }}"
            tabindex="-1"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <form
                        action="{{ route('pk.update', $pk->id) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        <div class="modal-header">
                            <h5 class="modal-title">
                                Edit Data PK
                            </h5>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body">

                            {{-- NAMA PK --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    Nama Pembimbing Kemasyarakatan
                                </label>

                                <input
                                    type="text"
                                    name="nama_pk"
                                    class="form-control"
                                    value="{{ $pk->nama_pk }}"
                                    placeholder="Masukkan nama PK"
                                    maxlength="150"
                                    required>
                            </div>

                            {{-- NOMOR WHATSAPP --}}
                            <div class="mb-3">
                                <label class="form-label">
                                    Nomor WhatsApp
                                </label>

                                <input
                                    type="text"
                                    name="nomor_whatsapp"
                                    class="form-control"
                                    value="{{ $pk->nomor_whatsapp }}"
                                    placeholder="Contoh: 628123456789"
                                    maxlength="20">

                                <small class="text-muted">
                                    Gunakan kode negara 62 tanpa tanda +.
                                </small>
                            </div>

                        </div>

                        <div class="modal-footer">

                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button
                                type="submit"
                                class="btn btn-primary">
                                <i class="bi bi-save"></i>
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    @endforeach

    {{-- MODAL TAMBAH PK --}}
    <div
        class="modal fade"
        id="modalTambahPK"
        tabindex="-1"
        aria-labelledby="judulTambahPK"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form
                    action="{{ route('pk.store') }}"
                    method="POST">

                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title" id="judulTambahPK">
                            Tambah Pembimbing Kemasyarakatan
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body">

                        {{-- NAMA PK --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Nama Pembimbing Kemasyarakatan
                            </label>

                            <input
                                type="text"
                                name="nama_pk"
                                class="form-control"
                                placeholder="Masukkan nama PK"
                                maxlength="150"
                                required>
                        </div>

                        {{-- NOMOR WHATSAPP --}}
                        <div class="mb-3">
                            <label class="form-label">
                                Nomor WhatsApp
                            </label>

                            <input
                                type="text"
                                name="nomor_whatsapp"
                                class="form-control"
                                placeholder="Contoh: 628123456789"
                                maxlength="20">

                            <small class="text-muted">
                                Gunakan kode negara 62 tanpa tanda +.
                            </small>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            Simpan Data
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
