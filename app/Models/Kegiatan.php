<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $primaryKey = 'id_kegiatan';

    protected $fillable = ['id_admin', 'judul', 'tanggal', 'deskripsi', 'kategori'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }

    public function media(): HasMany
    {
        return $this->hasMany(KegiatanMedia::class, 'id_kegiatan', 'id_kegiatan')->orderBy('urutan');
    }

    public function fotoUtama(): ?KegiatanMedia
    {
        return $this->media()->where('tipe', 'foto')->first();
    }
}
