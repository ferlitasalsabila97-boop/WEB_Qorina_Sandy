<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Pengaturan key-value (AGENTS.md 11 / design.md 8.13).
 */
class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $primaryKey = 'kunci';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['kunci', 'nilai', 'grup'];

    public static function get(string $kunci, mixed $default = null): mixed
    {
        return Cache::rememberForever('pengaturan.'.$kunci, function () use ($kunci, $default) {
            $row = static::find($kunci);

            return $row?->nilai ?? $default;
        });
    }

    public static function set(string $kunci, mixed $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        Cache::forget('pengaturan.'.$kunci);
    }

    public static function lupakanCache(): void
    {
        foreach (static::pluck('kunci') as $kunci) {
            Cache::forget('pengaturan.'.$kunci);
        }
    }

    public static function angka(string $kunci, int $default = 0): int
    {
        return (int) static::get($kunci, $default);
    }

    public static function boolean(string $kunci, bool $default = false): bool
    {
        $nilai = static::get($kunci);

        return $nilai === null ? $default : filter_var($nilai, FILTER_VALIDATE_BOOLEAN);
    }
}
