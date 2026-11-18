<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $primaryKey = 'id_pengumuman';

    protected $fillable = ['judul', 'isi', 'mulai', 'selesai', 'aktif'];

    protected function casts(): array
    {
        return [
            'mulai' => 'date',
            'selesai' => 'date',
            'aktif' => 'boolean',
        ];
    }

    /** Pengumuman yang layak tampil hari ini. */
    public function scopeTampil($query)
    {
        $hariIni = now()->toDateString();

        return $query->where('aktif', true)
            ->where(fn ($q) => $q->whereNull('mulai')->orWhere('mulai', '<=', $hariIni))
            ->where(fn ($q) => $q->whereNull('selesai')->orWhere('selesai', '>=', $hariIni));
    }
}
