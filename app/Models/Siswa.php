<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'nis',
        'id_ortu',
        'nama',
        'nama_panggilan',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'kebutuhan_khusus',
        'data_tambahan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'kebutuhan_khusus' => 'boolean',
            'data_tambahan' => 'array',
        ];
    }

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'id_ortu', 'id_ortu');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_siswa', 'id_siswa');
    }

    public function pendaftaranTerbaru()
    {
        return $this->pendaftaran()->latest('id_pendaftaran')->first();
    }

    public function getUsiaAttribute(): ?int
    {
        return $this->tanggal_lahir?->age;
    }
}
