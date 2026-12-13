<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPelaporan;
use App\Models\JadwalWajibLapor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatPelaporanController extends Controller
{
    /**
     * Menampilkan formulir tambah pelaporan.
     */
    public function create()
    {
        $jadwal = JadwalWajibLapor::with('klien')
            ->where('status_jadwal', 'aktif')
            ->whereDoesntHave('riwayatPelaporan', function ($query) {
                $query->where('status_catatan', 'berlaku');
            })
            ->orderBy('tanggal_wajib_lapor')
            ->orderBy('jam_wajib_lapor')
            ->get();

        return view('pelaporan.create', compact('jadwal'));
    }

    /**
     * Menyimpan hasil pelaporan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => [
                'required',
                'integer',
                'exists:jadwal_wajib_lapor,id',
            ],

            'tanggal_pelaporan_aktual' => [
                'nullable',
                'required_unless:status_pelaporan,tidak_hadir',
                'date',
            ],

            'status_pelaporan' => [
                'required',
                'in:tepat_waktu,terlambat,tidak_hadir',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'jadwal_id.required' => 'Jadwal wajib lapor harus dipilih.',
            'jadwal_id.exists' => 'Jadwal yang dipilih tidak ditemukan.',
            'tanggal_pelaporan_aktual.required_unless' =>
                'Tanggal dan waktu pelaporan wajib diisi jika klien hadir.',
            'status_pelaporan.required' => 'Status pelaporan harus dipilih.',
            'status_pelaporan.in' => 'Status pelaporan tidak valid.',
        ]);

        $hasil = DB::transaction(function () use ($validated) {

            // Periksa jadwal dan kunci sementara selama penyimpanan.
            $jadwal = JadwalWajibLapor::whereKey($validated['jadwal_id'])
                ->where('status_jadwal', 'aktif')
                ->lockForUpdate()
                ->first();

            if (!$jadwal) {
                return 'jadwal_tidak_aktif';
            }

            // Cegah laporan berlaku ganda untuk jadwal yang sama.
            $sudahAda = RiwayatPelaporan::where('jadwal_id', $jadwal->id)
                ->where('status_catatan', 'berlaku')
                ->exists();

            if ($sudahAda) {
                return 'sudah_ada';
            }

            // Simpan hasil pelaporan.
            RiwayatPelaporan::create([
                'jadwal_id' => $jadwal->id,
                'tanggal_pelaporan_aktual' =>
                    $validated['tanggal_pelaporan_aktual'] ?? null,
                'status_pelaporan' => $validated['status_pelaporan'],
                'keterangan' => $validated['keterangan'] ?? null,
                'petugas_id' => auth()->id(),
                'status_catatan' => 'berlaku',
            ]);

            return 'berhasil';
        });

        if ($hasil === 'jadwal_tidak_aktif') {
            return back()
                ->withInput()
                ->withErrors([
                    'jadwal_id' => 'Jadwal tidak aktif atau sudah tidak tersedia.',
                ]);
        }

        if ($hasil === 'sudah_ada') {
            return back()
                ->withInput()
                ->withErrors([
                    'jadwal_id' => 'Jadwal ini sudah memiliki hasil pelaporan.',
                ]);
        }

        return redirect()
            ->route('pelaporan.index')
            ->with('success', 'Hasil pelaporan berhasil disimpan.');
    }

    /**
     * Menampilkan daftar riwayat pelaporan.
     */
    public function index(Request $request)
    {
        $query = RiwayatPelaporan::with([
            'jadwal.klien',
            'petugas'
        ])->where('status_catatan', 'berlaku');

        // Pencarian nama atau nomor registrasi klien.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('jadwal.klien', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nomor_registrasi', 'like', "%{$search}%");
            });
        }

        // Filter status pelaporan.
        if ($request->filled('status')) {
            $query->where('status_pelaporan', $request->status);
        }

        // Filter tanggal mulai.
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pelaporan_aktual',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal akhir.
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_pelaporan_aktual',
                '<=',
                $request->tanggal_akhir
            );
        }

        $riwayat = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan pelaporan.
        $totalPelaporan = RiwayatPelaporan::where(
            'status_catatan',
            'berlaku'
        )->count();

        $tepatWaktu = RiwayatPelaporan::where('status_catatan', 'berlaku')
            ->where('status_pelaporan', 'tepat_waktu')
            ->count();

        $terlambat = RiwayatPelaporan::where('status_catatan', 'berlaku')
            ->where('status_pelaporan', 'terlambat')
            ->count();

        $tidakHadir = RiwayatPelaporan::where('status_catatan', 'berlaku')
            ->where('status_pelaporan', 'tidak_hadir')
            ->count();

        return view('pelaporan.index', compact(
            'riwayat',
            'totalPelaporan',
            'tepatWaktu',
            'terlambat',
            'tidakHadir'
        ));
    }
}
