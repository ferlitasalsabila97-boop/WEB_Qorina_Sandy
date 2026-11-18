<?php

namespace App\Models;

use App\Enums\JenisPembayaran;
use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'id_bayar';

    protected $fillable = [
        'id_pendaftaran',
        'jenis',
        'nominal',
        'cicilan_ke',
        'periode_tagihan',
        'jatuh_tempo',
        'metode',
        'bukti_bayar',
        'dicatat_oleh',
        'status',
        'catatan',
        'diverifikasi_oleh',
        'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisPembayaran::class,
            'metode' => MetodePembayaran::class,
            'status' => StatusPembayaran::class,
            'jatuh_tempo' => 'date',
            'diverifikasi_pada' => 'datetime',
            'nominal' => 'integer',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function dicatatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh', 'id_user');
    }

    public function diverifikasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh', 'id_user');
    }

    public function rupiah(): string
    {
        return 'Rp'.number_format($this->nominal, 0, ',', '.');
    }

    public function sudahDikonfirmasi(): bool
    {
        return in_array($this->status, [
            StatusPembayaran::Terverifikasi,
            StatusPembayaran::CicilanBerjalan,
            StatusPembayaran::Lunas,
        ], true);
    }
}
