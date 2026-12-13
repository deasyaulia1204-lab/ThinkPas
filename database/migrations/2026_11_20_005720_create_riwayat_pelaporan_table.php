
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pelaporan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_id')
                ->constrained('jadwal_wajib_lapor')
                ->restrictOnDelete();

            $table->dateTime('tanggal_pelaporan_aktual')->nullable();

            $table->enum('status_pelaporan', [
                'tepat_waktu',
                'terlambat',
                'tidak_hadir'
            ]);

            $table->text('keterangan')->nullable();

            $table->foreignId('petugas_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('status_catatan', [
                'berlaku',
                'dikoreksi'
            ])->default('berlaku');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pelaporan');
    }
};
