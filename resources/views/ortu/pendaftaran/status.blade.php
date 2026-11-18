@php
    use App\Enums\StatusPembayaran;
    use App\Enums\StatusPendaftaran;

    $bayar = $pembayaranFormulir;
    $dikirim = $pendaftaran->dikirim_pada !== null;
    $status = $pendaftaran->status;
@endphp

<x-layouts.ortu judul="Status Pendaftaran">
    <div class="mb-4">
        <x-stepper-makro :tahap-aktif="$pendaftaran->status === StatusPendaftaran::Diterima ? 4 : ($dikirim ? 3 : 2)" />
    </div>

    {{-- Ringkasan pendaftaran --}}
    <section class="card card-pad">
        <div class="grid gap-2 text-small sm:grid-cols-2">
            <p><span class="text-ink-muted">Calon murid:</span> <span class="font-semibold text-ink">{{ $pendaftaran->siswa?->nama }}</span></p>
            <p><span class="text-ink-muted">Kelompok:</span> <span class="font-semibold text-ink">{{ $pendaftaran->kelompok?->nama ?? 'Belum dipilih' }}</span></p>
            <p><span class="text-ink-muted">Nomor registrasi:</span> <span class="font-semibold text-ink">{{ $pendaftaran->nomor_registrasi }}</span></p>
            <p><span class="text-ink-muted">Dikirim:</span> <span class="font-semibold text-ink">{{ $pendaftaran->dikirim_pada?->translatedFormat('j F Y, H:i') ?? 'Belum dikirim' }}</span></p>
        </div>
    </section>

    {{-- Kartu status --}}
    <section class="card mt-4 overflow-hidden">
        <div class="card-pad">
            @if (! $bayar || $bayar->status === StatusPembayaran::BelumBayar || $bayar->status === StatusPembayaran::MenungguVerifikasi || $bayar->status === StatusPembayaran::Ditolak)
                @php
                    $kondisi = match ($bayar?->status) {
                        StatusPembayaran::MenungguVerifikasi => ['warning', 'clock', 'Menunggu Verifikasi Pembayaran', 'Bukti pembayaran Bapak/Ibu sedang kami periksa. Perkiraan sampai 24 jam pada hari kerja.'],
                        StatusPembayaran::Ditolak => ['danger', 'alert', 'Bukti Pembayaran Ditolak', $bayar->catatan ?: 'Bukti pembayaran belum sesuai. Mohon unggah ulang bukti yang jelas.'],
                        default => ['neutral', 'wallet', 'Menunggu Pembayaran Formulir', 'Silakan bayar biaya formulir untuk mulai mengisi pendaftaran.'],
                    };
                @endphp

                <span @class(['badge', 'badge-'.$kondisi[0]])>
                    <x-icon :name="$kondisi[1]" :size="16" /> {{ $kondisi[2] }}
                </span>
                <p class="mt-2 text-body">{{ $kondisi[3] }}</p>

                <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                    <a href="{{ route('ortu.pendaftaran.bayar') }}" class="btn-primary">
                        {{ $bayar?->status === StatusPembayaran::Ditolak ? 'Unggah Ulang Bukti' : ($bayar?->status === StatusPembayaran::MenungguVerifikasi ? 'Lihat Bukti Saya' : 'Bayar Biaya Formulir') }}
                    </a>
                    <x-wa-button label="Chat WhatsApp" />
                </div>
            @elseif (! $dikirim)
                <span class="badge-primary"><x-icon name="check-circle" :size="16" /> Pembayaran Terverifikasi</span>
                <p class="mt-2 text-body">Silakan lengkapi formulir pendaftaran dan unggah dokumen.</p>
                <a href="{{ route('ortu.pendaftaran.formulir') }}" class="btn-primary mt-4">Isi Formulir</a>
            @elseif ($status === StatusPendaftaran::MenungguVerifikasi)
                <span class="badge-warning"><x-icon name="clock" :size="16" /> Menunggu Verifikasi</span>
                <p class="mt-2 text-body">Data pendaftaran sedang diperiksa oleh sekolah. Bapak/Ibu tidak perlu melakukan apa pun saat ini.</p>
            @elseif ($status === StatusPendaftaran::PerluPerbaikan)
                <span class="badge-warning"><x-icon name="pencil" :size="16" /> Perlu Perbaikan</span>
                <p class="mt-2 text-body">Ada data yang perlu diperbaiki. Silakan lihat catatan dari sekolah di bawah.</p>

                <ul class="mt-3 space-y-2">
                    @foreach ($pendaftaran->catatanPerbaikan->whereNull('selesai_pada') as $catatan)
                        <li class="rounded-md border border-warning-700/20 bg-warning-50 p-3 text-small">
                            <p class="font-semibold text-warning-700">{{ $catatan->labelBagian() }}</p>
                            <p class="mt-0.5 text-ink">{{ $catatan->catatan }}</p>
                            <a href="{{ route('ortu.pendaftaran.formulir', ['langkah' => $catatan->langkahFormulir()]) }}" class="btn-text mt-1">
                                Perbaiki bagian ini <x-icon name="arrow-right" :size="14" />
                            </a>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('ortu.pendaftaran.formulir') }}" class="btn-primary mt-4">Perbaiki Data</a>
            @elseif ($status === StatusPendaftaran::Diterima)
                <span class="badge-primary"><x-icon name="check-circle" :size="16" /> Diterima</span>
                <p class="mt-2 text-body">
                    Selamat, <span class="font-semibold">{{ $pendaftaran->siswa?->nama }}</span> diterima di kelompok
                    <span class="font-semibold">{{ $pendaftaran->kelompok?->nama }}</span>.
                </p>
                <ol class="mt-3 space-y-1.5 text-small text-ink-muted">
                    <li>1. Serahkan berkas fisik ke sekolah.</li>
                    <li>2. Pilih pembayaran uang pangkal (lunas atau cicilan).</li>
                </ol>
                <a href="{{ route('ortu.pendaftaran.uang-pangkal') }}" class="btn-primary mt-4">Pilih Pembayaran</a>
            @else
                <span class="badge-neutral"><x-icon name="info" :size="16" /> Tidak Diterima (Kuota Penuh)</span>
                <p class="mt-2 text-body">
                    Mohon maaf, kuota kelompok ini sudah penuh. Silakan hubungi sekolah untuk informasi lebih lanjut.
                </p>
                <x-wa-button label="Hubungi Sekolah" varian="primary" class="mt-4" />
            @endif
        </div>
    </section>

    {{-- Berkas fisik --}}
    @if ($status === StatusPendaftaran::Diterima || $dikirim)
        <section class="card card-pad mt-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-h4">Berkas Fisik</h2>
                @if ($pendaftaran->status_berkas_fisik === 'sudah')
                    <span class="badge-primary"><x-icon name="check-circle" :size="14" /> Sudah Diserahkan</span>
                @else
                    <span class="badge-warning"><x-icon name="alert" :size="14" /> Belum Diserahkan</span>
                @endif
            </div>
            <p class="mt-2 text-small text-ink-muted">
                Meskipun pendaftaran dilakukan online, berkas fisik tetap wajib diserahkan langsung ke sekolah:
                akta kelahiran, kartu keluarga, KTP orang tua/wali, dan pas foto 3x4.
            </p>
            <x-wa-button label="Tanya lewat WhatsApp" class="mt-3" />
        </section>
    @endif

    {{-- Riwayat --}}
    <section class="card card-pad mt-4">
        <h2 class="text-h4">Riwayat Status</h2>
        <ol class="mt-3 space-y-0">
            @foreach ([
                ['waktu' => $pendaftaran->created_at, 'teks' => 'Pendaftaran dibuat'],
                ['waktu' => $bayar?->diverifikasi_pada ?? $bayar?->updated_at, 'teks' => 'Pembayaran formulir '.($bayar?->status->label() ?? '—')],
                ['waktu' => $pendaftaran->dikirim_pada, 'teks' => 'Pendaftaran dikirim'],
                ['waktu' => $pendaftaran->diverifikasi_pada, 'teks' => 'Data diverifikasi sekolah'],
            ] as $riwayat)
                @continue(! $riwayat['waktu'])
                <li class="flex gap-3 border-l-2 border-primary-100 pb-3 pl-4 last:pb-0">
                    <span class="-ml-[25px] mt-1.5 h-3 w-3 shrink-0 rounded-pill border-2 border-primary-600 bg-surface"></span>
                    <div>
                        <p class="text-small font-medium text-ink">{{ $riwayat['teks'] }}</p>
                        <p class="text-caption text-ink-muted">{{ \Illuminate\Support\Carbon::parse($riwayat['waktu'])->translatedFormat('j F Y, H:i') }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
</x-layouts.ortu>
