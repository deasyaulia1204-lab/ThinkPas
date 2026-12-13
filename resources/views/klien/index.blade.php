@extends('layouts.app')

@section('title', 'Data Klien - ThinkPas')
@section('page-title', 'Data Klien')
@section('breadcrumb', 'Data Klien')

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


    {{-- STATISTIK KLIEN --}}
    <section class="statistics-grid">

        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-information">
                <span>Total Klien</span>
                <strong>{{ $totalKlien }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div class="stat-information">
                <span>Klien Aktif</span>
                <strong>{{ $klienAktif }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-light-blue">
                <i class="bi bi-person-check"></i>
            </div>
            <div class="stat-information">
                <span>Klien Selesai</span>
                <strong>{{ $klienSelesai }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="stat-information">
                <span>Cuti Bersyarat (CB)</span>
                <strong>{{ $totalCB }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-light-blue">
                <i class="bi bi-file-earmark-check"></i>
            </div>
            <div class="stat-information">
                <span>Pembebasan Bersyarat (PB)</span>
                <strong>{{ $totalPB }}</strong>
            </div>
        </div>

    </section>


    {{-- TABEL DATA KLIEN --}}
    <div class="dashboard-panel client-panel">

        {{-- JUDUL DAN TOMBOL --}}
        <div class="client-toolbar">

            <div>
                <h2>Daftar Klien</h2>
                <p>Kelola data klien Balai Pemasyarakatan.</p>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                {{-- SHORTCUT DATA PK --}}
                <a href="{{ route('pk.index') }}" class="btn btn-primary">
                    <i class="bi bi-person-badge"></i>
                    Data PK
                </a>

                {{-- TAMBAH KLIEN --}}
                <a href="{{ route('klien.create') }}"
                   class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Klien
                </a>

            </div>

        </div>




{{-- PENCARIAN DAN FILTER --}}
<form action="{{ route('klien.index') }}"
      method="GET"
      class="client-filter">

    <div class="search-box">
        <i class="bi bi-search"></i>

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama atau nomor registrasi...">
    </div>

    {{-- FILTER JENIS BIMBINGAN --}}
    <select name="jenis_bimbingan" class="form-select">
        <option value="">Semua Jenis Bimbingan</option>

        <option value="CB"
            @selected(request('jenis_bimbingan') == 'CB')>
            CB - Cuti Bersyarat
        </option>

        <option value="PB"
            @selected(request('jenis_bimbingan') == 'PB')>
            PB - Pembebasan Bersyarat
        </option>
    </select>

    {{-- FILTER STATUS --}}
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

        <option value="selesai"
            @selected(request('status') == 'selesai')>
            Selesai
        </option>
    </select>

    <button type="submit" class="btn btn-outline-primary">
        <i class="bi bi-funnel"></i>
        Filter
    </button>

    <a href="{{ route('klien.index') }}" class="btn btn-light">
        Reset
    </a>

</form>

        {{-- TABEL --}}
        <div class="table-responsive">

            <table class="table align-middle client-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Registrasi</th>
                        <th>Nama Klien</th>
                        <th>Jenis Bimbingan</th>
                        <th>Jenis Kelamin</th>
                        <th>Pembimbing Kemasyarakatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($dataKlien as $index => $klien)

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                {{ $dataKlien->firstItem() + $index }}
                            </td>

                            {{-- NOMOR REGISTRASI --}}
                            <td>
                                <span class="client-code">
                                    {{ $klien->nomor_registrasi }}
                                </span>
                            </td>

                            {{-- NAMA KLIEN --}}
                            <td>
                                <strong>{{ $klien->nama_lengkap }}</strong>
                            </td>

                            {{-- JENIS BIMBINGAN --}}
                            <td>
                                @if($klien->jenis_bimbingan == 'CB')
                                    <span class="badge bg-primary">
                                        CB
                                    </span>
                                @elseif($klien->jenis_bimbingan == 'PB')
                                    <span class="badge bg-info text-dark">
                                        PB
                                    </span>
                                @else
                                    <span class="text-muted">Belum diisi</span>
                                @endif
                            </td>

                            {{-- JENIS KELAMIN --}}
                            <td>
                                {{ $klien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </td>

                            {{-- PEMBIMBING KEMASYARAKATAN --}}
                            <td>
                                {{ $klien->pembimbingKemasyarakatan->nama_pk ?? '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @if($klien->status_klien == 'aktif')

                                    <span class="status-badge status-active">
                                        Aktif
                                    </span>

                                @elseif($klien->status_klien == 'nonaktif')

                                    <span class="status-badge status-inactive">
                                        Nonaktif
                                    </span>

                                @else

                                    <span class="status-badge status-finished">
                                        Selesai
                                    </span>

                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="client-actions">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('klien.show', $klien->id) }}"
                                       class="btn btn-sm btn-outline-info"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('klien.edit', $klien->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- HAPUS --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalHapusKlien"
                                            data-delete-url="{{ route('klien.destroy', $klien->id) }}"
                                            data-client-name="{{ $klien->nama_lengkap }}"
                                            data-client-code="{{ $klien->nomor_registrasi }}">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-secondary"></i>

                                <p class="mt-2 mb-0">
                                    Belum ada data klien.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="px-3 pb-3">
            {{ $dataKlien->links() }}
        </div>

    </div>


    {{-- MODAL KONFIRMASI HAPUS KLIEN --}}
    <div class="modal fade"
         id="modalHapusKlien"
         tabindex="-1"
         aria-labelledby="judulHapusKlien"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content delete-modal">

                {{-- HEADER MODAL --}}
                <div class="modal-header border-0">
                    <button type="button"
                            class="btn-close ms-auto"
                            data-bs-dismiss="modal"
                            aria-label="Tutup">
                    </button>
                </div>

                {{-- ISI MODAL --}}
                <div class="modal-body text-center px-4 pb-4">

                    <div class="delete-icon">
                        <i class="bi bi-trash3-fill"></i>
                    </div>

                    <h2 id="judulHapusKlien">
                        Hapus Data Klien?
                    </h2>

                    <p class="delete-description">
                        Data klien
                        <strong id="namaKlienHapus">-</strong>
                        (<strong id="kodeKlienHapus">-</strong>)
                        akan dihapus. Tindakan ini tidak dapat dibatalkan.
                    </p>

                    {{-- TOMBOL MODAL --}}
                    <div class="delete-actions">

                        <button type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal">
                            <i class="bi bi-x-lg"></i>
                            Batal
                        </button>

                        <form id="formHapusKlien" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash3"></i>
                                Hapus Data
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
