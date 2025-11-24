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
        Schema::table('jadwals', function (Blueprint $table) {
            $table->string('jenis')->default('mapel')->after('id'); // mapel, upacara, istirahat, lainnya
            $table->foreignId('mapel_id')->nullable()->change();
            $table->foreignId('guru_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropColumn('jenis');
            $table->foreignId('mapel_id')->nullable(false)->change();
            $table->foreignId('guru_id')->nullable(false)->change();
        });
    }
};
