<?php

namespace App\Http\Controllers\Ortu;

use App\Enums\JenisPembayaran;
use App\Http\Controllers\Controller;
use App\Services\AlurPendaftaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function __invoke(Request $request, AlurPendaftaran $alur): View
    {
        $pendaftaran = $alur->pendaftaranAktif($request->user());

        $formulir = $pendaftaran
            ? $pendaftaran->pembayaran()->where('jenis', JenisPembayaran::Formulir)->latest('id_bayar')->first()
            : null;

        $tagihan = $pendaftaran
            ? $pendaftaran->pembayaran()->where('jenis', JenisPembayaran::UangPangkal)->orderBy('cicilan_ke')->get()
            : collect();

        $riwayat = $pendaftaran
            ? $pendaftaran->pembayaran()->latest('id_bayar')->get()
            : collect();

        return view('ortu.pembayaran', [
            'pendaftaran' => $pendaftaran,
            'formulir' => $formulir,
            'tagihan' => $tagihan,
            'riwayat' => $riwayat,
            'total' => $pendaftaran ? $alur->totalTagihanUangPangkal($pendaftaran) : 0,
            'dibayar' => $pendaftaran ? $alur->totalDibayarUangPangkal($pendaftaran) : 0,
        ]);
    }
}
