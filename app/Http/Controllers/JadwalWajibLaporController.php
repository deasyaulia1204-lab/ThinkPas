<?php

namespace App\Http\Controllers;

use App\Models\JadwalWajibLapor;
use App\Models\Klien;
use App\Models\PembimbingKemasyarakatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalWajibLaporController extends Controller
{
    // =========================================
    // MENAMPILKAN DAFTAR JADWAL
    // =========================================

    public function index(Request $request)
    {
        // Mengambil jadwal beserta data klien dan PK
        $query = JadwalWajibLapor::with([
            'klien.pembimbingKemasyarakatan',
            'jadwalSebelumnya'
        ]);

        // PENCARIAN NAMA ATAU NOMOR REGISTRASI KLIEN
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->whereHas('klien', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nomor_registrasi', 'like', "%{$search}%");
            });
        }

        // FILTER TANGGAL
        if ($request->filled('tanggal')) {
            $query->whereDate(
                'tanggal_wajib_lapor',
                $request->input('tanggal')
            );
        }

        // FILTER PEMBIMBING KEMASYARAKATAN
        if ($request->filled('pk')) {
            $query->whereHas('klien', function ($q) use ($request) {
                $q->where('pk_id', $request->input('pk'));
            });
        }

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where(
                'status_jadwal',
                $request->input('status')
            );
        }

        // DATA JADWAL
        $jadwal = $query
            ->orderBy('tanggal_wajib_lapor', 'asc')
            ->orderBy('jam_wajib_lapor', 'asc')
            ->paginate(10)
            ->withQueryString();

        // DATA PILIHAN PK UNTUK FILTER
        $dataPK = PembimbingKemasyarakatan::orderBy('nama_pk')->get();
        // DATA JADWAL UNTUK KALENDER BULAN INI
        $awalBulan = Carbon::now()->startOfMonth();
        $akhirBulan = Carbon::now()->endOfMonth();

        $jadwalKalender = JadwalWajibLapor::with('klien')
            ->whereBetween('tanggal_wajib_lapor', [
                $awalBulan->toDateString(),
                $akhirBulan->toDateString()
            ])
            ->orderBy('tanggal_wajib_lapor')
            ->orderBy('jam_wajib_lapor')
            ->get();

        // STATISTIK JADWAL
        $totalJadwal = JadwalWajibLapor::count();

        $jadwalAktif = JadwalWajibLapor::where(
            'status_jadwal',
            'aktif'
        )->count();

        $jadwalDibatalkan = JadwalWajibLapor::where(
            'status_jadwal',
            'dibatalkan'
        )->count();

        $jadwalUlang = JadwalWajibLapor::where(
            'status_jadwal',
            'dijadwalkan_ulang'
        )->count();

        // MENAMPILKAN HALAMAN JADWAL
        return view('jadwal.index', compact(
            'jadwal',
            'jadwalKalender',
            'dataPK',
            'totalJadwal',
            'jadwalAktif',
            'jadwalDibatalkan',
            'jadwalUlang'
        ));
    }

    // =========================================
    // FORM TAMBAH JADWAL
    // =========================================

    public function create()
    {
        $dataKlien = Klien::where('status_klien', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        return view('jadwal.create', compact('dataKlien'));
    }


    // =========================================
    // MENYIMPAN JADWAL BARU
    // =========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'klien_id' => [
                'required',
                'exists:klien,id'
            ],
            'tanggal_wajib_lapor' => [
                'required',
                'date'
            ],
            'jam_wajib_lapor' => [
                'required',
                'date_format:H:i'
            ],
            'keterangan' => [
                'nullable',
                'string'
            ],
        ], [
            'klien_id.required' => 'Klien wajib dipilih.',
            'klien_id.exists' => 'Data klien tidak ditemukan.',
            'tanggal_wajib_lapor.required' => 'Tanggal wajib diisi.',
            'jam_wajib_lapor.required' => 'Jam wajib diisi.',
        ]);

        $validated['status_jadwal'] = 'aktif';
        $validated['dibuat_oleh'] = Auth::id();

        JadwalWajibLapor::create($validated);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal wajib lapor berhasil ditambahkan.');
    }


    // =========================================
    // FORM EDIT JADWAL
    // =========================================

    public function edit(JadwalWajibLapor $jadwal)
    {
        if ($jadwal->status_jadwal !== 'aktif') {
            return redirect()
                ->route('jadwal.index')
                ->with('error', 'Jadwal ini tidak dapat diedit.');
        }

        $dataKlien = Klien::where('status_klien', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        return view('jadwal.edit', compact(
            'jadwal',
            'dataKlien'
        ));
    }


    // =========================================
    // MEMPERBARUI JADWAL
    // =========================================

    public function update(Request $request, JadwalWajibLapor $jadwal)
    {
        if ($jadwal->status_jadwal !== 'aktif') {
            return redirect()
                ->route('jadwal.index')
                ->with('error', 'Jadwal ini tidak dapat diperbarui.');
        }

        $validated = $request->validate([
            'klien_id' => [
                'required',
                'exists:klien,id'
            ],
            'tanggal_wajib_lapor' => [
                'required',
                'date'
            ],
            'jam_wajib_lapor' => [
                'required',
                'date_format:H:i'
            ],
            'keterangan' => [
                'nullable',
                'string'
            ],
        ]);

        $jadwal->update($validated);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }


    // =========================================
    // MENAMPILKAN DETAIL JADWAL
    // =========================================

    public function show(JadwalWajibLapor $jadwal)
    {
        $jadwal->load([
            'klien.pembimbingKemasyarakatan',
            'pembuat',
            'jadwalSebelumnya',
            'jadwalPengganti',
            'riwayatPelaporan',
            'riwayatPengingat'
        ]);

        return view('jadwal.show', compact('jadwal'));
    }


    // =========================================
    // MEMBATALKAN ATAU MENGHAPUS JADWAL
    // =========================================

    public function destroy(JadwalWajibLapor $jadwal)
    {
        // JADWAL AKTIF: PROSES PEMBATALAN
        if ($jadwal->status_jadwal === 'aktif') {

            if ($jadwal->riwayatPelaporan()->exists()) {
                return back()->with(
                    'error',
                    'Jadwal yang sudah memiliki riwayat pelaporan tidak dapat dibatalkan.'
                );
            }

            $jadwal->update([
                'status_jadwal' => 'dibatalkan'
            ]);

            return redirect()
                ->route('jadwal.index')
                ->with('success', 'Jadwal berhasil dibatalkan.');
        }


        // JADWAL DIBATALKAN: HAPUS PERMANEN
        if ($jadwal->status_jadwal === 'dibatalkan') {

            // CEK RIWAYAT PELAPORAN
            if ($jadwal->riwayatPelaporan()->exists()) {
                return back()->with(
                    'error',
                    'Jadwal tidak dapat dihapus karena memiliki riwayat pelaporan.'
                );
            }

            // CEK RIWAYAT PENGINGAT
            if ($jadwal->riwayatPengingat()->exists()) {
                return back()->with(
                    'error',
                    'Jadwal tidak dapat dihapus karena memiliki riwayat pengingat.'
                );
            }

            // CEK JADWAL PENGGANTI
            if ($jadwal->jadwalPengganti()->exists()) {
                return back()->with(
                    'error',
                    'Jadwal tidak dapat dihapus karena memiliki jadwal pengganti.'
                );
            }

            // HAPUS JADWAL
            $jadwal->delete();

            return redirect()
                ->route('jadwal.index')
                ->with(
                    'success',
                    'Jadwal yang dibatalkan berhasil dihapus permanen.'
                );
        }

        return back()->with(
            'error',
            'Jadwal ini tidak dapat dihapus.'
        );
    }


    // =========================================
    // MENJADWALKAN ULANG
    // =========================================

    public function reschedule(Request $request, JadwalWajibLapor $jadwal)
    {
        if ($jadwal->status_jadwal !== 'aktif') {
            return back()->with(
                'error',
                'Jadwal ini tidak dapat dijadwalkan ulang.'
            );
        }

        if ($jadwal->riwayatPelaporan()->exists()) {
            return back()->with(
                'error',
                'Jadwal yang sudah memiliki riwayat pelaporan tidak dapat dijadwalkan ulang.'
            );
        }

        $validated = $request->validate([
            'tanggal_wajib_lapor' => [
                'required',
                'date'
            ],
            'jam_wajib_lapor' => [
                'required',
                'date_format:H:i'
            ],
            'keterangan' => [
                'nullable',
                'string'
            ],
        ], [
            'tanggal_wajib_lapor.required' => 'Tanggal jadwal baru wajib diisi.',
            'jam_wajib_lapor.required' => 'Jam jadwal baru wajib diisi.',
        ]);

        DB::transaction(function () use ($jadwal, $validated) {

            // MEMBUAT JADWAL PENGGANTI
            JadwalWajibLapor::create([
                'klien_id' => $jadwal->klien_id,
                'jadwal_sebelumnya_id' => $jadwal->id,
                'tanggal_wajib_lapor' => $validated['tanggal_wajib_lapor'],
                'jam_wajib_lapor' => $validated['jam_wajib_lapor'],
                'keterangan' => $validated['keterangan'] ?? null,
                'status_jadwal' => 'aktif',
                'dibuat_oleh' => Auth::id(),
            ]);

            // MENGUBAH STATUS JADWAL LAMA
            $jadwal->update([
                'status_jadwal' => 'dijadwalkan_ulang'
            ]);
        });

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal berhasil dijadwalkan ulang.');
    }
}
