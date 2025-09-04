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
        Schema::table('kelas', function (Blueprint $table) {
            $table->string('ketua_kelas')->nullable()->after('guru_id');
            $table->string('wakil_ketua_kelas')->nullable()->after('ketua_kelas');
            $table->string('seksi_kebersihan')->nullable()->after('wakil_ketua_kelas');
            $table->string('seksi_keamanan')->nullable()->after('seksi_kebersihan');
            $table->string('seksi_kesehatan')->nullable()->after('seksi_keamanan');
            $table->string('seksi_olahraga')->nullable()->after('seksi_kesehatan');
            $table->string('seksi_kesenian')->nullable()->after('seksi_olahraga');
            $table->string('seksi_keagamaan')->nullable()->after('seksi_kesenian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropColumn([
                'ketua_kelas',
                'wakil_ketua_kelas',
                'seksi_kebersihan',
                'seksi_keamanan',
                'seksi_kesehatan',
                'seksi_olahraga',
                'seksi_kesenian',
                'seksi_keagamaan'
            ]);
        });
    }
};
