@extends('layouts.app')

@section('title', 'Detail Klien - ThinkPas')
@section('page-title', 'Detail Klien')
@section('breadcrumb', 'Data Klien / Detail Klien')

@section('content')

<div class="dashboard-panel detail-client-panel">

    {{-- HEADER DETAIL KLIEN --}}
    <div class="detail-client-heading">

        {{-- FOTO PROFIL KLIEN --}}
        <div class="detail-avatar"
             style="width: 100px; height: 100px; overflow: hidden;
                    border-radius: 50%; flex-shrink: 0;">

            @if($klien->foto)
                <img src="{{ route('klien.foto', $klien->id) }}"
                     alt="Foto {{ $klien->nama_lengkap }}"
                     style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <i class="bi bi-person-fill" style="font-size: 50px;"></i>
            @endif

        </div>

        <div class="detail-client-name">
            <h2>{{ $klien->nama_lengkap }}</h2>
            <span>{{ $klien->nomor_registrasi }}</span>
        </div>

        <div class="detail-status">
            @if($klien->status_klien == 'aktif')
                <span class="status-badge status-active">Aktif</span>
            @elseif($klien->status_klien == 'nonaktif')
                <span class="status-badge status-inactive">Nonaktif</span>
            @else
                <span class="status-badge status-finished">Selesai</span>
            @endif
        </div>

    </div>

    <div class="detail-client-body">

        {{-- JENIS BIMBINGAN --}}
        <div class="detail-section-title">
            <i class="bi bi-file-earmark-text"></i>
            Informasi Jenis Bimbingan
        </div>

        <div class="detail-grid">

            <div class="detail-field">
                <span>Jenis Bimbingan</span>
                <strong>
                    @if($klien->jenis_bimbingan == 'CB')
                        CB - Cuti Bersyarat
                    @elseif($klien->jenis_bimbingan == 'PB')
                        PB - Pembebasan Bersyarat
                    @else
                        -
                    @endif
                </strong>
            </div>

            <div class="detail-field">
                <span>Nomor Registrasi</span>
                <strong>{{ $klien->nomor_registrasi }}</strong>
            </div>

            <div class="detail-field">
                <span>Nomor SK</span>
                <strong>{{ $klien->nomor_sk ?: '-' }}</strong>
            </div>

            <div class="detail-field">
                <span>Asal UPT</span>
                <strong>{{ $klien->asal_upt ?: '-' }}</strong>
            </div>

        </div>

        {{-- INFORMASI IDENTITAS --}}
        <div class="detail-section-title mt-4">
            <i class="bi bi-person-vcard"></i>
            Informasi Identitas
        </div>

        <div class="detail-grid">

            <div class="detail-field">
                <span>Nama Lengkap</span>
                <strong>{{ $klien->nama_lengkap }}</strong>
            </div>

            <div class="detail-field">
                <span>Umur</span>
                <strong>
                    {{ $klien->umur !== null ? $klien->umur . ' tahun' : '-' }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Jenis Kelamin</span>
                <strong>
                    {{ $klien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Pendidikan</span>
                <strong>{{ $klien->pendidikan ?: '-' }}</strong>
            </div>

            <div class="detail-field">
                <span>Pekerjaan</span>
                <strong>{{ $klien->pekerjaan ?: '-' }}</strong>
            </div>

            <div class="detail-field">
                <span>Nomor WhatsApp</span>
                <strong>{{ $klien->nomor_whatsapp ?: '-' }}</strong>
            </div>

        </div>

        {{-- INFORMASI PERKARA --}}
        <div class="detail-section-title mt-4">
            <i class="bi bi-clipboard-data"></i>
            Informasi Perkara
        </div>

        <div class="detail-grid">

            <div class="detail-field">
                <span>Tindak Pidana</span>
                <strong>{{ $klien->tindak_pidana ?: '-' }}</strong>
            </div>

            <div class="detail-field">
                <span>Lama Pidana</span>
                <strong>{{ $klien->lama_pidana ?: '-' }}</strong>
            </div>

        </div>

        {{-- INFORMASI PEMBIMBINGAN --}}
        <div class="detail-section-title mt-4">
            <i class="bi bi-clipboard-check"></i>
            Informasi Pembimbingan
        </div>

        <div class="detail-grid">

            <div class="detail-field">
                <span>Pembimbing Kemasyarakatan</span>
                <strong>
                    {{ $klien->pembimbingKemasyarakatan->nama_pk ?? '-' }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Tanggal Penerimaan</span>
                <strong>
                    {{ $klien->tanggal_penerimaan?->format('d-m-Y') ?? '-' }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Tanggal Bimbingan</span>
                <strong>
                    {{ $klien->tanggal_mulai_pembimbingan?->format('d-m-Y') ?? '-' }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Tanggal Berakhir / Akhir Bimbingan</span>
                <strong>
                    {{ $klien->tanggal_berakhir?->format('d-m-Y') ?? '-' }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Status Klien</span>
                <strong>
                    @if($klien->status_klien == 'aktif')
                        Aktif
                    @elseif($klien->status_klien == 'nonaktif')
                        Nonaktif
                    @else
                        Selesai
                    @endif
                </strong>
            </div>

        </div>

        {{-- INFORMASI ALAMAT --}}
        <div class="detail-section-title mt-4">
            <i class="bi bi-geo-alt"></i>
            Informasi Alamat
        </div>

        <div class="detail-grid">

            <div class="detail-field detail-full">
                <span>Alamat Lengkap</span>
                <strong>{{ $klien->alamat ?: '-' }}</strong>
            </div>

            <div class="detail-field">
                <span>Kabupaten/Kota</span>
                <strong>{{ $klien->kabupaten_kota ?: '-' }}</strong>
            </div>

            <div class="detail-field">
                <span>Kecamatan</span>
                <strong>{{ $klien->kecamatan ?: '-' }}</strong>
            </div>

            <div class="detail-field">
                <span>Kelurahan</span>
                <strong>{{ $klien->kelurahan ?: '-' }}</strong>
            </div>

        </div>

        {{-- FOTO KLIEN --}}
        <div class="detail-section-title mt-4">
            <i class="bi bi-image"></i>
            Foto Klien
        </div>

        <div class="detail-grid">
            <div class="detail-field detail-full">
                <span>Foto Dokumentasi Klien</span>

                @if($klien->foto)
                    <div class="mt-2">
                        <img src="{{ route('klien.foto', $klien->id) }}"
                             alt="Foto {{ $klien->nama_lengkap }}"
                             style="width: 220px;
                                    height: 260px;
                                    object-fit: cover;
                                    border-radius: 12px;
                                    border: 1px solid #DBE2EF;">

                        <div class="mt-2">
                            <a href="{{ route('klien.foto', $klien->id) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                                Lihat Foto Ukuran Penuh
                            </a>
                        </div>
                    </div>
                @else
                    <div class="mt-2 text-muted">
                        <i class="bi bi-image" style="font-size: 40px;"></i>
                        <p class="mb-0">Foto klien belum tersedia.</p>
                    </div>
                @endif
            </div>

            {{-- LINK FOTO TAMBAHAN KHUSUS PB --}}
            @if($klien->jenis_bimbingan == 'PB')
                <div class="detail-field detail-full mt-3">
                    <span>Link Foto Tambahan</span>

                    @if($klien->link_foto)
                        <strong>
                            <a href="{{ $klien->link_foto }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <i class="bi bi-box-arrow-up-right"></i>
                                Lihat Link Foto
                            </a>
                        </strong>
                    @else
                        <strong>-</strong>
                    @endif
                </div>
            @endif
        </div>

        {{-- KETERANGAN --}}
        <div class="detail-section-title mt-4">
            <i class="bi bi-card-text"></i>
            Keterangan Tambahan
        </div>

        <div class="detail-grid">
            <div class="detail-field detail-full">
                <span>Keterangan</span>
                <strong>{{ $klien->keterangan ?: '-' }}</strong>
            </div>
        </div>

        {{-- INFORMASI DATA --}}
        <div class="detail-section-title mt-4">
            <i class="bi bi-clock-history"></i>
            Informasi Data
        </div>

        <div class="detail-grid">

            <div class="detail-field">
                <span>Tanggal Ditambahkan</span>
                <strong>
                    {{ $klien->created_at?->format('d-m-Y H:i') ?? '-' }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Terakhir Diperbarui</span>
                <strong>
                    {{ $klien->updated_at?->format('d-m-Y H:i') ?? '-' }}
                </strong>
            </div>

        </div>

    </div>

    {{-- TOMBOL AKSI --}}
    <div class="detail-client-footer">

        <a href="{{ route('klien.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <a href="{{ route('klien.edit', $klien->id) }}"
           class="btn btn-primary">
            <i class="bi bi-pencil-square"></i>
            Edit Data Klien
        </a>

    </div>

</div>

@endsection