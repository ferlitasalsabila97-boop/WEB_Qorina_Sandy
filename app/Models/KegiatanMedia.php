<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KegiatanMedia extends Model
{
    protected $table = 'kegiatan_media';

    protected $primaryKey = 'id_media';

    protected $fillable = ['id_kegiatan', 'tipe', 'file_url', 'urutan'];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan', 'id_kegiatan');
    }

    public function url(): string
    {
        return str_starts_with($this->file_url, 'http')
            ? $this->file_url
            : asset('storage/'.$this->file_url);
    }
}
