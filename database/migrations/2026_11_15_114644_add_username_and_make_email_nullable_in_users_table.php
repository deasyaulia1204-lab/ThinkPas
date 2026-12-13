<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Menambahkan username untuk login petugas
            $table->string('username', 50)
                ->unique()
                ->after('name');

            // Email boleh dikosongkan
            $table->string('email')
                ->nullable()
                ->change();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Menghapus unique index dan kolom username
            $table->dropUnique(['username']);
            $table->dropColumn('username');

            // Mengembalikan email menjadi wajib diisi
            $table->string('email')
                ->nullable(false)
                ->change();

        });
    }
};
