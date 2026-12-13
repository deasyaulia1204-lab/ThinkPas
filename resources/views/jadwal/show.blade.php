@extends('layouts.app')

@section('title', 'Detail Jadwal - ThinkPas')
@section('page-title', 'Detail Jadwal Wajib Lapor')
@section('breadcrumb', 'Jadwal Wajib Lapor / Detail Jadwal')

@section('content')

<div class="dashboard-panel detail-client-panel">

    {{-- HEADER DETAIL --}}
    <div class="detail-client-heading">

        <div class="detail-avatar">
            <i class="bi bi-calendar-check"></i>
        </div>

        <div class="detail-client-name">
            <h2>{{ $jadwal->klien->nama_lengkap }}</h2>
            <span>{{ $jadwal->klien->nomor_registrasi }}</span>
        </div>

        <div class="detail-status">
            @if($jadwal->status_jadwal == 'aktif')
                <span class="status-badge status-active">Terjadwal</span>
            @elseif($jadwal->status_jadwal == 'dijadwalkan_ulang')
                <span class="status-badge status-inactive">Dijadwalkan Ulang</span>
            @else
                <span class="status-badge status-finished">Dibatalkan</span>
            @endif
        </div>

    </div>

    <div class="detail-client-body">

        {{-- INFORMASI KLIEN --}}
        <div class="detail-section-title">
            <i class="bi bi-person-vcard"></i>
            Informasi Klien
        </div>

        <div class="detail-grid">

            <div class="detail-field">
                <span>Nomor Registrasi</span>
                <strong>{{ $jadwal->klien->nomor_registrasi }}</strong>
            </div>

            <div class="detail-field">
                <span>Nama Klien</span>
                <strong>{{ $jadwal->klien->nama_lengkap }}</strong>
            </div>

            <div class="detail-field">
                <span>Pembimbing Kemasyarakatan</span>
                <strong>
                    {{ $jadwal->klien->pembimbingKemasyarakatan->nama_pk ?? '-' }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Nomor WhatsApp</span>
                <strong>{{ $jadwal->klien->nomor_whatsapp }}</strong>
            </div>

        </div>

        {{-- INFORMASI JADWAL --}}
        <div class="detail-section-title mt-4">
            <i class="bi bi-calendar-week"></i>
            Informasi Jadwal
        </div>

        <div class="detail-grid">

            <div class="detail-field">
                <span>Tanggal Wajib Lapor</span>
                <strong>
                    {{ \Carbon\Carbon::parse($jadwal->tanggal_wajib_lapor)->translatedFormat('d F Y') }}
                </strong>
            </div>

            <div class="detail-field">
                <span>Jam Wajib Lapor</span>
                <strong>
                    {{ substr($jadwal->jam_wajib_lapor, 0, 5) }} WITA
                </strong>
            </div>

            <div class="detail-field">
                <span>Dibuat Oleh</span>
                <strong>{{ $jadwal->pembuat->name ?? '-' }}</strong>
            </div>

            <div class="detail-field">
                <span>Tanggal Dibuat</span>
                <strong>
                    {{ $jadwal->created_at->format('d-m-Y H:i') }}
                </strong>
            </div>

            <div class="detail-field detail-full">
                <span>Keterangan</span>
                <strong>{{ $jadwal->keterangan ?: '-' }}</strong>
            </div>

        </div>

        {{-- RIWAYAT PENJADWALAN --}}
        @if($jadwal->jadwalSebelumnya || $jadwal->jadwalPengganti->isNotEmpty())

            <div class="detail-section-title mt-4">
                <i class="bi bi-clock-history"></i>
                Riwayat Penjadwalan
            </div>

            @if($jadwal->jadwalSebelumnya)

                <div class="detail-field mb-3">
                    <span>Jadwal Sebelumnya</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($jadwal->jadwalSebelumnya->tanggal_wajib_lapor)->translatedFormat('d F Y') }}
                        -
                        {{ substr($jadwal->jadwalSebelumnya->jam_wajib_lapor, 0, 5) }} WITA
                    </strong>
                </div>

            @endif

            @if($jadwal->jadwalPengganti->isNotEmpty())

                <div class="detail-field">
                    <span>Jadwal Pengganti</span>

                    @foreach($jadwal->jadwalPengganti as $pengganti)

                        <strong class="d-block mb-2">
                            {{ \Carbon\Carbon::parse($pengganti->tanggal_wajib_lapor)->translatedFormat('d F Y') }}
                            -
                            {{ substr($pengganti->jam_wajib_lapor, 0, 5) }} WITA
                        </strong>

                    @endforeach

                </div>

            @endif

        @endif

    </div>

    {{-- TOMBOL AKSI --}}
    <div class="detail-client-footer">

        <a href="{{ route('jadwal.index') }}"
           class="btn btn-light">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        @if($jadwal->status_jadwal == 'aktif')

            <a href="{{ route('jadwal.edit', $jadwal->id) }}"
               class="btn btn-primary">
                <i class="bi bi-pencil-square"></i>
                Edit Jadwal
            </a>

        @endif

    </div>

</div>

@endsection
