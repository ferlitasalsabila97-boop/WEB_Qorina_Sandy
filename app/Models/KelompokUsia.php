<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KelompokUsia extends Model
{
    use HasFactory;

    protected $table = 'kelompok_usia';

    protected $primaryKey = 'id_kelompok';

    protected $fillable = [
        'nama',
        'rentang_usia',
        'naungan',
        'kuota',
        'ambang_menipis',
        'urutan',
    ];

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_kelompok', 'id_kelompok');
    }

    /** Jumlah pendaftar yang sudah Diterima pada tahun ajaran tertentu. */
    public function terisi(?string $tahunAjaran = null): int
    {
        return $this->pendaftaran()
            ->where('status', 'diterima')
            ->when($tahunAjaran, fn ($q) => $q->where('tahun_ajaran', $tahunAjaran))
            ->count();
    }

    public function sisaKuota(?string $tahunAjaran = null): int
    {
        return max(0, $this->kuota - $this->terisi($tahunAjaran));
    }

    public function penuh(?string $tahunAjaran = null): bool
    {
        return $this->sisaKuota($tahunAjaran) <= 0;
    }

    public function menipis(?string $tahunAjaran = null): bool
    {
        $sisa = $this->sisaKuota($tahunAjaran);

        return $sisa > 0 && $sisa <= (int) ($this->ambang_menipis ?: 5);
    }
}
