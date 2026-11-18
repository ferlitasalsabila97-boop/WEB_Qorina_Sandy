<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftarKeluarga extends Model
{
    protected $table = 'pendaftar_keluarga';

    protected $primaryKey = 'id_keluarga';

    protected $fillable = ['id_pendaftaran', 'peran', 'nama', 'data'];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function labelPeran(): string
    {
        return match ($this->peran) {
            'ayah' => 'Ayah Kandung',
            'ibu' => 'Ibu Kandung',
            'wali' => 'Wali',
            default => ucfirst($this->peran),
        };
    }
}
