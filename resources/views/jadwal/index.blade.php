@extends('layouts.app')

@section('title', 'Jadwal Wajib Lapor - ThinkPas')
@section('page-title', 'Jadwal Wajib Lapor')
@section('breadcrumb', 'Jadwal Wajib Lapor')

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


    {{-- KONTEN JADWAL --}}
    <section class="schedule-content">

        <div class="schedule-panel">

            {{-- JUDUL DAN TOMBOL TAMBAH --}}
            <div class="schedule-panel-header">
                <div>
                    <h5>Daftar Jadwal Wajib Lapor</h5>
                    <p>Kelola dan pantau jadwal wajib lapor klien.</p>
                </div>

                <a href="{{ route('jadwal.create') }}"
                   class="btn-add-schedule">
                    <i class="bi bi-plus-lg"></i>
                    Tambah Jadwal
                </a>
            </div>

            {{-- TAB TABEL DAN KALENDER --}}
            <div class="schedule-tabs">

                <button type="button"
                        id="tabTabel"
                        class="schedule-tab active"
                        onclick="tampilkanTab('tabel')">
                    <i class="bi bi-table"></i>
                    Tabel
                </button>

                <button type="button"
                        id="tabKalender"
                        class="schedule-tab"
                        onclick="tampilkanTab('kalender')">
                    <i class="bi bi-calendar3"></i>
                    Kalender
                </button>

            </div>

            {{-- TAB TABEL --}}
            <div id="kontenTabel">

                {{-- FILTER --}}
                <form action="{{ route('jadwal.index') }}"
                      method="GET"
                      class="schedule-filter">

                    <div class="filter-search">
                        <i class="bi bi-search"></i>

                        <input type="text"
                               name="search"
                               placeholder="Cari nama atau nomor registrasi klien..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="filter-item">
                        <input type="date"
                               name="tanggal"
                               value="{{ request('tanggal') }}"
                               aria-label="Filter tanggal">
                    </div>

                    <div class="filter-item">
                        <select name="pk"
                                aria-label="Filter pembimbing kemasyarakatan">

                            <option value="">Semua PK</option>

                            @foreach($dataPK as $pk)
                                <option value="{{ $pk->id }}"
                                    {{ request('pk') == $pk->id ? 'selected' : '' }}>
                                    {{ $pk->nama_pk }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="filter-item">
                        <select name="status" aria-label="Filter status">

                            <option value="">Semua Status</option>

                            <option value="aktif"
                                {{ request('status') == 'aktif' ? 'selected' : '' }}>
                                Terjadwal
                            </option>

                            <option value="dijadwalkan_ulang"
                                {{ request('status') == 'dijadwalkan_ulang' ? 'selected' : '' }}>
                                Dijadwalkan Ulang
                            </option>

                            <option value="dibatalkan"
                                {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>
                                Dibatalkan
                            </option>

                        </select>
                    </div>

                    <button type="submit" class="btn-filter">
                        Filter
                    </button>

                    <a href="{{ route('jadwal.index') }}"
                       class="btn-reset">
                        Reset
                    </a>

                </form>

                {{-- TABEL JADWAL --}}
                <div class="table-responsive">

                    <table class="schedule-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Klien</th>
                                <th>Nama PK</th>
                                <th>Tanggal & Waktu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($jadwal as $item)

                                <tr>

                                    <td>
                                        {{ $jadwal->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $item->klien->nama_lengkap }}
                                        </strong>

                                        <small class="table-subtitle">
                                            {{ $item->klien->nomor_registrasi }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $item->klien->pembimbingKemasyarakatan->nama_pk ?? '-' }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($item->tanggal_wajib_lapor)->translatedFormat('d F Y') }}

                                        <small class="table-subtitle">
                                            {{ substr($item->jam_wajib_lapor, 0, 5) }} WITA
                                        </small>
                                    </td>

                                    <td>

                                        @if($item->status_jadwal == 'aktif')

                                            <span class="status-badge status-active">
                                                Terjadwal
                                            </span>

                                        @elseif($item->status_jadwal == 'dijadwalkan_ulang')

                                            <span class="status-badge status-rescheduled">
                                                Dijadwalkan Ulang
                                            </span>

                                        @else

                                            <span class="status-badge status-cancelled">
                                                Dibatalkan
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <div class="schedule-actions">

                                            {{-- DETAIL --}}
                                            <a href="{{ route('jadwal.show', $item->id) }}"
                                               class="action-button action-detail"
                                               title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- EDIT --}}
                                            <a href="{{ route('jadwal.edit', $item->id) }}"
                                               class="action-button action-edit"
                                               title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            {{-- BATALKAN JADWAL --}}
                                            @if($item->status_jadwal == 'aktif')

                                                <form action="{{ route('jadwal.destroy', $item->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin membatalkan jadwal ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="action-button action-delete"
                                                            title="Batalkan jadwal">
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="empty-data">
                                        <i class="bi bi-calendar-x"></i>
                                        <p>Belum ada jadwal wajib lapor.</p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                <div class="schedule-pagination">
                    {{ $jadwal->links() }}
                </div>

            </div>

         
{{-- TAB KALENDER --}}
<div id="kontenKalender" hidden>

    <div class="calendar-container">

        {{-- HEADER KALENDER --}}
        <div class="calendar-header">

            <div>
                <h5>Kalender Wajib Lapor</h5>
                <p>Pantau jadwal wajib lapor klien setiap bulan.</p>
            </div>

            <div class="calendar-navigation">
                <button type="button" id="bulanSebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <strong id="labelBulan"></strong>

                <button type="button" id="bulanBerikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

        </div>

        {{-- KETERANGAN STATUS --}}
        <div class="calendar-legend">
            <span><i class="legend-active"></i> Terjadwal</span>
            <span><i class="legend-done"></i> Sudah Lapor</span>
            <span><i class="legend-cancelled"></i> Dibatalkan</span>
        </div>

        {{-- GRID KALENDER --}}
        <div class="calendar-grid" id="calendarGrid">

            <div>Min</div>
            <div>Sen</div>
            <div>Sel</div>
            <div>Rab</div>
            <div>Kam</div>
            <div>Jum</div>
            <div>Sab</div>

        </div>

        {{-- DETAIL TANGGAL --}}
        <div class="calendar-detail" id="calendarDetail">
            <h6>Detail Jadwal</h6>
            <p>Pilih tanggal untuk melihat jadwal wajib lapor.</p>
        </div>

    </div>

</div>
 
    </section>

{{-- DATA JADWAL UNTUK KALENDER --}}
@php
    $dataKalender = $jadwalKalender->map(function ($item) {
        return [
            'tanggal' => \Carbon\Carbon::parse($item->tanggal_wajib_lapor)->format('Y-m-d'),
            'jam' => substr($item->jam_wajib_lapor, 0, 5),
            'status' => $item->status_jadwal,
            'nama_klien' => $item->klien->nama_lengkap ?? 'Klien tidak ditemukan',
            'nomor_registrasi' => $item->klien->nomor_registrasi ?? '-',
        ];
    });
@endphp

<script>
    window.dataJadwalKalender = @json($dataKalender);
</script>

@endsection
