<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('petugas_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('jadwal_id')
                ->nullable()
                ->constrained('jadwal_wajib_lapor')
                ->nullOnDelete();

            $table->string('jenis', 50);
            $table->string('judul', 150);
            $table->text('pesan');

            $table->timestamp('dibaca_pada')->nullable();

            $table->timestamps();

            $table->index(['petugas_id', 'dibaca_pada']);
            $table->unique(
                ['petugas_id', 'jadwal_id', 'jenis'],
                'notifikasi_petugas_jadwal_jenis_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
