<?php

namespace App\Http\Controllers;

use App\Models\DokumenPersyaratan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Penyajian berkas privat (dokumen identitas dan bukti bayar).
 * Hanya admin dan pemilik berkas yang boleh membuka (AGENTS.md 16).
 */
class BerkasController extends Controller
{
    public function dokumen(Request $request, DokumenPersyaratan $dokumen): StreamedResponse
    {
        abort_unless($this->boleh($request, $dokumen->pendaftaran), 403, 'Bapak/Ibu tidak memiliki akses ke berkas ini.');
        abort_unless($dokumen->file_path && Storage::disk('local')->exists($dokumen->file_path), 404);

        $nama = $dokumen->jenis_dokumen->label().'.'.pathinfo($dokumen->file_path, PATHINFO_EXTENSION);
        $nama = str_replace(['/', '\\'], '-', $nama);

        return Storage::disk('local')->response($dokumen->file_path, $nama);
    }

    public function buktiBayar(Request $request, Pembayaran $pembayaran): StreamedResponse
    {
        abort_unless($this->boleh($request, $pembayaran->pendaftaran), 403, 'Bapak/Ibu tidak memiliki akses ke berkas ini.');
        abort_unless($pembayaran->bukti_bayar && Storage::disk('local')->exists($pembayaran->bukti_bayar), 404);

        return Storage::disk('local')->response($pembayaran->bukti_bayar, 'Bukti Pembayaran.'.pathinfo($pembayaran->bukti_bayar, PATHINFO_EXTENSION));
    }

    private function boleh(Request $request, mixed $pendaftaran): bool
    {
        $user = $request->user();

        if (! $pendaftaran || ! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $pendaftaran->siswa?->orangTua?->id_user === $user->id_user;
    }
}
