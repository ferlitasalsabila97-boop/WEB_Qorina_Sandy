<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnalisisImport extends Model
{
    protected $table = 'analisis_import';

    protected $primaryKey = 'id_import';

    protected $fillable = ['jenis', 'nama_file', 'data', 'diimpor_oleh', 'diimpor_pada'];

    protected function casts(): array
    {
        return ['data' => 'array', 'diimpor_pada' => 'datetime'];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diimpor_oleh', 'id_user');
    }

    public static function terbaru(string $jenis): ?self
    {
        return static::where('jenis', $jenis)->latest('id_import')->first();
    }
}
