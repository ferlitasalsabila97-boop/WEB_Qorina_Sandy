@php
    use App\Enums\StatusPembayaran;
    use App\Models\Pengaturan;

    $ekstensi = strtolower(pathinfo((string) $pembayaran->bukti_bayar, PATHINFO_EXTENSION));
    $urlBukti = route('berkas.bukti', $pembayaran);
    $pendaftaran = $pembayaran->pendaftaran;
@endphp

<x-layouts.admin judul="Detail Pembayaran Formulir"
    :deskripsi="'Nomor registrasi '.$pendaftaran?->nomor_registrasi.'.'">
    <x-slot:aksi>
        <a href="{{ route('admin.pembayaran-formulir', ['status' => 'semua']) }}" class="btn-secondary btn-sm">
            <x-icon name="arrow-left" :size="16" /> Daftar Pembayaran
        </a>
        <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="btn-secondary btn-sm">Buka Pendaftaran</a>
    </x-slot:aksi>

    <div class="card card-pad">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-small text-ink-muted">Calon murid</p>
                <p class="font-heading text-h3 text-ink">{{ $pendaftaran?->siswa?->nama ?? '—' }}</p>
                <p class="mt-0.5 text-small text-ink-muted">
                    {{ $pendaftaran?->kelompok?->nama ?? 'Kelompok belum dipilih' }} ·
                    Tahun ajaran {{ $pendaftaran?->tahun_ajaran }}
                </p>
            </div>
            <div class="text-right">
                <x-status-badge :status="$pembayaran->status" />
                <p class="mt-2 font-heading text-h2 text-ink">{{ $pembayaran->rupiah() }}</p>
                <p class="text-small text-ink-muted">{{ $pembayaran->metode->label() }}</p>
            </div>
        </div>
    </div>

    @if (session('errors') && session('errors')->has('sesuai_mutasi'))
        <div class="mt-4">
            <x-banner type="danger">{{ session('errors')->first('sesuai_mutasi') }}</x-banner>
        </div>
    @endif

    <div class="mt-4 grid gap-4 desktop:grid-cols-2">
        {{-- Bukti bayar --}}
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between gap-2 border-b border-line px-4 py-3">
                <h2 class="text-h4">Bukti Bayar</h2>
                <a href="{{ $urlBukti }}" target="_blank" rel="noopener" class="btn-text">Buka di tab baru</a>
            </div>

            @if ($pembayaran->bukti_bayar)
                <div class="bg-canvas p-3">
                    @if ($ekstensi === 'pdf')
                        <iframe src="{{ $urlBukti }}" title="Bukti pembayaran" class="h-[520px] w-full rounded-md border border-line bg-white"></iframe>
                    @else
                        <a href="{{ $urlBukti }}" target="_blank" rel="noopener">
                            <img src="{{ $urlBukti }}" alt="Bukti pembayaran {{ $pendaftaran?->nomor_registrasi }}"
                                 class="mx-auto max-h-[520px] w-auto rounded-md border border-line object-contain">
                        </a>
                    @endif
                </div>
            @else
                <div class="p-4">
                    <x-empty-state judul="Belum ada bukti" ikon="image"
                                   pesan="Orang tua belum mengunggah bukti pembayaran." />
                </div>
            @endif
        </section>

        {{-- Data pembanding --}}
        <section class="card card-pad">
            <h2 class="text-h4">Data Pembanding</h2>
            <p class="mt-1 text-small text-ink-muted">
                Cocokkan dengan mutasi rekening sekolah sebelum menekan Verifikasi.
            </p>

            <dl class="mt-4 divide-y divide-line text-small">
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Nominal tercatat</dt>
                    <dd class="font-semibold text-ink">{{ $pembayaran->rupiah() }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Nama pengirim</dt>
                    <dd class="text-right font-semibold text-ink">{{ $pendaftaran?->siswa?->orangTua?->nama_ibu ?? '—' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Nomor WhatsApp</dt>
                    <dd class="text-right font-semibold text-ink">{{ $pendaftaran?->siswa?->orangTua?->telp ?? '—' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Rekening tujuan</dt>
                    <dd class="text-right font-semibold text-ink">
                        {{ Pengaturan::get('rekening_bank') }} · {{ Pengaturan::get('rekening_nomor') }}
                    </dd>
                </div>
                <div class="flex items-start justify-between gap-3 py-2.5">
                    <dt class="text-ink-muted">Diunggah</dt>
                    <dd class="text-right font-semibold text-ink">{{ $pembayaran->updated_at?->translatedFormat('j F Y, H:i') }}</dd>
                </div>
            </dl>

            @if ($pembayaran->status === StatusPembayaran::MenungguVerifikasi)
                <form method="POST" action="{{ route('admin.pembayaran-formulir.verifikasi', $pembayaran) }}" class="mt-4 space-y-3">
                    @csrf
                    <label class="flex items-start gap-3 rounded-md border border-line p-3">
                        <input type="checkbox" name="sesuai_mutasi" value="1" required
                               class="mt-1 rounded border-line-strong text-primary-600 focus:ring-primary-600">
                        <span class="text-small text-ink">
                            Saya sudah mencocokkan bukti ini dengan mutasi rekening dan nominalnya sesuai.
                        </span>
                    </label>

                    <button type="submit" class="btn-primary w-full">
                        <x-icon name="check-circle" :size="18" /> Verifikasi Pembayaran
                    </button>
                </form>

                <details class="mt-3 rounded-md border border-danger-600/20 bg-danger-50/40 p-3">
                    <summary class="cursor-pointer text-small font-semibold text-danger-600">
                        Tolak dengan catatan
                    </summary>
                    <form method="POST" action="{{ route('admin.pembayaran-formulir.tolak', $pembayaran) }}" class="mt-3 space-y-3">
                        @csrf
                        <div>
                            <label for="catatan" class="field-label">Alasan penolakan</label>
                            <textarea id="catatan" name="catatan" rows="3" required maxlength="500" class="input"
                                      placeholder="Contoh: Nominal yang masuk Rp10.000, seharusnya Rp20.000.">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-danger w-full">Tolak Bukti Pembayaran</button>
                    </form>
                </details>
            @else
                <div class="mt-4 rounded-md border border-line bg-canvas p-3 text-small">
                    <p class="font-semibold text-ink">
                        {{ $pembayaran->status === StatusPembayaran::Terverifikasi ? 'Sudah diverifikasi' : 'Bukti ditolak' }}
                    </p>
                    <p class="mt-1 text-ink-muted">
                        Diproses oleh {{ $pembayaran->diverifikasiOleh?->nama ?? '—' }}
                        pada {{ $pembayaran->diverifikasi_pada?->translatedFormat('j F Y, H:i') ?? '—' }}.
                    </p>
                    @if ($pembayaran->catatan)
                        <p class="mt-2 text-ink">Catatan: {{ $pembayaran->catatan }}</p>
                    @endif
                </div>

                @if ($pembayaran->status === StatusPembayaran::Ditolak)
                    <div class="mt-3">
                        <x-banner type="info">
                            Orang tua dapat mengunggah ulang bukti. Pantau melalui menu Pendaftaran pada akun orang tua.
                        </x-banner>
                    </div>
                @endif
            @endif
        </section>
    </div>

    @if ($riwayat->count() > 1)
        <section class="mt-4 card">
            <div class="border-b border-line px-4 py-3">
                <h2 class="text-h4">Riwayat Unggahan Formulir</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Diunggah</th>
                            <th class="text-right">Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $baris)
                            <tr>
                                <td class="whitespace-nowrap">{{ $baris->created_at?->translatedFormat('j M Y, H:i') }}</td>
                                <td class="whitespace-nowrap text-right">{{ $baris->rupiah() }}</td>
                                <td>{{ $baris->metode->label() }}</td>
                                <td><x-status-badge :status="$baris->status" /></td>
                                <td class="max-w-xs text-small text-ink-muted">{{ $baris->catatan ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</x-layouts.admin>
