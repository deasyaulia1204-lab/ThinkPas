@extends('layouts.app')

@section('title', 'Manajemen Akun - ThinkPas')
@section('page-title', 'Manajemen Akun')
@section('breadcrumb', 'Manajemen Akun')

@section('content')

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK PETUGAS --}}
    <section class="statistics-grid">

        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-information">
                <span>Total Petugas</span>
                <strong>{{ $totalPetugas }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="stat-information">
                <span>Akun Aktif</span>
                <strong>{{ $petugasAktif }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-light-blue">
                <i class="bi bi-person-x-fill"></i>
            </div>
            <div class="stat-information">
                <span>Akun Nonaktif</span>
                <strong>{{ $petugasNonaktif }}</strong>
            </div>
        </div>

    </section>

    {{-- PANEL DAFTAR AKUN --}}
    <div class="dashboard-panel client-panel">

        {{-- JUDUL DAN TOMBOL --}}
       
<div class="client-toolbar">

    <div>
        <h2>Daftar Akun Petugas</h2>
        <p>Kelola akun pengguna petugas ThinkPas.</p>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('dashboard') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        {{-- TAMBAH PETUGAS --}}
        <a href="{{ route('akun.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i>
            Tambah Petugas
        </a>

    </div>

</div>


        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('akun.index') }}"
              method="GET"
              class="client-filter">

            <div class="search-box">
                <i class="bi bi-search"></i>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama, username, atau email...">
            </div>

            <select name="status" class="form-select">
                <option value="">Semua Status</option>

                <option value="aktif"
                    @selected(request('status') == 'aktif')>
                    Aktif
                </option>

                <option value="nonaktif"
                    @selected(request('status') == 'nonaktif')>
                    Nonaktif
                </option>
            </select>

            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-funnel"></i>
                Filter
            </button>

            <a href="{{ route('akun.index') }}" class="btn btn-light">
                Reset
            </a>

        </form>

        {{-- TABEL AKUN --}}
        <div class="table-responsive">

            <table class="table align-middle client-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Petugas</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($petugas as $index => $user)

                        <tr>

                            <td>
                                {{ $petugas->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>{{ $user->name }}</strong>
                            </td>

                            <td>
                                {{ $user->username }}
                            </td>

                            <td>
                                {{ $user->email ?? '-' }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    Petugas
                                </span>
                            </td>

                            <td>
                                @if($user->is_active)
                                    <span class="status-badge status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="client-actions">

                                    {{-- EDIT --}}
                                    <a href="{{ route('akun.edit', $user->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit Akun">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- AKTIF / NONAKTIF --}}
                                    <form action="{{ route('akun.toggle-status', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin {{ $user->is_active ? 'menonaktifkan' : 'mengaktifkan kembali' }} akun ini?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">

                                            <i class="bi {{ $user->is_active ? 'bi-person-x' : 'bi-person-check' }}"></i>

                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-person-x fs-1 text-secondary"></i>

                                <p class="mt-2 mb-0">
                                    Belum ada akun petugas.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="px-3 pb-3">
            {{ $petugas->links() }}
        </div>

    </div>

@endsection
