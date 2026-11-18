<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Services\AlurPendaftaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaSayaController extends Controller
{
    public function __invoke(Request $request, AlurPendaftaran $alur): View
    {
        $user = $request->user();
        $pendaftaran = $alur->pendaftaranAktif($user);
        $kondisi = $alur->kondisi($pendaftaran);

        return view('ortu.beranda', [
            'user' => $user,
            'pendaftaran' => $pendaftaran,
            'kondisi' => $kondisi,
            'tahap' => $pendaftaran ? $alur->tahap($pendaftaran) : 1,
            'pengumuman' => Pengumuman::tampil()->latest('id_pengumuman')->limit(2)->get(),
            'tahunAjaran' => $alur->tahunAjaran(),
        ]);
    }
}
