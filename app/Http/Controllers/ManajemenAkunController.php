<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ManajemenAkunController extends Controller
{
    /**
     * Menampilkan daftar akun petugas.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'petugas');

        // Pencarian akun berdasarkan nama, username, atau email.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter status akun.
        if ($request->status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('is_active', false);
        }

        $petugas = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPetugas = User::where('role', 'petugas')->count();

        $petugasAktif = User::where('role', 'petugas')
            ->where('is_active', true)
            ->count();

        $petugasNonaktif = User::where('role', 'petugas')
            ->where('is_active', false)
            ->count();

        return view('akun.index', compact(
            'petugas',
            'totalPetugas',
            'petugasAktif',
            'petugasNonaktif'
        ));
    }

    /**
     * Menampilkan form tambah akun petugas.
     */
    public function create()
    {
        return view('akun.create');
    }

    /**
     * Menyimpan akun petugas baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                'unique:users,username',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' => 'Nama petugas wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Role selalu petugas, bukan ditentukan dari form.
        $validated['role'] = 'petugas';
        $validated['is_active'] = true;

        User::create($validated);

        return redirect()
            ->route('akun.index')
            ->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit akun petugas.
     */
    public function edit(User $user)
    {
        // Manajemen akun hanya boleh mengubah akun petugas.
        abort_unless($user->isPetugas(), 404);

        return view('akun.edit', compact('user'));
    }

    /**
     * Memperbarui akun petugas.
     */
    public function update(Request $request, User $user)
    {
        abort_unless($user->isPetugas(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'name.required' => 'Nama petugas wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Password hanya diperbarui jika diisi.
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        // Role tidak dapat diubah melalui form edit.
        unset($validated['role'], $validated['is_active']);

        $user->update($validated);

        return redirect()
            ->route('akun.index')
            ->with('success', 'Data akun petugas berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun petugas.
     */
    public function toggleStatus(User $user)
    {
        abort_unless($user->isPetugas(), 404);

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        $pesan = $user->is_active
            ? 'Akun petugas berhasil diaktifkan kembali.'
            : 'Akun petugas berhasil dinonaktifkan.';

        return redirect()
            ->route('akun.index')
            ->with('success', $pesan);
    }
}
