<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnalisisImport;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalisisController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'murid');

        $importMurid = AnalisisImport::terbaru('murid_baru');
        $importGuru = AnalisisImport::terbaru('absensi_guru');

        return view('admin.analisis.index', [
            'tab' => $tab,
            'dataMurid' => $importMurid?->data,
            'imporMuridPada' => $importMurid?->diimpor_pada,
            'dataGuru' => $importGuru?->data,
            'imporGuruPada' => $importGuru?->diimpor_pada,
        ]);
    }

    public function impor(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:murid_baru,absensi_guru'],
            'berkas' => ['required', 'file', 'mimes:json,csv,txt', 'max:5120'],
        ], [
            'berkas.required' => 'Pilih berkas JSON atau CSV dari tim SM.',
            'berkas.mimes' => 'Format berkas harus JSON atau CSV.',
        ]);

        $file = $request->file('berkas');
        $namaFile = $file->getClientOriginalName();
        $isi = file_get_contents($file->getRealPath());

        $dataParsed = null;
        if (str_ends_with(strtolower($namaFile), '.json')) {
            $dataParsed = json_decode($isi, true);
        } else {
            // Parse CSV sederhana
            $baris = explode("\n", str_replace("\r", '', $isi));
            $header = null;
            $rows = [];
            foreach ($baris as $line) {
                if (! trim($line)) continue;
                $cols = str_getcsv($line);
                if (! $header) {
                    $header = $cols;
                } else {
                    $rows[] = array_combine($header, array_pad($cols, count($header), ''));
                }
            }
            $dataParsed = ['rows' => $rows];
        }

        AnalisisImport::create([
            'jenis' => $data['jenis'],
            'nama_file' => $namaFile,
            'data' => $dataParsed,
            'diimpor_oleh' => $request->user()->id_user,
            'diimpor_pada' => now(),
        ]);

        AuditLog::catat('impor_analisis', null, 'Mengimpor hasil analisis '.$data['jenis'].' ('.$namaFile.').');

        return redirect()->route('admin.analisis', ['tab' => $data['jenis'] === 'absensi_guru' ? 'guru' : 'murid'])
            ->with('sukses', 'Hasil analisis '.$namaFile.' berhasil diimpor.');
    }
}
