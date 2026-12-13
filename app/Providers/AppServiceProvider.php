<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\Notifikasi;
use App\Http\Controllers\NotifikasiController;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        View::composer('partials.header', function ($view) {

            // Pastikan petugas sudah login
            if (!Auth::check()) {
                return;
            }

            $petugas = Auth::user();

            // Sinkronkan notifikasi berdasarkan jadwal terbaru
            app(NotifikasiController::class)
                ->sinkronkanNotifikasi($petugas);

            // Ambil jumlah notifikasi belum dibaca
            $jumlahBelumDibaca = Notifikasi::where(
                'petugas_id',
                $petugas->id
            )
                ->whereNull('dibaca_pada')
                ->count();

            // Ambil maksimal 7 notifikasi terbaru
            $daftarNotifikasi = Notifikasi::where(
                'petugas_id',
                $petugas->id
            )
                ->with('jadwal.klien')
                ->latest()
                ->take(7)
                ->get();

            // Kirim data ke header
            $view->with([
                'jumlahBelumDibaca' => $jumlahBelumDibaca,
                'daftarNotifikasi' => $daftarNotifikasi,
            ]);
        });
    }
}
