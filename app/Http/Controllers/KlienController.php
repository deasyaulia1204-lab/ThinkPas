<?php

namespace App\Http\Controllers;

use App\Models\Klien;
use App\Models\PembimbingKemasyarakatan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class KlienController extends Controller
{
    // Menampilkan daftar klien
    public function index(Request $request)
    {
        $query = Klien::with('pembimbingKemasyarakatan');

        // Pencarian berdasarkan nama atau nomor registrasi
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nomor_registrasi', 'like', "%{$search}%");
            });
        }

        // Filter jenis bimbingan CB/PB
        if ($request->filled('jenis_bimbingan')) {
            $query->where('jenis_bimbingan', $request->jenis_bimbingan);
        }

        // Filter status klien
        if ($request->filled('status')) {
            $query->where('status_klien', $request->status);
        }

        $dataKlien = $query->latest()->paginate(10)->withQueryString();

        // Statistik keseluruhan
        $totalKlien = Klien::count();
        $klienAktif = Klien::where('status_klien', 'aktif')->count();
        $klienSelesai = Klien::where('status_klien', 'selesai')->count();
        $totalCB = Klien::where('jenis_bimbingan', 'CB')->count();
        $totalPB = Klien::where('jenis_bimbingan', 'PB')->count();

        return view('klien.index', compact(
            'dataKlien',
            'totalKlien',
            'klienAktif',
            'klienSelesai',
            'totalCB',
            'totalPB'
        ));
    }

    // Menampilkan formulir tambah klien
    public function create()
    {
        $dataPK = PembimbingKemasyarakatan::orderBy('nama_pk')->get();

        return view('klien.create', compact('dataPK'));
    }

    // Aturan validasi data klien
    private function validationRules($klienId = null): array
    {
        return [
            'pk_id' => [
                'required',
                'exists:pembimbing_kemasyarakatan,id',
            ],

            'jenis_bimbingan' => [
                'required',
                Rule::in(['CB', 'PB']),
            ],

            'nomor_registrasi' => [
                'required',
                'string',
                'max:50',
                Rule::unique('klien', 'nomor_registrasi')->ignore($klienId),
            ],

            'nomor_sk' => ['nullable', 'string', 'max:100'],
            'asal_upt' => ['nullable', 'string', 'max:150'],
            'tindak_pidana' => ['nullable', 'string', 'max:255'],
            'lama_pidana' => ['nullable', 'string', 'max:100'],

            'nama_lengkap' => ['required', 'string', 'max:150'],
            'umur' => ['nullable', 'integer', 'min:0', 'max:150'],
            'pendidikan' => ['nullable', 'string', 'max:100'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],

            'tanggal_penerimaan' => ['nullable', 'date'],
            'tanggal_mulai_pembimbingan' => ['required', 'date'],
            'tanggal_berakhir' => ['nullable', 'date'],

            'jenis_kelamin' => [
                'required',
                Rule::in(['L', 'P']),
            ],

            'nomor_whatsapp' => [
                'required',
                'string',
                'max:20',
            ],

            'alamat' => ['required', 'string'],
            'kabupaten_kota' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kelurahan' => ['nullable', 'string', 'max:100'],

            'link_foto' => ['nullable', 'string', 'max:2000'],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],

            'status_klien' => [
                'required',
                Rule::in(['aktif', 'nonaktif', 'selesai']),
            ],

            'keterangan' => ['nullable', 'string'],
        ];
    }

    // Menyimpan klien baru
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            [
                'pk_id.required' => 'Pembimbing Kemasyarakatan wajib dipilih.',
                'pk_id.exists' => 'Pembimbing Kemasyarakatan tidak ditemukan.',
                'jenis_bimbingan.required' => 'Jenis bimbingan wajib dipilih.',
                'nomor_registrasi.required' => 'Nomor registrasi wajib diisi.',
                'nomor_registrasi.unique' => 'Nomor registrasi sudah digunakan.',
                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
                'alamat.required' => 'Alamat wajib diisi.',
                'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
                'tanggal_mulai_pembimbingan.required' => 'Tanggal bimbingan wajib diisi.',
            ]
        );

        // Menyimpan foto klien jika ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('foto-klien', 'local');
        }

        // Menyimpan data klien
        Klien::create($validated);

        return redirect()
            ->route('klien.index')
            ->with('success', 'Data klien berhasil ditambahkan.');
    }

    // Menampilkan detail klien
    public function show(Klien $klien)
    {
        $klien->load('pembimbingKemasyarakatan');

        return view('klien.show', compact('klien'));
    }

    // Menampilkan foto klien dari penyimpanan privat
    public function foto(Klien $klien)
    {
        if (
            !$klien->foto ||
            !Storage::disk('local')->exists($klien->foto)
        ) {
            abort(404, 'Foto klien tidak ditemukan.');
        }

        $path = Storage::disk('local')->path($klien->foto);

        return response()->file($path);
    }

    // Menampilkan formulir edit klien
    public function edit(Klien $klien)
    {
        $dataPK = PembimbingKemasyarakatan::orderBy('nama_pk')->get();

        return view('klien.edit', compact('klien', 'dataPK'));
    }

    // Memperbarui data klien
    public function update(Request $request, Klien $klien)
    {
        $validated = $request->validate(
            $this->validationRules($klien->id),
            [
                'pk_id.required' => 'Pembimbing Kemasyarakatan wajib dipilih.',
                'pk_id.exists' => 'Pembimbing Kemasyarakatan tidak ditemukan.',
                'jenis_bimbingan.required' => 'Jenis bimbingan wajib dipilih.',
                'nomor_registrasi.required' => 'Nomor registrasi wajib diisi.',
                'nomor_registrasi.unique' => 'Nomor registrasi sudah digunakan.',
                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
                'alamat.required' => 'Alamat wajib diisi.',
                'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
                'tanggal_mulai_pembimbingan.required' => 'Tanggal bimbingan wajib diisi.',
            ]
        );

        // Memeriksa apakah ada foto baru
        if ($request->hasFile('foto')) {

            // Menyimpan foto baru terlebih dahulu
            $fotoBaru = $request->file('foto')
                ->store('foto-klien', 'local');

            // Menghapus foto lama setelah foto baru berhasil disimpan
            if ($klien->foto && Storage::disk('local')->exists($klien->foto)) {
                Storage::disk('local')->delete($klien->foto);
            }

            // Memasukkan lokasi foto baru ke database
            $validated['foto'] = $fotoBaru;

        } else {
            // Mempertahankan foto lama jika tidak ada foto baru
            unset($validated['foto']);
        }

        // Memperbarui data klien
        $klien->update($validated);

        return redirect()
            ->route('klien.index')
            ->with('success', 'Data klien berhasil diperbarui.');
    }

    // Menghapus klien
    public function destroy(Klien $klien)
    {
        if ($klien->jadwalWajibLapor()->exists()) {
            return redirect()
                ->route('klien.index')
                ->with(
                    'error',
                    'Klien tidak dapat dihapus karena sudah memiliki riwayat jadwal. Ubah status klien menjadi nonaktif jika diperlukan.'
                );
        }

        // Menghapus foto klien jika tersedia
        if ($klien->foto && Storage::disk('local')->exists($klien->foto)) {
            Storage::disk('local')->delete($klien->foto);
        }

        // Menghapus data klien
        $klien->delete();

        return redirect()
            ->route('klien.index')
            ->with('success', 'Data klien berhasil dihapus.');
    }
}
