@extends('layouts.app')

@section('title', 'Tambah Klien - ThinkPas')
@section('page-title', 'Tambah Klien')
@section('breadcrumb', 'Data Klien / Tambah Klien')

@section('content')

<div class="dashboard-panel form-client-panel">

    {{-- JUDUL FORM --}}
    <div class="form-client-heading">
        <div>
            <h2>
                <i class="bi bi-person-plus"></i>
                Formulir Data Klien
            </h2>
            <p>Lengkapi informasi klien dengan benar.</p>
        </div>
    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
        <div class="alert alert-danger mx-4">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('klien.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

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
                        <option value="CB" @selected(old('jenis_bimbingan') == 'CB')>
                            CB - Cuti Bersyarat
                        </option>
                        <option value="PB" @selected(old('jenis_bimbingan') == 'PB')>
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
                           value="{{ old('nomor_registrasi') }}"
                           placeholder="Masukkan nomor registrasi"
                           maxlength="50"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nomor SK</label>
                    <input type="text"
                           name="nomor_sk"
                           class="form-control"
                           value="{{ old('nomor_sk') }}"
                           placeholder="Masukkan nomor SK"
                           maxlength="100">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Asal UPT</label>
                    <input type="text"
                           name="asal_upt"
                           class="form-control"
                           value="{{ old('asal_upt') }}"
                           placeholder="Masukkan asal UPT"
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
                           value="{{ old('nama_lengkap') }}"
                           placeholder="Masukkan nama lengkap"
                           maxlength="150"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Umur</label>
                    <input type="number"
                           name="umur"
                           class="form-control"
                           value="{{ old('umur') }}"
                           placeholder="Masukkan umur"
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
                        <option value="L" @selected(old('jenis_kelamin') == 'L')>
                            Laki-laki
                        </option>
                        <option value="P" @selected(old('jenis_kelamin') == 'P')>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Pendidikan</label>
                    <input type="text"
                           name="pendidikan"
                           class="form-control"
                           value="{{ old('pendidikan') }}"
                           placeholder="Contoh: SMA/SMK">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Pekerjaan</label>
                    <input type="text"
                           name="pekerjaan"
                           class="form-control"
                           value="{{ old('pekerjaan') }}"
                           placeholder="Masukkan pekerjaan">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Nomor WhatsApp <span>*</span>
                    </label>
                    <input type="tel"
                           name="nomor_whatsapp"
                           class="form-control"
                           value="{{ old('nomor_whatsapp') }}"
                           placeholder="Contoh: 081234567890"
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
                           value="{{ old('tindak_pidana') }}"
                           placeholder="Masukkan tindak pidana">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lama Pidana</label>
                    <input type="text"
                           name="lama_pidana"
                           class="form-control"
                           value="{{ old('lama_pidana') }}"
                           placeholder="Contoh: 2 tahun 6 bulan">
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
                                @selected(old('pk_id') == $pk->id)>
                                {{ $pk->nama_pk }}
                            </option>
                        @endforeach
                    </select>

                    @if($dataPK->isEmpty())
                        <small class="text-danger">
                            Belum ada data PK. Tambahkan data PK terlebih dahulu.
                        </small>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Tanggal Penerimaan
                    </label>
                    <input type="date"
                           name="tanggal_penerimaan"
                           class="form-control"
                           value="{{ old('tanggal_penerimaan') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Tanggal Bimbingan <span>*</span>
                    </label>
                    <input type="date"
                           name="tanggal_mulai_pembimbingan"
                           class="form-control"
                           value="{{ old('tanggal_mulai_pembimbingan') }}"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Tanggal Berakhir / Akhir Bimbingan
                    </label>
                    <input type="date"
                           name="tanggal_berakhir"
                           class="form-control"
                           value="{{ old('tanggal_berakhir') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Status Klien <span>*</span>
                    </label>
                    <select name="status_klien"
                            class="form-select"
                            required>
                        <option value="">Pilih status klien</option>
                        <option value="aktif" @selected(old('status_klien') == 'aktif')>
                            Aktif
                        </option>
                        <option value="nonaktif" @selected(old('status_klien') == 'nonaktif')>
                            Nonaktif
                        </option>
                        <option value="selesai" @selected(old('status_klien') == 'selesai')>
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
                              placeholder="Masukkan alamat lengkap"
                              required>{{ old('alamat') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kabupaten/Kota</label>
                    <input type="text"
                           name="kabupaten_kota"
                           class="form-control"
                           value="{{ old('kabupaten_kota') }}"
                           placeholder="Masukkan kabupaten/kota">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kecamatan</label>
                    <input type="text"
                           name="kecamatan"
                           class="form-control"
                           value="{{ old('kecamatan') }}"
                           placeholder="Masukkan kecamatan">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelurahan</label>
                    <input type="text"
                           name="kelurahan"
                           class="form-control"
                           value="{{ old('kelurahan') }}"
                           placeholder="Masukkan kelurahan">
                </div>

            </div>

{{-- FOTO KLIEN --}}
<div class="form-section-title mt-4">
    Foto Klien
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Pilih Foto Klien</label>

        <input type="file"
               name="foto"
               id="foto"
               class="form-control"
               accept="image/jpeg,image/png,image/jpg">

        <small class="text-muted">
            Pilih foto dari perangkat atau ambil langsung menggunakan webcam.
            Format JPG, JPEG, PNG. Maksimal 2 MB.
        </small>

        <div class="mt-3 d-flex flex-wrap gap-2">
            <button type="button"
                    id="btn-buka-kamera"
                    class="btn btn-primary">
                <i class="bi bi-camera"></i>
                Buka Kamera
            </button>

            <button type="button"
                    id="btn-ambil-foto"
                    class="btn btn-success"
                    style="display:none;">
                <i class="bi bi-camera-fill"></i>
                Ambil Foto
            </button>

            <button type="button"
                    id="btn-matikan-kamera"
                    class="btn btn-secondary"
                    style="display:none;">
                <i class="bi bi-camera-video-off"></i>
                Matikan Kamera
            </button>
        </div>

        <div id="pesan-kamera" class="mt-2"></div>
    </div>

    <div class="col-md-6">
        <label class="form-label">Pratinjau Kamera</label>

        <div id="area-kamera" style="display:none;">
            <video id="kamera-klien"
                   autoplay
                   playsinline
                   style="width:100%; max-width:400px;
                          border-radius:10px; background:#000;">
            </video>
        </div>

        <label class="form-label mt-3">Pratinjau Foto</label>

        <div>
            <img id="preview-foto"
                 src=""
                 alt="Pratinjau foto klien"
                 style="display:none; width:180px; height:180px;
                        object-fit:cover; border-radius:10px;">
        </div>

        <canvas id="canvas-foto" style="display:none;"></canvas>
    </div>
</div>

            {{-- LINK FOTO KHUSUS PB --}}
            <div id="bagian-foto-pb"
                 class="mt-4"
                 style="{{ old('jenis_bimbingan') == 'PB' ? '' : 'display: none;' }}">

                <div class="form-section-title">
                    Informasi Foto Klien (PB)
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Link Foto</label>
                        <input type="text"
                               name="link_foto"
                               class="form-control"
                               value="{{ old('link_foto') }}"
                               placeholder="Masukkan link foto klien">
                        <small class="text-muted">
                            Isi jika tersedia. Gunakan tautan foto yang dapat diakses petugas.
                        </small>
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
                              rows="3"
                              placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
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

            <button type="reset"
                    class="btn btn-outline-secondary">
                Reset
            </button>

            <button type="submit"
                    class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Klien
            </button>

        </div>

    </form>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // 1. PENGATURAN JENIS BIMBINGAN CB/PB
    // =====================================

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


    // =====================================
    // 2. ELEMEN FOTO
    // =====================================

    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('preview-foto');

    const video = document.getElementById('kamera-klien');
    const canvas = document.getElementById('canvas-foto');

    const areaKamera = document.getElementById('area-kamera');

    const btnBuka = document.getElementById('btn-buka-kamera');
    const btnAmbil = document.getElementById('btn-ambil-foto');
    const btnMatikan = document.getElementById('btn-matikan-kamera');

    const pesanKamera = document.getElementById('pesan-kamera');

    let streamKamera = null;


    // =====================================
    // 3. FUNGSI PRATINJAU FOTO
    // =====================================

    function tampilkanPreview(file) {

        if (!file) {
            previewFoto.src = '';
            previewFoto.style.display = 'none';
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('File harus berupa gambar.');
            inputFoto.value = '';
            previewFoto.src = '';
            previewFoto.style.display = 'none';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            inputFoto.value = '';
            previewFoto.src = '';
            previewFoto.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            previewFoto.src = event.target.result;
            previewFoto.style.display = 'block';
        };

        reader.readAsDataURL(file);
    }

    inputFoto.addEventListener('change', function () {
        const file = this.files[0];

        // Jika petugas memilih file baru,
        // hentikan kamera yang sedang berjalan.
        matikanKamera();

        tampilkanPreview(file);
    });


    // =====================================
    // 4. MEMBUKA WEBCAM
    // =====================================

    btnBuka.addEventListener('click', async function () {

        pesanKamera.textContent = '';
        pesanKamera.className = 'mt-2 text-danger';

        if (!navigator.mediaDevices ||
            !navigator.mediaDevices.getUserMedia) {

            pesanKamera.textContent =
                'Browser tidak mendukung kamera. Gunakan localhost atau HTTPS dan browser terbaru.';

            return;
        }

        try {

            streamKamera = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user',
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                },
                audio: false
            });

            video.srcObject = streamKamera;

            areaKamera.style.display = 'block';

            btnBuka.style.display = 'none';
            btnAmbil.style.display = 'inline-block';
            btnMatikan.style.display = 'inline-block';

            pesanKamera.textContent =
                'Kamera berhasil dibuka. Silakan ambil foto.';

            pesanKamera.className = 'mt-2 text-success';

        } catch (error) {

            console.error('Kesalahan kamera:', error);

            if (error.name === 'NotAllowedError') {
                pesanKamera.textContent =
                    'Akses kamera ditolak. Izinkan penggunaan kamera melalui pengaturan browser.';
            } else if (error.name === 'NotFoundError') {
                pesanKamera.textContent =
                    'Webcam tidak ditemukan. Periksa sambungan kamera laptop.';
            } else {
                pesanKamera.textContent =
                    'Kamera gagal dibuka. Pastikan webcam tidak digunakan aplikasi lain.';
            }
        }
    });


    // =====================================
    // 5. MENGAMBIL FOTO DARI WEBCAM
    // =====================================

    btnAmbil.addEventListener('click', function () {

        if (!streamKamera) {
            return;
        }

        const lebar = video.videoWidth;
        const tinggi = video.videoHeight;

        if (!lebar || !tinggi) {
            pesanKamera.textContent =
                'Kamera belum siap. Silakan tunggu sebentar.';
            return;
        }

        const batasLebar = 1280;
        const skala = Math.min(1, batasLebar / lebar);

        canvas.width = Math.round(lebar * skala);
        canvas.height = Math.round(tinggi * skala);

        const context = canvas.getContext('2d');

        context.drawImage(
            video,
            0,
            0,
            canvas.width,
            canvas.height
        );

        canvas.toBlob(function (blob) {

            if (!blob) {
                pesanKamera.textContent =
                    'Gagal mengambil foto. Silakan coba kembali.';
                return;
            }

            const fileFoto = new File(
                [blob],
                'foto-klien-' + Date.now() + '.jpg',
                {
                    type: 'image/jpeg'
                }
            );

            // Masukkan hasil kamera ke input file Laravel.
            const dataTransfer = new DataTransfer();

            dataTransfer.items.add(fileFoto);

            inputFoto.files = dataTransfer.files;

            // Tampilkan pratinjau foto.
            tampilkanPreview(fileFoto);

            // Hentikan webcam setelah foto diambil.
            matikanKamera();

            pesanKamera.textContent =
                'Foto berhasil diambil. Periksa pratinjau sebelum menyimpan.';

            pesanKamera.className = 'mt-2 text-success';

        }, 'image/jpeg', 0.80);
    });


    // =====================================
    // 6. MEMATIKAN WEBCAM
    // =====================================

    function matikanKamera() {

        if (streamKamera) {

            streamKamera.getTracks().forEach(function (track) {
                track.stop();
            });

            streamKamera = null;
        }

        video.srcObject = null;

        areaKamera.style.display = 'none';

        btnBuka.style.display = 'inline-block';
        btnAmbil.style.display = 'none';
        btnMatikan.style.display = 'none';
    }

    btnMatikan.addEventListener('click', function () {

        matikanKamera();

        pesanKamera.textContent =
            'Kamera berhasil dimatikan.';

        pesanKamera.className = 'mt-2 text-muted';
    });


    // =====================================
    // 7. RESET FORM
    // =====================================

    const form = inputFoto.closest('form');

    form.addEventListener('reset', function () {

        matikanKamera();

        setTimeout(function () {
            previewFoto.src = '';
            previewFoto.style.display = 'none';

            pesanKamera.textContent = '';
        }, 0);
    });


    // Matikan webcam ketika halaman ditinggalkan.
    window.addEventListener('beforeunload', function () {
        matikanKamera();
    });

});
</script>

@endsection
