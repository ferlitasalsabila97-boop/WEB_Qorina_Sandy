<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class OrangTua extends Model
{
    use HasFactory;

    protected $table = 'orang_tua';

    protected $primaryKey = 'id_ortu';

    protected $fillable = [
        'id_user',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan',
        'alamat',
        'telp',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_ortu', 'id_ortu');
    }

    /** Semua pendaftaran milik anak-anak dari orang tua ini. */
    public function pendaftaran(): HasManyThrough
    {
        return $this->hasManyThrough(
            Pendaftaran::class,
            Siswa::class,
            'id_ortu',
            'id_siswa',
            'id_ortu',
            'id_siswa'
        );
    }
}
