<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('klien', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('nomor_whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('klien', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};