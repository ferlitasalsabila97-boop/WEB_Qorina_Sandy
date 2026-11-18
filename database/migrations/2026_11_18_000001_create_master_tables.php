<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelompok_usia', function (Blueprint $table) {
            $table->id('id_kelompok');
            $table->string('nama', 30);
            $table->string('rentang_usia', 30);
            $table->string('naungan', 60);
            $table->unsignedInteger('kuota')->default(0);
            $table->unsignedInteger('ambang_menipis')->default(5);
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('pengaturan', function (Blueprint $table) {
            $table->string('kunci', 60)->primary();
            $table->text('nilai')->nullable();
            $table->string('grup', 30)->default('umum');
            $table->timestamps();
        });

        Schema::create('konten', function (Blueprint $table) {
            $table->id('id_konten');
            $table->string('slug', 80)->unique();
            $table->string('judul')->nullable();
            $table->longText('isi')->nullable();
            $table->string('gambar')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('guru', function (Blueprint $table) {
            $table->id('id_guru');
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->boolean('tampil')->default(true);
            $table->timestamps();
        });

        Schema::create('faq', function (Blueprint $table) {
            $table->id('id_faq');
            $table->string('pertanyaan');
            $table->text('jawaban');
            $table->string('kategori', 40)->default('Pendaftaran');
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->boolean('tampil')->default(true);
            $table->timestamps();
        });

        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id('id_pengumuman');
            $table->string('judul');
            $table->text('isi')->nullable();
            $table->date('mulai')->nullable();
            $table->date('selesai')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('faq');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('konten');
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('kelompok_usia');
    }
};
