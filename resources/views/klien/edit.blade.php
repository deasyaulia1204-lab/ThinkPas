@extends('layouts.app')

@section('title', 'Edit Data Klien - ThinkPas')
@section('page-title', 'Edit Data Klien')
@section('breadcrumb', 'Data Klien / Edit Klien')

@section('content')

<div class="dashboard-panel form-client-panel">

    {{-- JUDUL FORM --}}
    <div class="form-client-heading">
        <div>
            <h2>
                <i class="bi bi-pencil-square"></i>
                Formulir Edit Data Klien
            </h2>
            <p>Perbarui informasi klien yang diperlukan.</p>
        </div>
    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger mx-4 mt-3">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM EDIT --}}
   <form action="{{ route('klien.update', $klien->id) }}"
      method="POST"
      enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="client-form-body">

            {{-- JENIS BIMBINGAN --}}
            <div class="form-section-title">
                Informasi Jenis Bimbingan
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Jenis Bimbingan <span>*</span>
                    </label>

                    <select name="jenis_bimbingan"
                            id="jenis_bimbingan"
                            class="form-select"
                            required>
                        <option value="">Pilih jenis bimbingan</option>

                        <option value="CB"
                            @selected(old('jenis_bimbingan', $klien->jenis_bimbingan) == 'CB')>
                            CB - Cuti Bersyarat
                        </option>

                        <option value="PB"
                            @selected(old('jenis_bimbingan', $klien->jenis_bimbingan) == 'PB')>
                            PB - Pembebasan Bersyarat
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Nomor Registrasi <span>*</span>
                    </label>

                    <input type="text"
                           name="nomor_registrasi"
                           class="form-control"
                           value="{{ old('nomor_registrasi', $klien->nomor_registrasi) }}"
                           maxlength="50"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nomor SK</label>
                    <input type="text"
                           name="nomor_sk"
                           class="form-control"
                           value="{{ old('nomor_sk', $klien->nomor_sk) }}"
                           maxlength="100">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Asal UPT</label>
                    <input type="text"
                           name="asal_upt"
                           class="form-control"
                           value="{{ old('asal_upt', $klien->asal_upt) }}"
                           maxlength="150">
                </div>

            </div>

            {{-- INFORMASI IDENTITAS --}}
            <div class="form-section-title mt-4">
                Informasi Identitas Klien
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Nama Lengkap <span>*</span>
                    </label>

                    <input type="text"
                           name="nama_lengkap"
                           class="form-control"
                           value="{{ old('nama_lengkap', $klien->nama_lengkap) }}"
                           maxlength="150"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Umur</label>
                    <input type="number"
                           name="umur"
                           class="form-control"
                           value="{{ old('umur', $klien->umur) }}"
                           min="0"
                           max="150">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Jenis Kelamin <span>*</span>
                    </label>

                    <select name="jenis_kelamin"
                            class="form-select"
                            required>
                        <option value="">Pilih jenis kelamin</option>

                        <option value="L"
                            @selected(old('jenis_kelamin', $klien->jenis_kelamin) == 'L')>
                            Laki-laki
                        </option>

                        <option value="P"
                            @selected(old('jenis_kelamin', $klien->jenis_kelamin) == 'P')>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Pendidikan</label>
                    <input type="text"
                           name="pendidikan"
                           class="form-control"
                           value="{{ old('pendidikan', $klien->pendidikan) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Pekerjaan</label>
                    <input type="text"
                           name="pekerjaan"
                           class="form-control"
                           value="{{ old('pekerjaan', $klien->pekerjaan) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Nomor WhatsApp <span>*</span>
                    </label>

                    <input type="tel"
                           name="nomor_whatsapp"
                           class="form-control"
                           value="{{ old('nomor_whatsapp', $klien->nomor_whatsapp) }}"
                           maxlength="20"
                           required>
                </div>

            </div>

            {{-- INFORMASI PERKARA --}}
            <div class="form-section-title mt-4">
                Informasi Perkara
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Tindak Pidana</label>
                    <input type="text"
                           name="tindak_pidana"
                           class="form-control"
                           value="{{ old('tindak_pidana', $klien->tindak_pidana) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lama Pidana</label>
                    <input type="text"
                           name="lama_pidana"
                           class="form-control"
                           value="{{ old('lama_pidana', $klien->lama_pidana) }}">
                </div>

            </div>

            {{-- INFORMASI PEMBIMBINGAN --}}
            <div class="form-section-title mt-4">
                Informasi Pembimbingan
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Pembimbing Kemasyarakatan <span>*</span>
                    </label>

                    <select name="pk_id"
                            class="form-select"
                            required>
                        <option value="">Pilih Pembimbing Kemasyarakatan</option>

                        @foreach($dataPK as $pk)
                            <option value="{{ $pk->id }}"
                                @selected(old('pk_id', $klien->pk_id) == $pk->id)>
                                {{ $pk->nama_pk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Penerimaan</label>
                    <input type="date"
                           name="tanggal_penerimaan"
                           class="form-control"
                           value="{{ old('tanggal_penerimaan', $klien->tanggal_penerimaan?->format('Y-m-d')) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Tanggal Bimbingan <span>*</span>
                    </label>

                    <input type="date"
                           name="tanggal_mulai_pembimbingan"
                           class="form-control"
                           value="{{ old('tanggal_mulai_pembimbingan', $klien->tanggal_mulai_pembimbingan?->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Berakhir / Akhir Bimbingan</label>
                    <input type="date"
                           name="tanggal_berakhir"
                           class="form-control"
                           value="{{ old('tanggal_berakhir', $klien->tanggal_berakhir?->format('Y-m-d')) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Status Klien <span>*</span>
                    </label>

                    <select name="status_klien"
                            class="form-select"
                            required>
                        <option value="aktif"
                            @selected(old('status_klien', $klien->status_klien) == 'aktif')>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            @selected(old('status_klien', $klien->status_klien) == 'nonaktif')>
                            Nonaktif
                        </option>

                        <option value="selesai"
                            @selected(old('status_klien', $klien->status_klien) == 'selesai')>
                            Selesai
                        </option>
                    </select>
                </div>

            </div>

            {{-- INFORMASI ALAMAT --}}
            <div class="form-section-title mt-4">
                Informasi Alamat
            </div>

            <div class="row g-3">

                <div class="col-12">
                    <label class="form-label">
                        Alamat Lengkap <span>*</span>
                    </label>

                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              required>{{ old('alamat', $klien->alamat) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kabupaten/Kota</label>
                    <input type="text"
                           name="kabupaten_kota"
                           class="form-control"
                           value="{{ old('kabupaten_kota', $klien->kabupaten_kota) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kecamatan</label>
                    <input type="text"
                           name="kecamatan"
                           class="form-control"
                           value="{{ old('kecamatan', $klien->kecamatan) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelurahan</label>
                    <input type="text"
                           name="kelurahan"
                           class="form-control"
                           value="{{ old('kelurahan', $klien->kelurahan) }}">
                </div>

            </div>
            {{-- FOTO KLIEN --}}
<div class="form-section-title mt-4">
    Foto Klien
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Foto Saat Ini</label>

        @if($klien->foto)
            <div class="mb-3">
                <img
                    src="{{ route('klien.foto', $klien->id) }}"
                    alt="Foto {{ $klien->nama_lengkap }}"
                    style="width:150px; height:150px; object-fit:cover; border-radius:10px;">
            </div>
        @else
            <p class="text-muted">Belum ada foto klien.</p>
        @endif

        <label class="form-label">Pilih Foto Baru</label>

        <input type="file"
               name="foto"
               id="foto"
               class="form-control"
               accept="image/jpeg,image/png,image/jpg"
               capture="environment">

        <small class="text-muted">
            Pilih foto dari galeri atau gunakan kamera perangkat.
            Format JPG, JPEG, PNG. Maksimal 2 MB.
        </small>
    </div>

    <div class="col-md-6">
        <label class="form-label">Pratinjau Foto Baru</label>

        <div>
            <img id="preview-foto"
                 src=""
                 alt="Pratinjau foto baru"
                 style="display:none; width:150px; height:150px; object-fit:cover; border-radius:10px;">
        </div>
    </div>
</div>
            {{-- LINK FOTO KHUSUS PB --}}
            <div id="bagian-foto-pb"
                 class="mt-4"
                 style="{{ old('jenis_bimbingan', $klien->jenis_bimbingan) == 'PB' ? '' : 'display: none;' }}">

                <div class="form-section-title">
                    Informasi Foto Klien (PB)
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Link Foto</label>
                        <input type="text"
                               name="link_foto"
                               class="form-control"
                               value="{{ old('link_foto', $klien->link_foto) }}"
                               maxlength="2000">

                        @if($klien->link_foto)
                            <small class="text-muted">
                                <a href="{{ $klien->link_foto }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    Lihat foto saat ini
                                </a>
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            {{-- KETERANGAN --}}
            <div class="form-section-title mt-4">
                Keterangan Tambahan
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <textarea name="keterangan"
                              class="form-control"
                              rows="3">{{ old('keterangan', $klien->keterangan) }}</textarea>
                </div>
            </div>

            <p class="form-required-note mt-4">
                <span>*</span> Wajib diisi
            </p>

        </div>

        {{-- TOMBOL FORM --}}
        <div class="form-client-footer">

            <a href="{{ route('klien.index') }}"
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

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Pengaturan pilihan jenis bimbingan CB/PB
    const jenisBimbingan = document.getElementById('jenis_bimbingan');
    const bagianFotoPB = document.getElementById('bagian-foto-pb');

    function aturFormFoto() {
        if (jenisBimbingan.value === 'PB') {
            bagianFotoPB.style.display = 'block';
        } else {
            bagianFotoPB.style.display = 'none';
        }
    }

    jenisBimbingan.addEventListener('change', aturFormFoto);
    aturFormFoto();


    // Pratinjau foto baru
    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('preview-foto');

    inputFoto.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            previewFoto.src = '';
            previewFoto.style.display = 'none';
            return;
        }

        // Memeriksa format gambar
        const formatDiizinkan = [
            'image/jpeg',
            'image/png'
        ];

        if (!formatDiizinkan.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, atau PNG.');
            this.value = '';
            previewFoto.src = '';
            previewFoto.style.display = 'none';
            return;
        }

        // Memeriksa ukuran maksimal 2 MB
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            previewFoto.src = '';
            previewFoto.style.display = 'none';
            return;
        }

        // Menampilkan pratinjau foto
        const reader = new FileReader();

        reader.onload = function (event) {
            previewFoto.src = event.target.result;
            previewFoto.style.display = 'block';
        };

        reader.readAsDataURL(file);
    });

});
</script>
@endsection
