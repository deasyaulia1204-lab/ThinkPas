@extends('layouts.app')

@section('title', 'Pengingat - ThinkPas')
@section('page-title', 'Pengingat')
@section('breadcrumb', 'Beranda / Pengingat')

@section('content')

<div class="pengingat-page">

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-4 col-md-4">
            <div class="pengingat-stat-card">
                <div class="pengingat-stat-icon icon-blue">
                    <i class="bi bi-bell"></i>
                </div>
                <div>
                    <span>Perlu Diingatkan</span>
                    <h3>{{ $perluDiingatkan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4">
            <div class="pengingat-stat-card">
                <div class="pengingat-stat-icon icon-green">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div>
                    <span>Jadwal Hari Ini</span>
                    <h3>{{ $jadwalHariIni }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4">
            <div class="pengingat-stat-card">
                <div class="pengingat-stat-icon icon-orange">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div>
                    <span>Jadwal Mendatang</span>
                    <h3>{{ $jadwalMendatang }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR PENGINGAT --}}
    <div class="pengingat-card">

        <div class="pengingat-card-header">
            <div>
                <h5>
                    <i class="bi bi-whatsapp"></i>
                    Daftar Pengingat Wajib Lapor
                </h5>
                <p>
                    Kelola dan siapkan pengingat jadwal wajib lapor untuk klien dan pembimbing kemasyarakatan.
                </p>
            </div>
        </div>

        <div class="pengingat-card-body">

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

            {{-- PENCARIAN --}}
            <form action="{{ route('pengingat.index') }}" method="GET"
                  class="pengingat-filter mb-4">

                <div class="pengingat-search">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau nomor registrasi klien..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="pengingat-date">
                    <i class="bi bi-calendar3"></i>
                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="{{ request('tanggal') }}"
                    >
                </div>

                <button type="submit" class="btn pengingat-btn-search">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                <a href="{{ route('pengingat.index') }}"
                   class="btn pengingat-btn-reset">
                    Reset
                </a>

            </form>

            {{-- TABEL --}}
            <div class="pengingat-table-wrapper">

                <table class="table pengingat-table align-middle">

                    <thead>
                        <tr>
                            <th width="55">No.</th>
                            <th>Data Klien</th>
                            <th>Pembimbing Kemasyarakatan</th>
                            <th>Jadwal Wajib Lapor</th>
                            <th class="text-center">WhatsApp Klien</th>
                            <th class="text-center">WhatsApp PK</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($jadwal as $item)

                            @php
                                $klien = $item->klien;
                                $pk = $klien?->pembimbingKemasyarakatan;
                            @endphp

                            <tr>

                                <td>
                                    {{ $jadwal->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($klien)
                                        <div class="pengingat-person">
                                            <div class="pengingat-avatar">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $klien->nama_lengkap }}</strong>
                                                <small>{{ $klien->nomor_registrasi }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-danger">Data klien tidak ditemukan</span>
                                    @endif
                                </td>

                                <td>
                                    @if($pk)
                                        <div class="pengingat-person">
                                            <div class="pengingat-avatar avatar-pk">
                                                <i class="bi bi-person-badge"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $pk->nama_pk }}</strong>
                                                <small>
                                                    {{ $pk->nomor_whatsapp ?: 'Nomor belum tersedia' }}
                                                </small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">Belum ditentukan</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="pengingat-date-info">
                                        <strong>
                                            {{ \Carbon\Carbon::parse($item->tanggal_wajib_lapor)->translatedFormat('d M Y') }}
                                        </strong>
                                        <span>
                                            <i class="bi bi-clock"></i>
                                            {{ substr((string) $item->jam_wajib_lapor, 0, 5) }} WITA
                                        </span>
                                    </div>
                                </td>

                                <td class="text-center">
                                    @if($klien && $klien->nomor_whatsapp)
                                        <form
                                            action="{{ route('pengingat.whatsapp', [$item->id, 'klien']) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            <button
                                                type="submit"
                                                class="btn pengingat-btn-wa"
                                                onclick="return confirm('Siapkan pesan WhatsApp untuk klien ini?')"
                                            >
                                                <i class="bi bi-whatsapp"></i>
                                                Klien
                                            </button>
                                        </form>
                                    @else
                                        <span class="pengingat-badge-empty">Nomor kosong</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($pk && $pk->nomor_whatsapp)
                                        <form
                                            action="{{ route('pengingat.whatsapp', [$item->id, 'pk']) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            <button
                                                type="submit"
                                                class="btn pengingat-btn-wa"
                                                onclick="return confirm('Siapkan pesan WhatsApp untuk PK ini?')"
                                            >
                                                <i class="bi bi-whatsapp"></i>
                                                PK
                                            </button>
                                        </form>
                                    @else
                                        <span class="pengingat-badge-empty">Nomor kosong</span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="pengingat-empty">
                                        <div class="pengingat-empty-icon">
                                            <i class="bi bi-calendar2-x"></i>
                                        </div>
                                        <h6>Belum Ada Jadwal Wajib Lapor</h6>
                                        <p>
                                            Jadwal yang sesuai dengan pencarian belum tersedia.
                                            Silakan tambahkan jadwal atau ubah filter pencarian.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="pengingat-pagination">

                <small>
                    Menampilkan {{ $jadwal->firstItem() ?? 0 }}
                    sampai {{ $jadwal->lastItem() ?? 0 }}
                    dari {{ $jadwal->total() }} jadwal
                </small>

                {{ $jadwal->links() }}

            </div>

            {{-- INFORMASI --}}
            <div class="pengingat-info">
                <i class="bi bi-info-circle"></i>
                <div>
                    <strong>Informasi Pengiriman WhatsApp</strong>
                    <p>
                        Sistem menyiapkan pesan dan membuka WhatsApp.
                        Petugas tetap perlu menekan tombol Kirim secara manual.
                    </p>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection
