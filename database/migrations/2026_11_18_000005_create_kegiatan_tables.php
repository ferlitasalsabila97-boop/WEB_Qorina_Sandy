<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id('id_kegiatan');
            $table->foreignId('id_admin')->nullable()->constrained('users', 'id_user');
            $table->string('judul');
            $table->date('tanggal');
            $table->text('deskripsi')->nullable();
            $table->string('kategori', 40)->default('Belajar');
            $table->timestamps();
        });

        Schema::create('kegiatan_media', function (Blueprint $table) {
            $table->id('id_media');
            $table->foreignId('id_kegiatan')->constrained('kegiatan', 'id_kegiatan')->cascadeOnDelete();
            $table->enum('tipe', ['foto', 'video']);
            $table->string('file_url'); // path disk publik atau URL video eksternal
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan_media');
        Schema::dropIfExists('kegiatan');
    }
};
