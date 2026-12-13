
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_wajib_lapor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('klien_id')
                ->constrained('klien')
                ->restrictOnDelete();

            $table->foreignId('jadwal_sebelumnya_id')
                ->nullable()
                ->constrained('jadwal_wajib_lapor')
                ->restrictOnDelete();

            $table->date('tanggal_wajib_lapor');
            $table->time('jam_wajib_lapor');
            $table->text('keterangan')->nullable();

            $table->enum('status_jadwal', [
                'aktif',
                'dijadwalkan_ulang',
                'dibatalkan'
            ])->default('aktif');

            $table->foreignId('dibuat_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_wajib_lapor');
    }
};
