<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $table = 'audit_log';

    protected $primaryKey = 'id_log';

    public $timestamps = false;

    protected $fillable = ['id_user', 'aksi', 'objek', 'objek_id', 'keterangan', 'ip', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public static function catat(string $aksi, ?Model $objek = null, ?string $keterangan = null): void
    {
        static::create([
            'id_user' => auth()->id(),
            'aksi' => $aksi,
            'objek' => $objek ? class_basename($objek) : null,
            'objek_id' => $objek?->getKey(),
            'keterangan' => $keterangan,
            'ip' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
