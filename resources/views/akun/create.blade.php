@extends('layouts.app')

@section('title', 'Tambah Akun Petugas - ThinkPas')
@section('page-title', 'Tambah Akun Petugas')
@section('breadcrumb', 'Manajemen Akun / Tambah Petugas')

@section('content')

    {{-- VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="dashboard-panel p-4">

        <div class="mb-4">
            <h2>Form Tambah Akun Petugas</h2>
            <p class="text-muted">
                Masukkan informasi untuk membuat akun petugas baru.
            </p>
        </div>

        <form action="{{ route('akun.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- NAMA --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           required>
                </div>

                {{-- USERNAME --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Username <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="username"
                           class="form-control"
                           value="{{ old('username') }}"
                           placeholder="Masukkan username"
                           required>

                    <small class="text-muted">
                        Gunakan huruf, angka, tanda hubung, atau garis bawah.
                    </small>
                </div>

                {{-- EMAIL --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email (opsional)">
                </div>

                {{-- PASSWORD --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Password <span class="text-danger">*</span>
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimal 8 karakter"
                           required>
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Konfirmasi Password <span class="text-danger">*</span>
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password"
                           required>
                </div>

                {{-- ROLE --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Role</label>

                    <input type="text"
                           class="form-control"
                           value="Petugas"
                           disabled>

                    <small class="text-muted">
                        Akun yang dibuat melalui halaman ini otomatis menjadi Petugas.
                    </small>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('akun.index') }}"
                   class="btn btn-light">
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i>
                    Simpan Akun
                </button>

            </div>

        </form>

    </div>

@endsection
