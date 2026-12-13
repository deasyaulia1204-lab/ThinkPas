<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('klien', function (Blueprint $table) {

            $table->string('nomor_sk', 100)->nullable();
            $table->string('asal_upt', 150)->nullable();
            $table->string('tindak_pidana', 255)->nullable();
            $table->string('lama_pidana', 100)->nullable();

            $table->unsignedSmallInteger('umur')->nullable();
            $table->string('pendidikan', 100)->nullable();
            $table->string('pekerjaan', 100)->nullable();

            $table->enum('jenis_bimbingan', ['CB', 'PB'])
                ->nullable()
                ->index();

            $table->date('tanggal_penerimaan')->nullable();
            $table->date('tanggal_berakhir')->nullable();

            $table->string('kabupaten_kota', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kelurahan', 100)->nullable();

            $table->text('link_foto')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('klien', function (Blueprint $table) {
            $table->dropIndex(['jenis_bimbingan']);

            $table->dropColumn([
                'nomor_sk',
                'asal_upt',
                'tindak_pidana',
                'lama_pidana',
                'umur',
                'pendidikan',
                'pekerjaan',
                'jenis_bimbingan',
                'tanggal_penerimaan',
                'tanggal_berakhir',
                'kabupaten_kota',
                'kecamatan',
                'kelurahan',
                'link_foto',
            ]);
        });
    }
};
