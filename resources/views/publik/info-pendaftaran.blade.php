@php
    use Illuminate\Support\Carbon;

    $tanggal = function (?string $nilai) {
        if (! $nilai) {
            return null;
        }

        try {
            return Carbon::parse($nilai)->translatedFormat('j F Y');
        } catch (\Throwable) {
            return $nilai;
        }
    };
@endphp

<x-layouts.public judul="Info Pendaftaran">
    <div class="mx-auto max-w-public px-4 py-10 sm:px-6 desktop:py-14">
        <header class="max-w-3xl">
            <p class="text-small font-semibold uppercase tracking-wide text-primary-700">Penerimaan Murid Baru {{ $tahunAjaran }}</p>
            <h1 class="mt-2 text-h1 desktop:text-h1-lg">Info Pendaftaran</h1>
            <p class="mt-3 text-body-lg text-ink-muted">
                Semua yang perlu Bapak/Ibu siapkan sebelum mendaftar: jadwal, kuota, biaya, syarat dokumen, dan alur pendaftaran.
            </p>
        </header>

        @if (! $dibuka)
            <div class="mt-6">
                <x-banner type="info" judul="Pendaftaran sedang ditutup">
                    Pendaftaran tahun ajaran {{ $tahunAjaran }} belum dibuka atau sudah ditutup. Silakan hubungi sekolah untuk informasi berikutnya.
                </x-banner>
            </div>
        @endif

        <section class="mt-8 grid gap-4 tablet:grid-cols-2">
            <div class="card card-pad">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
                        <x-icon name="calendar" :size="20" />
                    </span>
                    <div>
                        <h2 class="text-h3">Jadwal Penerimaan</h2>
                        <p class="mt-1 text-body text-ink-muted">
                            @if ($tanggalBuka || $tanggalTutup)
                                {{ $tanggal($tanggalBuka) ?? '—' }} &ndash; {{ $tanggal($tanggalTutup) ?? '—' }}
                            @else
                                Jadwal penerimaan akan diumumkan oleh sekolah.
                            @endif
                        </p>
                        <p class="mt-2 text-small text-ink-muted">Tahun ajaran {{ $tahunAjaran }}</p>
                    </div>
                </div>
            </div>

            <div class="card card-pad">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-pill bg-primary-50 text-primary-700">
                        <x-icon name="wallet" :size="20" />
                    </span>
                    <div>
                        <h2 class="text-h3">Biaya</h2>
                        <dl class="mt-2 space-y-1.5 text-body">
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-muted">Biaya formulir</dt>
                                <dd class="font-semibold text-ink">Rp{{ number_format($biayaFormulir, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-muted">Uang pangkal</dt>
                                <dd class="font-semibold text-ink">Rp{{ number_format($biayaUangPangkal, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-4">
                                <dt class="text-ink-muted">Cicilan</dt>
                                <dd class="font-semibold text-ink">Maks. {{ $maksCicilan }} bulan</dd>
                            </div>
                        </dl>
                        <p class="mt-2 text-small text-warning-700">Biaya formulir tidak dapat dikembalikan.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-8">
            <h2 class="text-h2">Rincian Biaya Pendaftaran / Uang Pangkal</h2>
            <div class="mt-3 card card-pad">
                @if (! empty($rincianUangPangkal) && $rincianUangPangkal->isNotEmpty())
                    <ul class="divide-y divide-line">
                        @foreach ($rincianUangPangkal as $item)
                            <li class="flex items-start justify-between gap-4 py-2.5 text-body">
                                <span class="min-w-0 text-ink-muted">{{ $item['nama'] }}</span>
                                <span class="shrink-0 font-semibold text-ink">Rp{{ number_format($item['nominal'], 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-1 flex items-center justify-between gap-4 border-t-2 border-line pt-3 text-body">
                        <span class="font-semibold text-ink">Total</span>
                        <span class="shrink-0 font-heading text-h4 text-ink">Rp{{ number_format($totalRincianUangPangkal, 0, ',', '.') }}</span>
                    </div>
                    <p class="mt-3 text-small text-ink-muted">Uang pangkal dapat dicicil (maks. {{ $maksCicilan }} bulan). Nominal target pembayaran mengikuti Pengaturan sekolah.</p>
                @else
                    <p class="text-body text-ink-muted">Rincian biaya pendaftaran / uang pangkal belum diisi oleh sekolah.</p>
                @endif
            </div>
        </section>

        <section class="mt-8">
            <h2 class="text-h2">Sisa Kuota per Kelompok</h2>
            <div class="mt-3 overflow-hidden rounded-lg border border-line bg-surface">
                <table class="w-full text-left text-body">
                    <thead class="bg-canvas text-small font-semibold uppercase tracking-wide text-ink-muted">
                        <tr>
                            <th class="px-4 py-3">Kelompok</th>
                            <th class="px-4 py-3">Usia</th>
                            <th class="px-4 py-3">Naungan</th>
                            <th class="px-4 py-3 text-right">Sisa kuota</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($kelompok as $k)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-ink">{{ $k->nama }}</td>
                                <td class="px-4 py-3 text-ink-muted">{{ $k->rentang_usia }}</td>
                                <td class="px-4 py-3 text-ink-muted">{{ $k->naungan }}</td>
                                <td class="px-4 py-3 text-right">
                                    @if ($k->penuh($tahunAjaran))
                                        <span class="badge-neutral"><x-icon name="info" :size="14" /> Penuh</span>
                                    @elseif ($k->menipis($tahunAjaran))
                                        <span class="badge-warning"><x-icon name="alert" :size="14" /> {{ $k->sisaKuota($tahunAjaran) }}</span>
                                    @else
                                        <span class="font-semibold text-ink">{{ $k->sisaKuota($tahunAjaran) }}</span>
                                        <span class="text-ink-muted">/ {{ $k->kuota }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-2 text-small text-ink-muted">Kuota dihitung dari pendaftar yang sudah diterima. Data dapat berubah sewaktu-waktu.</p>
        </section>

        <section class="mt-8 grid gap-4 desktop:grid-cols-2">
            <div class="card card-pad">
                <h2 class="text-h2">Persyaratan</h2>
                <ul class="mt-3 space-y-2">
                    @foreach ($persyaratan as $butir)
                        <li class="flex items-start gap-2.5 text-body text-ink-muted">
                            <x-icon name="check-circle" :size="18" class="mt-0.5 text-primary-700" />
                            <span>{{ $butir }}</span>
                        </li>
                    @endforeach
                </ul>
                @if (empty($persyaratan))
                    <p class="mt-3 text-body text-ink-muted">Persyaratan belum diisi oleh sekolah.</p>
                @endif
            </div>

            <div class="card card-pad">
                <h2 class="text-h2">Berkas Fisik</h2>
                <p class="mt-2 text-small text-ink-muted">Meskipun pendaftaran dilakukan online, berkas fisik tetap wajib diserahkan langsung ke sekolah.</p>
                <ul class="mt-3 space-y-2">
                    @foreach ($berkasFisik as $butir)
                        <li class="flex items-start gap-2.5 text-body text-ink-muted">
                            <x-icon name="document" :size="18" class="mt-0.5 text-primary-700" />
                            <span>{{ $butir }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="mt-8">
            <h2 class="text-h2">Alur Pendaftaran</h2>
            <div class="mt-3 grid gap-3">
                @foreach ([
                    ['Buat akun', 'Daftar memakai nama, nomor WhatsApp, email, dan kata sandi.'],
                    ['Bayar biaya formulir', 'Transfer Rp'.number_format($biayaFormulir, 0, ',', '.').' ke rekening sekolah, lalu unggah bukti pembayaran.'],
                    ['Isi formulir dan unggah dokumen', 'Terbuka setelah bukti pembayaran diverifikasi admin.'],
                    ['Tunggu verifikasi data', 'Bila ada yang perlu diperbaiki, Bapak/Ibu akan melihat catatan dari sekolah.'],
                    ['Serahkan berkas fisik', 'Setelah dinyatakan diterima, serahkan berkas cetak ke sekolah.'],
                    ['Bayar uang pangkal', 'Pilih lunas atau cicilan maksimal '.$maksCicilan.' bulan.'],
                ] as $i => $langkah)
                    <div class="flex items-start gap-3 rounded-md border border-line bg-surface p-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-pill bg-primary-600 text-small font-bold text-white">{{ $i + 1 }}</span>
                        <div>
                            <p class="font-semibold text-ink">{{ $langkah[0] }}</p>
                            <p class="mt-0.5 text-small text-ink-muted">{{ $langkah[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="mt-10 rounded-lg border border-primary-600/20 bg-primary-50 p-6 text-center">
            <h2 class="text-h3 text-primary-700">Siap mendaftar?</h2>
            <p class="mt-2 text-body text-ink-muted">Pendaftaran memakan waktu sekitar 15–20 menit dan bisa disimpan untuk dilanjutkan nanti.</p>
            <div class="mt-4 flex flex-col justify-center gap-3 sm:flex-row">
                @auth
                    <a href="{{ route('ortu.pendaftaran') }}" class="btn-primary sm:w-auto">Buka Pendaftaran</a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary sm:w-auto">Daftar Sekarang</a>
                @endauth
                <x-wa-button label="Chat WhatsApp" class="sm:w-auto" />
            </div>
        </div>
    </div>
</x-layouts.public>
