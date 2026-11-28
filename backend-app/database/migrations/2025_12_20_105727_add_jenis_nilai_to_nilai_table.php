<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tahap 1: Buat index pengganti untuk siswa_id agar foreign key tidak terkunci
        Schema::table('nilai', function (Blueprint $table) {
            $table->enum('jenis_nilai', ['harian', 'uts', 'uas'])
                  ->after('mapel_id')
                  ->default('harian');

            $table->foreignId('kelas_id')
                  ->nullable()
                  ->after('mapel_id')
                  ->constrained('kelas')
                  ->onDelete('cascade');

            $table->index('siswa_id');
        });

        // Tahap 2: Hapus unique lama dan pasang unique baru
        Schema::table('nilai', function (Blueprint $table) {
            $table->dropUnique(['siswa_id', 'mapel_id', 'semester', 'tahun_ajaran']);

            $table->unique([
                'siswa_id',
                'mapel_id',
                'kelas_id',
                'semester',
                'tahun_ajaran',
                'jenis_nilai'
            ], 'nilai_unique_full');
        });
    }

    public function down(): void
    {
        Schema::table('nilai', function (Blueprint $table) {
            $table->unique([
                'siswa_id',
                'mapel_id',
                'semester',
                'tahun_ajaran'
            ]);
        });

        Schema::table('nilai', function (Blueprint $table) {
            $table->dropUnique('nilai_unique_full');
            $table->dropIndex(['siswa_id']);
            $table->dropForeign(['kelas_id']);
            $table->dropColumn(['jenis_nilai', 'kelas_id']);
        });
    }
};