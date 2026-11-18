<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanPerbaikan extends Model
{
    protected $table = 'catatan_perbaikan';

    protected $primaryKey = 'id_catatan';

    protected $fillable = ['id_pendaftaran', 'bagian', 'catatan', 'created_by', 'selesai_pada'];

    protected function casts(): array
    {
        return ['selesai_pada' => 'datetime'];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function labelBagian(): string
    {
        return match ($this->bagian) {
            'murid' => 'Data Calon Murid',
            'orang_tua' => 'Data Orang Tua/Wali',
            'dokumen' => 'Dokumen',
            'angket' => 'Angket',
            default => ucfirst($this->bagian),
        };
    }

    public function langkahFormulir(): int
    {
        return match ($this->bagian) {
            'murid' => 1,
            'orang_tua' => 2,
            'dokumen' => 3,
            'angket' => 4,
            default => 1,
        };
    }
}
