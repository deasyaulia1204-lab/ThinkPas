@extends('layouts.app')

@section('title', 'Edit Akun Petugas - ThinkPas')
@section('page-title', 'Edit Akun Petugas')
@section('breadcrumb', 'Manajemen Akun / Edit Petugas')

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
            <h2>Edit Akun Petugas</h2>
            <p class="text-muted">
                Perbarui informasi akun petugas ThinkPas.
            </p>
        </div>

        <form action="{{ route('akun.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

                {{-- NAMA --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $user->name) }}"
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
                           value="{{ old('username', $user->username) }}"
                           required>
                </div>

                {{-- EMAIL --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $user->email) }}"
                           placeholder="Email (opsional)">
                </div>

                {{-- ROLE --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Role</label>

                    <input type="text"
                           class="form-control"
                           value="Petugas"
                           disabled>
                </div>

                {{-- PASSWORD BARU --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password Baru</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Kosongkan jika tidak ingin mengganti password">

                    <small class="text-muted">
                        Isi jika ingin mengganti password. Minimal 8 karakter.
                    </small>
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password baru">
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
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

@endsection
