@extends('layouts.app')

@section('title', 'Dashboard - ThinkPas')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

    {{-- STATISTIK DASHBOARD --}}
    <section class="statistics-grid">

        {{-- TOTAL KLIEN --}}
        <a href="{{ route('klien.index') }}"
           class="stat-card dashboard-stat-link">

            <div class="stat-icon icon-blue">
                <i class="bi bi-people-fill"></i>
            </div>

            <div class="stat-information">
                <span>Total Klien</span>
                <strong>{{ $totalKlien }}</strong>
            </div>

        </a>

        {{-- KLIEN CB --}}
        <a href="{{ route('klien.index', ['jenis_bimbingan' => 'CB']) }}"
           class="stat-card dashboard-stat-link">

            <div class="stat-icon icon-light-blue">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div class="stat-information">
                <span>Klien CB</span>
                <strong>{{ $totalCB }}</strong>
            </div>

        </a>

        {{-- KLIEN PB --}}
        <a href="{{ route('klien.index', ['jenis_bimbingan' => 'PB']) }}"
           class="stat-card dashboard-stat-link">

            <div class="stat-icon icon-blue">
                <i class="bi bi-file-earmark-check"></i>
            </div>

            <div class="stat-information">
                <span>Klien PB</span>
                <strong>{{ $totalPB }}</strong>
            </div>

        </a>

        {{-- JADWAL HARI INI --}}
        <div class="stat-card">

            <div class="stat-icon icon-light-blue">
                <i class="bi bi-calendar3"></i>
            </div>

            <div class="stat-information">
                <span>Jadwal Hari Ini</span>
                <strong>{{ $jadwalHariIni }}</strong>
            </div>

        </div>

        {{-- SUDAH LAPOR --}}
        <div class="stat-card">

            <div class="stat-icon icon-green">
                <i class="bi bi-check-lg"></i>
            </div>

            <div class="stat-information">
                <span>Sudah Lapor</span>
                <strong>{{ $sudahLapor }}</strong>
            </div>

        </div>

        {{-- BELUM LAPOR --}}
        <div class="stat-card">

            <div class="stat-icon icon-red">
                <i class="bi bi-clock-history"></i>
            </div>

            <div class="stat-information">
                <span>Belum Lapor</span>
                <strong>{{ $belumLapor }}</strong>
            </div>

        </div>

    </section>


    {{-- KONTEN DASHBOARD --}}
    <section class="dashboard-widgets">

        {{-- JADWAL HARI INI --}}
        <div class="dashboard-panel schedule-panel">

            <div class="panel-heading">
                <h2>
                    <i class="bi bi-calendar-week"></i>
                    Jadwal Wajib Lapor Hari Ini
                </h2>
            </div>

            <div class="schedule-list">

                @forelse($daftarJadwalHariIni as $jadwal)

                    <div class="schedule-item">

                        <div class="client-icon">
                            <i class="bi bi-person"></i>
                        </div>

                        <span class="client-code">
                            {{ $jadwal->nomor_registrasi }}
                        </span>

                        <strong>
                            {{ $jadwal->nama_lengkap }}
                        </strong>

                        <span class="schedule-time">
                            <i class="bi bi-clock"></i>
                            {{ \Carbon\Carbon::parse($jadwal->jam_wajib_lapor)->format('H.i') }}
                        </span>

                    </div>

                @empty

                    <div class="empty-schedule">
                        <i class="bi bi-calendar-check"></i>
                        <p>Belum ada jadwal wajib lapor hari ini.</p>
                    </div>

                @endforelse

            </div>

            <div class="panel-footer">
                <span class="text-muted">
                    {{ $daftarJadwalHariIni->count() }} jadwal hari ini
                </span>
            </div>

        </div>


        {{-- GRAFIK STATUS PELAPORAN --}}
        <div class="dashboard-panel report-panel">

            <div class="panel-heading">
                <h2>
                    <i class="bi bi-file-earmark-text"></i>
                    Status Pelaporan Bulan Ini
                </h2>
            </div>

            <div class="chart-area">

                <div class="donut-chart"
                     style="background: {{ $warnaGrafik }};">

                    <div class="donut-hole"></div>

                </div>

                @if($totalPelaporan == 0)
                    <p class="text-muted text-center mt-3 mb-3">
                        Belum ada data pelaporan bulan ini.
                    </p>
                @endif

                <div class="chart-legend">

                    <div>
                        <span class="legend-dot legend-green"></span>
                        Hadir tepat waktu
                        <strong>{{ $tepatWaktu }}</strong>
                    </div>

                    <div>
                        <span class="legend-dot legend-red"></span>
                        Terlambat
                        <strong>{{ $terlambat }}</strong>
                    </div>

                    <div>
                        <span class="legend-dot legend-yellow"></span>
                        Tidak hadir
                        <strong>{{ $tidakHadir }}</strong>
                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
