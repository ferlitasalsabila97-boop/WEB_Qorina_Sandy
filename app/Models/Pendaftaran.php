<?php

namespace App\Models;

use App\Enums\StatusPendaftaran;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';

    protected $primaryKey = 'id_pendaftaran';

    protected $fillable = [
        'nomor_registrasi',
        'id_siswa',
        'id_kelompok',
        'tahun_ajaran',
        'jenis',
        'status',
        'status_berkas_fisik',
        'angket',
        'setuju_data_benar',
        'setuju_kesanggupan',
        'dikirim_pada',
        'diverifikasi_oleh',
        'diverifikasi_pada',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusPendaftaran::class,
            'angket' => 'array',
            'setuju_data_benar' => 'boolean',
            'setuju_kesanggupan' => 'boolean',
            'dikirim_pada' => 'datetime',
            'diverifikasi_pada' => 'datetime',
            'status_berkas_fisik' => 'string',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function kelompok(): BelongsTo
    {
        return $this->belongsTo(KelompokUsia::class, 'id_kelompok', 'id_kelompok');
    }

    public function diverifikasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh', 'id_user');
    }

    public function keluarga(): HasMany
    {
        return $this->hasMany(PendaftarKeluarga::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(DokumenPersyaratan::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function catatanPerbaikan(): HasMany
    {
        return $this->hasMany(CatatanPerbaikan::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function pembayaranFormulir(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_pendaftaran', 'id_pendaftaran')
            ->where('jenis', 'formulir')
            ->latestOfMany('id_bayar');
    }

    /** Riwayat pembayaran uang pangkal (transfer/tunai, termasuk yang menunggu konfirmasi). */
    public function tagihanUangPangkal(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'id_pendaftaran', 'id_pendaftaran')
            ->where('jenis', 'uang_pangkal')
            ->orderBy('id_bayar');
    }

    /** Target total uang pangkal sesuai pengaturan sekolah. */
    public function totalUangPangkal(): int
    {
        return (int) Pengaturan::angka('biaya_uang_pangkal', 2685000);
    }

    public function totalDibayar(): int
    {
        return (int) $this->pembayaran()
            ->where('jenis', 'uang_pangkal')
            ->whereIn('status', ['terverifikasi', 'lunas', 'cicilan_berjalan'])
            ->sum('nominal');
    }

    public function sisaUangPangkal(): int
    {
        return max(0, $this->totalUangPangkal() - $this->totalDibayar());
    }

    public function punyaCatatanPerbaikan(): bool
    {
        return $this->catatanPerbaikan()->whereNull('selesai_pada')->exists();
    }
}
