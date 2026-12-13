
@extends('layouts.app')

@section('title', 'Tambah Jadwal - ThinkPas')
@section('page-title', 'Tambah Jadwal')
@section('breadcrumb', 'Jadwal Wajib Lapor / Tambah Jadwal')

@section('content')

<section class="schedule-form-panel">

    <div class="schedule-form-heading">
        <div>
            <h2>Formulir Jadwal Wajib Lapor</h2>
            <p>Lengkapi informasi jadwal wajib lapor klien.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf

        {{-- PILIH KLIEN --}}
        <div class="mb-4">
            <label for="klien_id" class="form-label">
                Pilih Klien <span class="text-danger">*</span>
            </label>

            <select name="klien_id" id="klien_id"
                    class="form-select" required>

                <option value="">-- Pilih Klien --</option>

                @foreach($dataKlien as $klien)
                    <option value="{{ $klien->id }}"
                        {{ old('klien_id') == $klien->id ? 'selected' : '' }}>
                        {{ $klien->nomor_registrasi }} -
                        {{ $klien->nama_lengkap }}
                    </option>
                @endforeach

            </select>

            @if($dataKlien->isEmpty())
                <small class="text-danger">
                    Belum ada klien aktif. Tambahkan atau aktifkan data klien terlebih dahulu.
                </small>
            @endif
        </div>

        {{-- TANGGAL DAN JAM --}}
        <div class="row">

            <div class="col-md-6 mb-4">
                <label for="tanggal_wajib_lapor" class="form-label">
                    Tanggal Wajib Lapor <span class="text-danger">*</span>
                </label>

                <input
                    type="date"
                    name="tanggal_wajib_lapor"
                    id="tanggal_wajib_lapor"
                    class="form-control"
                    value="{{ old('tanggal_wajib_lapor') }}"
                    required
                >
            </div>

            <div class="col-md-6 mb-4">
                <label for="jam_wajib_lapor" class="form-label">
                    Jam Wajib Lapor <span class="text-danger">*</span>
                </label>

                <input
                    type="time"
                    name="jam_wajib_lapor"
                    id="jam_wajib_lapor"
                    class="form-control"
                    value="{{ old('jam_wajib_lapor') }}"
                    required
                >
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
                class="form-control"
                rows="3"
                placeholder="Tambahkan keterangan jadwal jika diperlukan..."
            >{{ old('keterangan') }}</textarea>
        </div>

        {{-- INFORMASI STATUS --}}
        <div class="schedule-form-note">
            <i class="bi bi-info-circle"></i>
            Jadwal yang disimpan akan memiliki status Aktif.
        </div>

        {{-- TOMBOL --}}
        <div class="schedule-form-actions">

            <a href="{{ route('jadwal.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left"></i>
                Batal
            </a>

            <button type="submit"
                    class="btn btn-primary"
                    {{ $dataKlien->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-save"></i>
                Simpan Jadwal
            </button>

        </div>

    </form>

</section>

@endsection
