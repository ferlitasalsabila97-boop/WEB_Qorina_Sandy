<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id('id_pendaftaran');
            $table->string('nomor_registrasi', 30)->unique();
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->cascadeOnDelete();
            $table->foreignId('id_kelompok')->constrained('kelompok_usia', 'id_kelompok');
            $table->string('tahun_ajaran', 20);
            $table->enum('jenis', ['baru', 'daftar_ulang'])->default('baru');
            $table->enum('status', [
                'menunggu_pembayaran_formulir',
                'menunggu_verifikasi',
                'perlu_perbaikan',
                'diterima',
                'tidak_diterima_kuota_penuh',
            ])->default('menunggu_pembayaran_formulir');
            $table->enum('status_berkas_fisik', ['belum', 'sudah'])->default('belum');
            $table->json('angket')->nullable();
            $table->boolean('setuju_data_benar')->default(false);
            $table->boolean('setuju_kesanggupan')->default(false);
            $table->timestamp('dikirim_pada')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users', 'id_user');
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['tahun_ajaran', 'status']);
        });

        // Data ayah / ibu / wali per pendaftaran (snapshot tiap tahun ajaran).
        Schema::create('pendaftar_keluarga', function (Blueprint $table) {
            $table->id('id_keluarga');
            $table->foreignId('id_pendaftaran')->constrained('pendaftaran', 'id_pendaftaran')->cascadeOnDelete();
            $table->enum('peran', ['ayah', 'ibu', 'wali']);
            $table->string('nama')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();

            $table->unique(['id_pendaftaran', 'peran']);
        });

        Schema::create('catatan_perbaikan', function (Blueprint $table) {
            $table->id('id_catatan');
            $table->foreignId('id_pendaftaran')->constrained('pendaftaran', 'id_pendaftaran')->cascadeOnDelete();
            $table->string('bagian', 40); // murid | orang_tua | dokumen | angket
            $table->text('catatan');
            $table->foreignId('created_by')->nullable()->constrained('users', 'id_user');
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('draf_pendaftaran', function (Blueprint $table) {
            $table->id('id_draf');
            $table->foreignId('id_user')->unique()->constrained('users', 'id_user')->cascadeOnDelete();
            $table->unsignedTinyInteger('langkah')->default(1);
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('draf_pendaftaran');
        Schema::dropIfExists('catatan_perbaikan');
        Schema::dropIfExists('pendaftar_keluarga');
        Schema::dropIfExists('pendaftaran');
    }
};
