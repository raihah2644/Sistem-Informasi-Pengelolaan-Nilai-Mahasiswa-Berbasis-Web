<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pertemuan_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->unsignedTinyInteger('pertemuan_ke');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->boolean('is_terbuka')->default(true);
            $table->timestamps();

            $table->unique(['kelas_id', 'pertemuan_ke']);
        });

        Schema::table('absensi', function (Blueprint $table) {
            $table->foreignId('pertemuan_id')->nullable()->after('kelas_id')
                ->constrained('pertemuan_kelas')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pertemuan_id');
        });
        Schema::dropIfExists('pertemuan_kelas');
    }
};
