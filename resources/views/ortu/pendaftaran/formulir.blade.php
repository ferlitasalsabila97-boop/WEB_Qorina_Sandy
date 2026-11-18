@php
    $judulLangkah = [
        1 => 'Data Calon Murid',
        2 => 'Data Orang Tua/Wali',
        3 => 'Dokumen',
        4 => 'Angket',
        5 => 'Tinjau dan Kirim',
    ];
    $persen = (int) round($langkah / 5 * 100);
@endphp

<x-layouts.ortu judul="Formulir Pendaftaran" judul-halaman="Formulir Pendaftaran">
    <div class="mb-5">
        <x-stepper-makro :tahap-aktif="2" />
    </div>

    <div class="card card-pad">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="text-small font-semibold uppercase tracking-wide text-ink-muted">
                Langkah {{ $langkah }} dari 5
            </p>
            <p class="text-small text-ink-muted">{{ $persen }}%</p>
        </div>
        <div class="mt-2 h-2 overflow-hidden rounded-pill bg-disabled">
            <div class="h-full rounded-pill bg-primary-600 transition-all" style="width: {{ $persen }}%"></div>
        </div>
        <h2 class="mt-4 text-h2">{{ $judulLangkah[$langkah] }}</h2>

        @if ($langkah === 1)
            <p class="mt-1 text-small text-ink-muted">Isi sesuai akta kelahiran dan data anak saat ini.</p>
        @elseif ($langkah === 2)
            <p class="mt-1 text-small text-ink-muted">Data ini dipakai sekolah untuk berkomunikasi dan administrasi.</p>
        @elseif ($langkah === 3)
            <p class="mt-1 text-small text-ink-muted">Unggah empat dokumen berikut. Berkas fisik tetap diserahkan ke sekolah.</p>
        @elseif ($langkah === 4)
            <p class="mt-1 text-small text-ink-muted">Perkiraan waktu pengisian 3–5 menit. Jawaban membantu sekolah melayani Bapak/Ibu lebih baik.</p>
        @else
            <p class="mt-1 text-small text-ink-muted">Periksa kembali data sebelum dikirim. Data dapat diperbaiki bila sekolah memintanya.</p>
        @endif
    </div>

    <div class="mt-4">
        @include('ortu.pendaftaran.langkah.'.$langkah)
    </div>
</x-layouts.ortu>
