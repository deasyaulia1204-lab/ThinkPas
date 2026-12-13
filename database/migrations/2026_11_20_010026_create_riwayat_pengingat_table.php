
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pengingat', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_id')
                ->constrained('jadwal_wajib_lapor')
                ->restrictOnDelete();

            $table->string('nomor_tujuan', 20);
            $table->text('isi_pesan');

            $table->dateTime('waktu_disiapkan');
            $table->dateTime('waktu_dibuka')->nullable();
            $table->dateTime('waktu_dikonfirmasi')->nullable();

            $table->enum('status_aktivitas', [
                'disiapkan',
                'dibuka_whatsapp',
                'dikonfirmasi_petugas'
            ])->default('disiapkan');

            $table->foreignId('petugas_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pengingat');
    }
};
