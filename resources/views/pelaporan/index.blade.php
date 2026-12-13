@extends('layouts.app')

@section('title', 'Pelaporan - ThinkPas')
@section('page-title', 'Pelaporan')
@section('breadcrumb', 'Pelaporan')

@section('content')

<div class="reporting-page">

    {{-- Ringkasan Pelaporan --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="report-summary-card">
                <div class="report-summary-icon total">
                    <i class="bi bi-clipboard-data"></i>
                </div>
                <div>
                    <p>Total Pelaporan</p>
                    <h3>{{ $totalPelaporan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="report-summary-card">
                <div class="report-summary-icon tepat">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <p>Tepat Waktu</p>
                    <h3>{{ $tepatWaktu }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="report-summary-card">
                <div class="report-summary-icon terlambat">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <p>Terlambat</p>
                    <h3>{{ $terlambat }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="report-summary-card">
                <div class="report-summary-icon tidak-hadir">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <p>Tidak Hadir</p>
                    <h3>{{ $tidakHadir }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Riwayat Pelaporan --}}
    <div class="reporting-table-panel">

        <div class="reporting-heading">
    <div>
        <h5>Riwayat Pelaporan Klien</h5>
        <p>Daftar hasil wajib lapor yang telah dicatat oleh petugas.</p>
    </div>

    <a href="{{ route('pelaporan.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg"></i> Tambah Pelaporan
    </a>
    </div>

        {{-- Filter --}}
        <form action="{{ route('pelaporan.index') }}" method="GET">
            <div class="row g-2 mb-3">

                <div class="col-md-4">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau nomor registrasi..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="tepat_waktu" {{ request('status') == 'tepat_waktu' ? 'selected' : '' }}>
                            Tepat Waktu
                        </option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>
                            Terlambat
                        </option>
                        <option value="tidak_hadir" {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}>
                            Tidak Hadir
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="date" name="tanggal_mulai"
                        class="form-control"
                        value="{{ request('tanggal_mulai') }}"
                        title="Tanggal mulai">
                </div>

                <div class="col-md-2">
                    <input type="date" name="tanggal_akhir"
                        class="form-control"
                        value="{{ request('tanggal_akhir') }}"
                        title="Tanggal akhir">
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('pelaporan.index') }}" class="btn btn-light">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>
        </form>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table align-middle reporting-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Klien</th>
                        <th>Tanggal Wajib Lapor</th>
                        <th>Tanggal Pelaporan</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayat as $index => $item)
                        <tr>
                            <td>{{ $riwayat->firstItem() + $index }}</td>

                            <td>
                                <strong>{{ $item->jadwal->klien->nama_lengkap ?? '-' }}</strong>
                                <small class="d-block text-muted">
                                    {{ $item->jadwal->klien->nomor_registrasi ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $item->jadwal->tanggal_wajib_lapor
                                    ? $item->jadwal->tanggal_wajib_lapor->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_pelaporan_aktual
                                    ? $item->tanggal_pelaporan_aktual->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                @if($item->status_pelaporan == 'tepat_waktu')
                                    <span class="badge bg-success">Tepat Waktu</span>
                                @elseif($item->status_pelaporan == 'terlambat')
                                    <span class="badge bg-warning text-dark">Terlambat</span>
                                @else
                                    <span class="badge bg-danger">Tidak Hadir</span>
                                @endif
                            </td>

                            <td>{{ $item->petugas->name ?? '-' }}</td>

                            <td>{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox fs-3 d-block mb-2 text-muted"></i>
                                Belum ada riwayat pelaporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $riwayat->links() }}
        </div>

    </div>
</div>

@endsection
