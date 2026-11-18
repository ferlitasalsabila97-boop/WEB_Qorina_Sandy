<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_log', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_user')->nullable()->constrained('users', 'id_user');
            $table->string('aksi', 60); // verifikasi_pembayaran, terima_pendaftaran, catat_tunai, ...
            $table->string('objek', 60)->nullable();
            $table->unsignedBigInteger('objek_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['objek', 'objek_id']);
        });

        Schema::create('analisis_import', function (Blueprint $table) {
            $table->id('id_import');
            $table->enum('jenis', ['murid_baru', 'absensi_guru']);
            $table->string('nama_file');
            $table->json('data')->nullable();
            $table->foreignId('diimpor_oleh')->nullable()->constrained('users', 'id_user');
            $table->timestamp('diimpor_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analisis_import');
        Schema::dropIfExists('audit_log');
    }
};
