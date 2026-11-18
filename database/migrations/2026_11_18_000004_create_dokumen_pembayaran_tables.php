<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_persyaratan', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->foreignId('id_pendaftaran')->constrained('pendaftaran', 'id_pendaftaran')->cascadeOnDelete();
            $table->enum('jenis_dokumen', ['akta_kelahiran', 'kartu_keluarga', 'ktp_orang_tua', 'pas_foto']);
            $table->string('file_path');
            $table->enum('status', ['menunggu', 'valid', 'perlu_perbaikan'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users', 'id_user');
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();

            $table->unique(['id_pendaftaran', 'jenis_dokumen']);
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_bayar');
            $table->foreignId('id_pendaftaran')->constrained('pendaftaran', 'id_pendaftaran')->cascadeOnDelete();
            $table->enum('jenis', ['formulir', 'uang_pangkal']);
            $table->unsignedInteger('nominal');
            $table->unsignedTinyInteger('cicilan_ke')->nullable();
            $table->string('periode_tagihan', 20)->nullable();
            $table->date('jatuh_tempo')->nullable();
            $table->enum('metode', ['transfer', 'tunai'])->default('transfer');
            $table->string('bukti_bayar')->nullable();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('users', 'id_user');
            $table->enum('status', [
                'belum_bayar',
                'menunggu_verifikasi',
                'menunggu_konfirmasi',
                'terverifikasi',
                'cicilan_berjalan',
                'lunas',
                'ditolak',
            ])->default('menunggu_verifikasi');
            $table->text('catatan')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users', 'id_user');
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();

            $table->index(['id_pendaftaran', 'jenis', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('dokumen_persyaratan');
    }
};
