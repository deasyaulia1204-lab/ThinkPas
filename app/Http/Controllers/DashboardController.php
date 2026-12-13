<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();
        $awalBulan = Carbon::now()->startOfMonth();
        $akhirBulan = Carbon::now()->endOfMonth();

        // STATISTIK KLIEN
        $totalKlien = DB::table('klien')->count();

        $totalCB = DB::table('klien')
            ->where('jenis_bimbingan', 'CB')
            ->count();

        $totalPB = DB::table('klien')
            ->where('jenis_bimbingan', 'PB')
            ->count();

        // JADWAL WAJIB LAPOR HARI INI
        $jadwalHariIni = DB::table('jadwal_wajib_lapor')
            ->whereDate('tanggal_wajib_lapor', $hariIni)
            ->where('status_jadwal', 'aktif')
            ->count();

        // SUDAH LAPOR BULAN INI
        $sudahLapor = DB::table('riwayat_pelaporan')
            ->where('status_catatan', 'berlaku')
            ->whereIn('status_pelaporan', ['tepat_waktu', 'terlambat'])
            ->whereBetween('created_at', [$awalBulan, $akhirBulan])
            ->count();

        // BELUM LAPOR: JADWAL AKTIF YANG SUDAH JATUH TEMPO
        // DAN BELUM MEMILIKI CATATAN PELAPORAN BERLAKU
        $belumLapor = DB::table('jadwal_wajib_lapor')
            ->where('status_jadwal', 'aktif')
            ->whereDate('tanggal_wajib_lapor', '>=', $awalBulan)
            ->whereDate('tanggal_wajib_lapor', '<=', $hariIni)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('riwayat_pelaporan')
                    ->whereColumn(
                        'riwayat_pelaporan.jadwal_id',
                        'jadwal_wajib_lapor.id'
                    )
                    ->where('riwayat_pelaporan.status_catatan', 'berlaku');
            })
            ->count();

        // DAFTAR JADWAL HARI INI
        $daftarJadwalHariIni = DB::table('jadwal_wajib_lapor')
            ->join('klien', 'jadwal_wajib_lapor.klien_id', '=', 'klien.id')
            ->whereDate('jadwal_wajib_lapor.tanggal_wajib_lapor', $hariIni)
            ->where('jadwal_wajib_lapor.status_jadwal', 'aktif')
            ->orderBy('jadwal_wajib_lapor.jam_wajib_lapor')
            ->select(
                'jadwal_wajib_lapor.id',
                'jadwal_wajib_lapor.jam_wajib_lapor',
                'klien.nomor_registrasi',
                'klien.nama_lengkap',
                'klien.jenis_bimbingan'
            )
            ->get();

        // STATUS PELAPORAN BULAN INI
        $laporan = DB::table('riwayat_pelaporan')
            ->where('status_catatan', 'berlaku')
            ->whereBetween('created_at', [$awalBulan, $akhirBulan])
            ->select('status_pelaporan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_pelaporan')
            ->pluck('jumlah', 'status_pelaporan');

        $tepatWaktu = (int) ($laporan['tepat_waktu'] ?? 0);
        $terlambat = (int) ($laporan['terlambat'] ?? 0);
        $tidakHadir = (int) ($laporan['tidak_hadir'] ?? 0);

        $totalPelaporan = $tepatWaktu + $terlambat + $tidakHadir;

        // PERSENTASE GRAFIK DONAT
        if ($totalPelaporan > 0) {
            $persenTepatWaktu = ($tepatWaktu / $totalPelaporan) * 100;
            $persenTerlambat = ($terlambat / $totalPelaporan) * 100;

            $batasTepatWaktu = $persenTepatWaktu;
            $batasTerlambat = $persenTepatWaktu + $persenTerlambat;

            $warnaGrafik = "conic-gradient(
                #4CAF2D 0% {$batasTepatWaktu}%,
                #EF3939 {$batasTepatWaktu}% {$batasTerlambat}%,
                #FFC247 {$batasTerlambat}% 100%
            )";
        } else {
            $warnaGrafik = 'conic-gradient(#E5EAF1 0% 100%)';
        }

        return view('dashboard', compact(
            'totalKlien',
            'totalCB',
            'totalPB',
            'jadwalHariIni',
            'sudahLapor',
            'belumLapor',
            'daftarJadwalHariIni',
            'tepatWaktu',
            'terlambat',
            'tidakHadir',
            'totalPelaporan',
            'warnaGrafik'
        ));
    }
}
