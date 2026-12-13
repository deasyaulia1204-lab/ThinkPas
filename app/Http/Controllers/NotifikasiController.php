<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\JadwalWajibLapor;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotifikasiController extends Controller
{
    /**
     * Membuat notifikasi jadwal untuk petugas.
     * Notifikasi yang sama tidak akan dibuat berulang.
     */
    public function sinkronkanNotifikasi(User $petugas): void
    {
        $hariIni = Carbon::today();
        $besok = Carbon::tomorrow();

        // Jadwal yang belum memiliki pelaporan berlaku
        $jadwalBelumDilaporkan = function ($query) {
            $query->whereDoesntHave('riwayatPelaporan', function ($q) {
                $q->where('status_catatan', 'berlaku');
            });
        };

        // 1. NOTIFIKASI JADWAL HARI INI
        $jadwalHariIni = JadwalWajibLapor::with('klien')
            ->where('status_jadwal', 'aktif')
            ->whereDate('tanggal_wajib_lapor', $hariIni)
            ->where($jadwalBelumDilaporkan)
            ->get();

        foreach ($jadwalHariIni as $jadwal) {
            $namaKlien = $jadwal->klien?->nama_lengkap ?? 'Klien';

            Notifikasi::firstOrCreate(
                [
                    'petugas_id' => $petugas->id,
                    'jadwal_id' => $jadwal->id,
                    'jenis' => 'jadwal_hari_ini',
                ],
                [
                    'judul' => 'Jadwal wajib lapor hari ini',
                    'pesan' => "{$namaKlien} memiliki jadwal wajib lapor hari ini pukul "
                        . substr((string) $jadwal->jam_wajib_lapor, 0, 5)
                        . ' WITA.',
                ]
            );
        }

        // 2. NOTIFIKASI JADWAL BESOK
        $jadwalBesok = JadwalWajibLapor::with('klien')
            ->where('status_jadwal', 'aktif')
            ->whereDate('tanggal_wajib_lapor', $besok)
            ->where($jadwalBelumDilaporkan)
            ->get();

        foreach ($jadwalBesok as $jadwal) {
            $namaKlien = $jadwal->klien?->nama_lengkap ?? 'Klien';

            Notifikasi::firstOrCreate(
                [
                    'petugas_id' => $petugas->id,
                    'jadwal_id' => $jadwal->id,
                    'jenis' => 'jadwal_besok',
                ],
                [
                    'judul' => 'Jadwal wajib lapor besok',
                    'pesan' => "{$namaKlien} memiliki jadwal wajib lapor besok pukul "
                        . substr((string) $jadwal->jam_wajib_lapor, 0, 5)
                        . ' WITA.',
                ]
            );
        }

        // 3. NOTIFIKASI JADWAL TERLAMBAT
        $jadwalTerlambat = JadwalWajibLapor::with('klien')
            ->where('status_jadwal', 'aktif')
            ->whereDate('tanggal_wajib_lapor', '<', $hariIni)
            ->where($jadwalBelumDilaporkan)
            ->get();

        foreach ($jadwalTerlambat as $jadwal) {
            $namaKlien = $jadwal->klien?->nama_lengkap ?? 'Klien';

            Notifikasi::firstOrCreate(
                [
                    'petugas_id' => $petugas->id,
                    'jadwal_id' => $jadwal->id,
                    'jenis' => 'jadwal_terlambat',
                ],
                [
                    'judul' => 'Jadwal belum dilaporkan',
                    'pesan' => "Jadwal wajib lapor {$namaKlien} pada "
                        . Carbon::parse($jadwal->tanggal_wajib_lapor)->translatedFormat('d F Y')
                        . ' belum memiliki catatan pelaporan yang berlaku.',
                ]
            );
        }
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function tandaiDibaca(Notifikasi $notifikasi)
    {
        abort_unless(
            $notifikasi->petugas_id === auth()->id(),
            403
        );

        if (!$notifikasi->dibaca_pada) {
            $notifikasi->update([
                'dibaca_pada' => now(),
            ]);
        }

        if ($notifikasi->jadwal_id) {
            return redirect()->route('jadwal.show', $notifikasi->jadwal_id);
        }

        return back();
    }

    /**
     * Menandai seluruh notifikasi petugas sebagai sudah dibaca.
     */
    public function tandaiSemuaDibaca()
    {
        Notifikasi::where('petugas_id', auth()->id())
            ->whereNull('dibaca_pada')
            ->update([
                'dibaca_pada' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}
