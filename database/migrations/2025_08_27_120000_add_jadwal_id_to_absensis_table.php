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
        Schema::table('absensis', function (Blueprint $table) {
            // Add jadwal_id foreign key
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwals')->onDelete('cascade');
            
            // Remove redundant fields to avoid data inconsistency
            $table->dropForeign(['guru_id']);
            $table->dropForeign(['mapel_id']);
            $table->dropColumn(['guru_id', 'mapel_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Restore the dropped columns
            $table->foreignId('guru_id')->nullable()->constrained('gurus')->onDelete('cascade');
            $table->foreignId('mapel_id')->nullable()->constrained('mapels')->onDelete('cascade');
            
            // Remove the jadwal_id foreign key
            $table->dropForeign(['jadwal_id']);
            $table->dropColumn('jadwal_id');
        });
    }
};
