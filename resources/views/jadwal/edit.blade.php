@extends('layouts.app')

@section('title', 'Edit Jadwal - ThinkPas')
@section('page-title', 'Edit Jadwal Wajib Lapor')
@section('breadcrumb', 'Jadwal Wajib Lapor / Edit Jadwal')

@section('content')

<div class="schedule-form-panel">

    {{-- HEADER FORM --}}
    <div class="schedule-form-header">
        <div>
            <h2>
                <i class="bi bi-pencil-square"></i>
                Form Edit Jadwal
            </h2>
            <p>Perbarui informasi jadwal wajib lapor klien.</p>
        </div>
    </div>

    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger mx-4 mt-3">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT --}}
    <form action="{{ route('jadwal.update', $jadwal->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="schedule-form-body">

            <div class="schedule-form-section">
                <h5>Informasi Jadwal</h5>

                {{-- PILIH KLIEN --}}
                <div class="mb-3">
                    <label for="klien_id" class="form-label">
                        Nama Klien <span class="text-danger">*</span>
                    </label>

                    <select name="klien_id"
                            id="klien_id"
                            class="form-select"
                            required>

                        <option value="">Pilih Klien</option>

                        @foreach($dataKlien as $klien)
                            <option value="{{ $klien->id }}"
                                {{ old('klien_id', $jadwal->klien_id) == $klien->id ? 'selected' : '' }}>
                                {{ $klien->nama_lengkap }}
                                - {{ $klien->nomor_registrasi }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- TANGGAL DAN JAM --}}
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="tanggal_wajib_lapor" class="form-label">
                            Tanggal Wajib Lapor
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                               name="tanggal_wajib_lapor"
                               id="tanggal_wajib_lapor"
                               class="form-control"
                               value="{{ old('tanggal_wajib_lapor', \Carbon\Carbon::parse($jadwal->tanggal_wajib_lapor)->format('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jam_wajib_lapor" class="form-label">
                            Jam Wajib Lapor
                            <span class="text-danger">*</span>
                        </label>

                        <input type="time"
                               name="jam_wajib_lapor"
                               id="jam_wajib_lapor"
                               class="form-control"
                               value="{{ old('jam_wajib_lapor', substr($jadwal->jam_wajib_lapor, 0, 5)) }}"
                               required>
                    </div>

                </div>

                {{-- KETERANGAN --}}
                <div class="mb-3">
                    <label for="keterangan" class="form-label">
                        Keterangan
                    </label>

                    <textarea name="keterangan"
                              id="keterangan"
                              class="form-control"
                              rows="4"
                              placeholder="Masukkan keterangan jadwal (opsional)">{{ old('keterangan', $jadwal->keterangan) }}</textarea>
                </div>

            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="schedule-form-footer">

            <a href="{{ route('jadwal.index') }}"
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
