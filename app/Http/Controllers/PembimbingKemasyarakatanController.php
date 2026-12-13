<?php

namespace App\Http\Controllers;

use App\Models\PembimbingKemasyarakatan;
use Illuminate\Http\Request;

class PembimbingKemasyarakatanController extends Controller
{
    // Menampilkan daftar PK
    public function index()
    {
        $dataPK = PembimbingKemasyarakatan::latest()->paginate(10);

        return view('pk.index', compact('dataPK'));
    }

    // Menyimpan data PK baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pk' => [
                'required',
                'string',
                'max:150',
                'unique:pembimbing_kemasyarakatan,nama_pk',
            ],
            'nomor_whatsapp' => [
                'nullable',
                'string',
                'max:20',
            ],
        ], [
            'nama_pk.required' => 'Nama PK wajib diisi.',
            'nama_pk.unique' => 'Nama PK sudah terdaftar.',
            'nama_pk.max' => 'Nama PK maksimal 150 karakter.',
            'nomor_whatsapp.max' => 'Nomor WhatsApp maksimal 20 karakter.',
        ]);

        PembimbingKemasyarakatan::create([
            'nama_pk' => $request->nama_pk,
            'nomor_whatsapp' => $request->nomor_whatsapp,
        ]);

        return redirect()
            ->route('pk.index')
            ->with('success', 'Data PK berhasil ditambahkan.');
    }

    // Memperbarui data PK
    public function update(Request $request, PembimbingKemasyarakatan $pk)
    {
        $request->validate([
            'nama_pk' => [
                'required',
                'string',
                'max:150',
                'unique:pembimbing_kemasyarakatan,nama_pk,' . $pk->id,
            ],
            'nomor_whatsapp' => [
                'nullable',
                'string',
                'max:20',
            ],
        ], [
            'nama_pk.required' => 'Nama PK wajib diisi.',
            'nama_pk.unique' => 'Nama PK sudah digunakan.',
            'nama_pk.max' => 'Nama PK maksimal 150 karakter.',
            'nomor_whatsapp.max' => 'Nomor WhatsApp maksimal 20 karakter.',
        ]);

        $pk->update([
            'nama_pk' => $request->nama_pk,
            'nomor_whatsapp' => $request->nomor_whatsapp,
        ]);

        return redirect()
            ->route('pk.index')
            ->with('success', 'Data PK berhasil diperbarui.');
    }

    // Menghapus data PK
    public function destroy(PembimbingKemasyarakatan $pk)
    {
        if ($pk->klien()->exists()) {
            return redirect()
                ->route('pk.index')
                ->with('error', 'Data PK tidak dapat dihapus karena masih memiliki klien.');
        }

        $pk->delete();

        return redirect()
            ->route('pk.index')
            ->with('success', 'Data PK berhasil dihapus.');
    }
}
