@extends('layouts.app')

@section('title', 'Tambah Pelaporan - ThinkPas')
@section('page-title', 'Tambah Pelaporan')
@section('breadcrumb', 'Pelaporan / Tambah Pelaporan')

@section('content')

<div class="reporting-page">
    <div class="reporting-table-panel">

        <div class="reporting-heading">
            <div>
                <h5>Formulir Hasil Pelaporan</h5>
                <p>Catat hasil wajib lapor klien berdasarkan jadwal yang tersedia.</p>
            </div>
        </div>

        {{-- PESAN ERROR --}}
        @if($errors->any())
            <div class="alert alert-danger mx-4 mt-3">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PESAN SUKSES --}}
        @if(session('success'))
            <div class="alert alert-success mx-4 mt-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- FORM PELAPORAN --}}
        <form action="{{ route('pelaporan.store') }}" method="POST">
            @csrf

            <div class="p-4">

                {{-- PILIH JADWAL --}}
                <div class="mb-3">
                    <label for="jadwal_id" class="form-label">
                        Pilih Jadwal Wajib Lapor
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        name="jadwal_id"
                        id="jadwal_id"
                        class="form-select @error('jadwal_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Jadwal --</option>

                        @foreach($jadwal as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ old('jadwal_id') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->klien->nomor_registrasi ?? '-' }}
                                - {{ $item->klien->nama_lengkap ?? '-' }}
                                | {{ $item->tanggal_wajib_lapor->format('d/m/Y') }}
                                | {{ substr($item->jam_wajib_lapor, 0, 5) }}
                            </option>
                        @endforeach
                    </select>

                    @error('jadwal_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($jadwal->isEmpty())
                        <small class="text-danger d-block mt-2">
                            Belum ada jadwal aktif yang dapat dicatat pelaporannya.
                            Silakan tambahkan jadwal terlebih dahulu.
                        </small>
                    @endif
                </div>

                {{-- TANGGAL DAN STATUS --}}
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="tanggal_pelaporan_aktual" class="form-label">
                            Tanggal dan Waktu Pelaporan
                        </label>

                        <input
                            type="datetime-local"
                            name="tanggal_pelaporan_aktual"
                            id="tanggal_pelaporan_aktual"
                            class="form-control @error('tanggal_pelaporan_aktual') is-invalid @enderror"
                            value="{{ old('tanggal_pelaporan_aktual') }}"
                        >

                        <small class="text-muted">
                            Kosongkan jika klien tidak hadir.
                        </small>

                        @error('tanggal_pelaporan_aktual')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="status_pelaporan" class="form-label">
                            Status Pelaporan
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="status_pelaporan"
                            id="status_pelaporan"
                            class="form-select @error('status_pelaporan') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Status --</option>

                            <option value="tepat_waktu"
                                {{ old('status_pelaporan') == 'tepat_waktu' ? 'selected' : '' }}>
                                Tepat Waktu
                            </option>

                            <option value="terlambat"
                                {{ old('status_pelaporan') == 'terlambat' ? 'selected' : '' }}>
                                Terlambat
                            </option>

                            <option value="tidak_hadir"
                                {{ old('status_pelaporan') == 'tidak_hadir' ? 'selected' : '' }}>
                                Tidak Hadir
                            </option>
                        </select>

                        @error('status_pelaporan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- KETERANGAN --}}
                <div class="mb-4">
                    <label for="keterangan" class="form-label">
                        Keterangan
                    </label>

                    <textarea
                        name="keterangan"
                        id="keterangan"
                        class="form-control @error('keterangan') is-invalid @enderror"
                        rows="4"
                        placeholder="Tambahkan catatan hasil pelaporan jika diperlukan..."
                    >{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- INFORMASI --}}
                <div class="schedule-form-note mb-4">
                    <i class="bi bi-info-circle"></i>
                    Data pelaporan akan tercatat berdasarkan akun petugas yang sedang login.
                </div>

                {{-- TOMBOL --}}
                <div class="schedule-form-actions">

                    <a href="{{ route('pelaporan.index') }}"
                       class="btn btn-light">
                        <i class="bi bi-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i>
                        Simpan Pelaporan
                    </button>

                </div>

            </div>
        </form>

    </div>
</div>

@endsection
