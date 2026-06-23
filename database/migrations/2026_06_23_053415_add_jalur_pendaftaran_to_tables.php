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
        // 1. Tambah kolom jalur_pendaftaran di tabel mahasiswas
        Schema::table('mahasiswas', function (Blueprint $table) {
            if (!Schema::hasColumn('mahasiswas', 'jalur_pendaftaran')) {
                $table->string('jalur_pendaftaran')->nullable()->after('email');
            }
        });

        // 2. Tambah kolom disetujui_oleh di tabel pendaftarans
        Schema::table('pendaftarans', function (Blueprint $table) {
            if (!Schema::hasColumn('pendaftarans', 'disetujui_oleh')) {
                $table->string('disetujui_oleh')->nullable()->after('tanggal_daftar');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            if (Schema::hasColumn('mahasiswas', 'jalur_pendaftaran')) {
                $table->dropColumn('jalur_pendaftaran');
            }
        });

        Schema::table('pendaftarans', function (Blueprint $table) {
            if (Schema::hasColumn('pendaftarans', 'disetujui_oleh')) {
                $table->dropColumn('disetujui_oleh');
            }
        });
    }
};