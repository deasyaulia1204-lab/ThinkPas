
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('klien', function (Blueprint $table) {

            $table->foreignId('pk_id')
                ->after('id')
                ->constrained('pembimbing_kemasyarakatan')
                ->restrictOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('klien', function (Blueprint $table) {

            $table->dropForeign(['pk_id']);
            $table->dropColumn('pk_id');

        });
    }
};
