<?php

namespace App\Http\Controllers;

use App\Models\JadwalWajibLapor;
use App\Models\RiwayatPengingat;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengingatController extends Controller
{
    /**
     * Menampilkan daftar jadwal yang perlu diingatkan.
     */
    public function index(Request $request)
    {
        $query = JadwalWajibLapor::with([
            'klien.pembimbingKemasyarakatan'
        ])->where('status_jadwal', 'aktif');

        // Pencarian nama atau nomor registrasi klien
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('klien', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nomor_registrasi', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate(
                'tanggal_wajib_lapor',
                $request->tanggal
            );
        }

        // Mengurutkan jadwal
        $jadwal = $query
            ->orderBy('tanggal_wajib_lapor', 'asc')
            ->orderBy('jam_wajib_lapor', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Statistik pengingat
        $hariIni = Carbon::today();

        $perluDiingatkan = JadwalWajibLapor::where('status_jadwal', 'aktif')
            ->whereDate('tanggal_wajib_lapor', '>=', $hariIni)
            ->count();

        $jadwalHariIni = JadwalWajibLapor::where('status_jadwal', 'aktif')
            ->whereDate('tanggal_wajib_lapor', $hariIni)
            ->count();

        $jadwalMendatang = JadwalWajibLapor::where('status_jadwal', 'aktif')
            ->whereDate('tanggal_wajib_lapor', '>', $hariIni)
            ->count();

        return view('pengingat.index', compact(
            'jadwal',
            'perluDiingatkan',
            'jadwalHariIni',
            'jadwalMendatang'
        ));
    }

    /**
     * Menyiapkan pesan WhatsApp untuk Klien atau PK.
     */
    public function prepareWhatsapp(
        JadwalWajibLapor $jadwal,
        string $jenisPenerima
    ) {
        // Pastikan jenis penerima valid
        if (!in_array($jenisPenerima, ['klien', 'pk'])) {
            abort(404);
        }

        // Ambil data klien dan PK
        $jadwal->load('klien.pembimbingKemasyarakatan');

        $klien = $jadwal->klien;

        if (!$klien) {
            return back()->with('error', 'Data klien tidak ditemukan.');
        }

        // Tentukan penerima dan nomor WhatsApp
        if ($jenisPenerima === 'klien') {
            $namaPenerima = $klien->nama_lengkap;
            $nomorTujuan = $klien->nomor_whatsapp;
        } else {
            $pk = $klien->pembimbingKemasyarakatan;

            if (!$pk) {
                return back()->with(
                    'error',
                    'Klien belum memiliki data Pembimbing Kemasyarakatan.'
                );
            }

            $namaPenerima = $pk->nama_pk;
            $nomorTujuan = $pk->nomor_whatsapp;
        }

        // Pastikan nomor WhatsApp tersedia
        if (empty($nomorTujuan)) {
            return back()->with(
                'error',
                'Nomor WhatsApp ' . $namaPenerima . ' belum tersedia.'
            );
        }

        // Bersihkan nomor dari spasi, tanda hubung, dan tanda plus
        $nomorTujuan = preg_replace('/[^0-9]/', '', $nomorTujuan);

        // Ubah format 08 menjadi 62
        if (str_starts_with($nomorTujuan, '0')) {
            $nomorTujuan = '62' . substr($nomorTujuan, 1);
        }

        // Pastikan nomor menggunakan kode negara Indonesia
        if (!str_starts_with($nomorTujuan, '62')) {
            return back()->with(
                'error',
                'Nomor WhatsApp harus menggunakan kode negara 62.'
            );
        }

        // Format tanggal dan jam
        $tanggal = Carbon::parse(
            $jadwal->tanggal_wajib_lapor
        )->translatedFormat('d F Y');

        $jam = substr((string) $jadwal->jam_wajib_lapor, 0, 5);

        // Siapkan isi pesan
        if ($jenisPenerima === 'klien') {
            $isiPesan =
                "Yth. {$namaPenerima},\n\n"
                . "Kami dari Balai Pemasyarakatan Kelas I Banjarmasin "
                . "ingin mengingatkan jadwal wajib lapor Anda.\n\n"
                . "Tanggal: {$tanggal}\n"
                . "Jam: {$jam} WITA\n\n"
                . "Mohon hadir sesuai jadwal yang telah ditentukan. "
                . "Apabila terdapat kendala, silakan menghubungi petugas terkait.\n\n"
                . "Terima kasih.\n"
                . "Balai Pemasyarakatan Kelas I Banjarmasin";
        } else {
            $isiPesan =
                "Yth. {$namaPenerima},\n\n"
                . "Berikut informasi jadwal wajib lapor klien "
                . "{$klien->nama_lengkap}:\n\n"
                . "Nomor Registrasi: {$klien->nomor_registrasi}\n"
                . "Tanggal: {$tanggal}\n"
                . "Jam: {$jam} WITA\n\n"
                . "Mohon dapat memperhatikan jadwal tersebut.\n\n"
                . "Terima kasih.\n"
                . "ThinkPas - Balai Pemasyarakatan Kelas I Banjarmasin";
        }

        // Simpan riwayat pengingat
        $riwayat = RiwayatPengingat::create([
            'jadwal_id' => $jadwal->id,
            'jenis_penerima' => $jenisPenerima,
            'nomor_tujuan' => $nomorTujuan,
            'isi_pesan' => $isiPesan,
            'waktu_disiapkan' => now(),
            'waktu_dibuka' => null,
            'waktu_dikonfirmasi' => null,
            'status_aktivitas' => 'disiapkan',
            'petugas_id' => auth()->id(),
        ]);

        // Buat tautan WhatsApp Click to Chat
        $urlWhatsapp = 'https://wa.me/'
            . $nomorTujuan
            . '?text='
            . urlencode($isiPesan);

        // Catat bahwa petugas meminta membuka WhatsApp
        $riwayat->update([
            'waktu_dibuka' => now(),
            'status_aktivitas' => 'dibuka_whatsapp',
        ]);

        // Arahkan ke WhatsApp
        return redirect()->away($urlWhatsapp);
    }
}
