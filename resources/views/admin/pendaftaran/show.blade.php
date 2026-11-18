@php
    use App\Enums\JenisDokumen;
    use App\Enums\StatusPendaftaran;

    $siswa = $pendaftaran->siswa;
    $tambahan = $siswa?->data_tambahan ?? [];
    $angket = $pendaftaran->angket ?? [];
    $bolehVerifikasi = in_array($pendaftaran->status, [StatusPendaftaran::MenungguVerifikasi, StatusPendaftaran::PerluPerbaikan], true);
    $wa = 'https://wa.me/'.preg_replace('/\D/', '', (string) ($siswa?->orangTua?->telp ?? ''));
    $labelAngket = [
        'sumber_informasi' => 'Sumber informasi',
        'kesan' => 'Kesan terhadap sekolah',
        'alasan_memilih' => 'Alasan memilih',
        'harapan' => 'Harapan',
        'pendapat_biaya' => 'Pendapat tentang biaya',
        'antar_jemput' => 'Kebutuhan antar-jemput',
        'saran' => 'Saran',
    ];
@endphp

<x-layouts.admin :judul="$siswa?->nama ?? 'Pendaftaran'"
    :deskripsi="'Nomor registrasi '.$pendaftaran->nomor_registrasi.' · '.($pendaftaran->jenis === 'daftar_ulang' ? 'Daftar Ulang' : 'Murid Baru')">
    <x-slot:aksi>
        <a href="{{ route('admin.pendaftaran') }}" class="btn-secondary btn-sm">
            <x-icon name="arrow-left" :size="16" /> Kembali
        </a>
        @if ($siswa?->orangTua?->telp)
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-primary btn-sm">
                <x-icon name="whatsapp" :size="16" /> Hubungi Orang Tua
            </a>
        @endif
    </x-slot:aksi>

    @if ($errors->has('kuota'))
        <div class="mb-4">
            <x-banner type="warning" judul="Kuota kelompok penuh">{{ $errors->first('kuota') }}</x-banner>
        </div>
    @endif

    <div class="card card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-small text-ink-muted">Status pendaftaran</p>
                <div class="mt-1.5"><x-status-badge :status="$pendaftaran->status" /></div>
                <p class="mt-2 text-body text-ink">{{ $pendaftaran->status->pesanOrtu() }}</p>
                @if ($pendaftaran->catatan)
                    <p class="mt-2 text-small text-ink-muted">Catatan admin: {{ $pendaftaran->catatan }}</p>
                @endif
                @if ($pendaftaran->diverifikasi_pada)
                    <p class="mt-1 text-caption text-ink-muted">
                        Diproses oleh {{ $pendaftaran->diverifikasiOleh?->nama ?? '—' }}
                        pada {{ $pendaftaran->diverifikasi_pada->translatedFormat('j F Y, H:i') }}.
                    </p>
                @endif
            </div>

            <dl class="grid grid-cols-2 gap-x-6 gap-y-2 text-small">
                <div>
                    <dt class="text-ink-muted">Kelompok</dt>
                    <dd class="font-semibold text-ink">{{ $pendaftaran->kelompok?->nama ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-ink-muted">Tahun ajaran</dt>
                    <dd class="font-semibold text-ink">{{ $pendaftaran->tahun_ajaran }}</dd>
                </div>
                <div>
                    <dt class="text-ink-muted">Dikirim</dt>
                    <dd class="font-semibold text-ink">{{ $pendaftaran->dikirim_pada?->translatedFormat('j F Y') ?? 'Belum' }}</dd>
                </div>
                <div>
                    <dt class="text-ink-muted">Sisa kuota</dt>
                    <dd class="font-semibold text-ink">{{ $sisaKuota ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    @if ($penuh && $bolehVerifikasi)
        <div class="mt-4">
            <x-banner type="warning" judul="Kuota kelompok sudah penuh">
                Pendaftar pada kelompok ini melebihi kuota. Bapak/Ibu tetap dapat menerima dengan catatan, atau menetapkan
                Tidak Diterima (Kuota Penuh).
            </x-banner>
        </div>
    @endif

    <div class="mt-4 grid gap-4 desktop:grid-cols-[1.6fr_1fr]">
        <div class="grid gap-4">
            {{-- Data calon murid --}}
            <section class="card card-pad">
                <h2 class="text-h4">Data Calon Murid</h2>
                <dl class="mt-3 grid gap-2 text-small sm:grid-cols-2">
                    @foreach ([
                        'Nama lengkap' => $siswa?->nama,
                        'Nama panggilan' => $siswa?->nama_panggilan,
                        'Jenis kelamin' => $siswa?->jenis_kelamin === 'L' ? 'Laki-laki' : ($siswa?->jenis_kelamin === 'P' ? 'Perempuan' : null),
                        'Tempat, tanggal lahir' => trim(($siswa?->tempat_lahir ?? '').', '.($siswa?->tanggal_lahir?->translatedFormat('j F Y') ?? ''), ', '),
                        'NIS' => $siswa?->nis,
                        'Pendampingan khusus' => $siswa?->kebutuhan_khusus ? 'Ya' : 'Tidak',
                        'Anak ke-' => $tambahan['anak_ke'] ?? null,
                        'Dari bersaudara' => $tambahan['dari_bersaudara'] ?? null,
                        'Keadaan' => $tambahan['keadaan'] ?? null,
                        'Agama' => $tambahan['agama'] ?? null,
                        'Warga negara' => $tambahan['warga_negara'] ?? null,
                        'Bahasa sehari-hari' => $tambahan['bahasa'] ?? null,
                        'Golongan darah' => $tambahan['golongan_darah'] ?? null,
                        'Riwayat penyakit' => $tambahan['riwayat_penyakit'] ?? null,
                        'Imunisasi' => $tambahan['imunisasi'] ?? null,
                        'Tinggal bersama' => $tambahan['tinggal_bersama'] ?? null,
                        'Asal sekolah' => $tambahan['asal_sekolah'] ?? null,
                        'Alamat sekolah asal' => $tambahan['alamat_sekolah_asal'] ?? null,
                    ] as $label => $nilai)
                        <div>
                            <dt class="text-ink-muted">{{ $label }}</dt>
                            <dd class="font-medium text-ink">{{ filled($nilai) ? $nilai : '—' }}</dd>
                        </div>
                    @endforeach
                    <div class="sm:col-span-2">
                        <dt class="text-ink-muted">Alamat tempat tinggal</dt>
                        <dd class="font-medium text-ink">{{ $siswa?->alamat ?: '—' }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Data orang tua/wali --}}
            <section class="card card-pad">
                <h2 class="text-h4">Data Orang Tua/Wali</h2>
                @if ($pendaftaran->keluarga->isEmpty())
                    <p class="mt-2 text-small text-ink-muted">Belum diisi.</p>
                @else
                    <div class="mt-3 grid gap-3 tablet:grid-cols-2">
                        @foreach ($pendaftaran->keluarga as $anggota)
                            @php $data = $anggota->data ?? []; @endphp
                            <div class="rounded-md border border-line p-3">
                                <p class="text-small font-semibold text-primary-700">{{ $anggota->labelPeran() }}</p>
                                <p class="mt-1 font-semibold text-ink">{{ $anggota->nama }}</p>
                                <dl class="mt-1.5 space-y-1 text-small text-ink-muted">
                                    <div class="flex justify-between gap-2">
                                        <dt>Telepon</dt>
                                        <dd class="text-right text-ink">{{ $data['telepon'] ?? '—' }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <dt>Pekerjaan</dt>
                                        <dd class="text-right text-ink">{{ $data['pekerjaan'] ?? '—' }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <dt>Pendidikan</dt>
                                        <dd class="text-right text-ink">{{ $data['pendidikan'] ?? '—' }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <dt>Penghasilan</dt>
                                        <dd class="text-right text-ink">{{ $data['penghasilan'] ?? '—' }}</dd>
                                    </div>
                                </dl>
                                @if (! empty($data['alamat']))
                                    <p class="mt-2 text-small text-ink-muted">{{ $data['alamat'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Dokumen --}}
            <section class="card card-pad">
                <h2 class="text-h4">Dokumen</h2>
                <p class="mt-1 text-small text-ink-muted">Berkas disimpan privat. Hanya admin dan pemilik akun yang dapat membuka.</p>

                <div class="mt-3 grid gap-2 sm:grid-cols-2">
                    @foreach (JenisDokumen::semua() as $jenis)
                        @php $berkas = $pendaftaran->dokumen->firstWhere('jenis_dokumen', $jenis); @endphp
                        <div class="flex items-center justify-between gap-3 rounded-md border border-line p-3">
                            <div class="min-w-0">
                                <p class="text-small font-semibold text-ink">{{ $jenis->label() }}</p>
                                <p class="mt-0.5 text-caption text-ink-muted">
                                    {{ $berkas?->diverifikasi_pada?->translatedFormat('j M Y') ?? ($berkas ? 'Sudah diunggah' : 'Belum diunggah') }}
                                </p>
                            </div>
                            @if ($berkas)
                                <a href="{{ route('berkas.dokumen', $berkas) }}" target="_blank" rel="noopener"
                                   class="btn-secondary btn-sm shrink-0">
                                    <x-icon name="eye" :size="16" /> Lihat
                                </a>
                            @else
                                <span class="badge-neutral shrink-0 text-caption">Kosong</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Angket --}}
            @if (! empty(array_filter($angket)))
                <section class="card card-pad">
                    <h2 class="text-h4">Angket Orang Tua</h2>
                    <dl class="mt-3 grid gap-2 text-small">
                        @foreach ($labelAngket as $kunci => $label)
                            @if (! empty($angket[$kunci]))
                                <div>
                                    <dt class="text-ink-muted">{{ $label }}</dt>
                                    <dd class="text-ink">{{ $angket[$kunci] }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </section>
            @endif

            {{-- Riwayat pembayaran --}}
            <section class="card">
                <div class="border-b border-line px-4 py-3">
                    <h2 class="text-h4">Riwayat Pembayaran</h2>
                </div>

                @if ($pendaftaran->pembayaran->isEmpty())
                    <p class="p-4 text-small text-ink-muted">Belum ada pembayaran.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="table-admin">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Metode</th>
                                    <th class="text-right">Nominal</th>
                                    <th>Status</th>
                                    <th>Dicatat / Diverifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendaftaran->pembayaran->sortBy('id_bayar') as $bayar)
                                    <tr>
                                        <td class="whitespace-nowrap">{{ $bayar->created_at?->translatedFormat('j M Y') }}</td>
                                        <td class="whitespace-nowrap">
                                            {{ $bayar->jenis->label() }}{{ $bayar->cicilan_ke ? ' '.$bayar->cicilan_ke : '' }}
                                        </td>
                                        <td>{{ $bayar->metode->label() }}</td>
                                        <td class="whitespace-nowrap text-right font-medium">{{ $bayar->rupiah() }}</td>
                                        <td><x-status-badge :status="$bayar->status" /></td>
                                        <td class="text-small text-ink-muted">
                                            {{ $bayar->dicatatOleh?->nama ?? $bayar->diverifikasiOleh?->nama ?? '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        {{-- Panel tindakan --}}
        <aside class="grid gap-4 self-start">
            @if ($bolehVerifikasi)
                <section class="card card-pad">
                    <h2 class="text-h4">Keputusan Verifikasi</h2>

                    <form method="POST" action="{{ route('admin.pendaftaran.terima', $pendaftaran) }}" class="mt-3 space-y-3">
                        @csrf
                        @if ($penuh)
                            <label class="flex items-start gap-3 rounded-md border border-warning-700/30 bg-warning-50 p-3">
                                <input type="checkbox" name="tetap_terima" value="1"
                                       class="mt-1 rounded border-line-strong text-primary-600 focus:ring-primary-600">
                                <span class="text-small text-ink">
                                    Saya memahami kuota penuh dan tetap menerima pendaftar ini.
                                </span>
                            </label>
                        @endif
                        <div>
                            <label for="catatan-terima" class="field-label">Catatan (boleh dikosongkan)</label>
                            <textarea id="catatan-terima" name="catatan" rows="2" class="input" maxlength="500"></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full">
                            <x-icon name="check-circle" :size="18" /> Tetapkan Diterima
                        </button>
                    </form>

                    <hr class="my-4 border-line">

                    <details class="rounded-md border border-warning-700/20 bg-warning-50/40 p-3">
                        <summary class="cursor-pointer text-small font-semibold text-warning-700">
                            Minta perbaikan data
                        </summary>
                        <form method="POST" action="{{ route('admin.pendaftaran.perlu-perbaikan', $pendaftaran) }}" class="mt-3 space-y-3">
                            @csrf
                            <div>
                                <label for="bagian" class="field-label">Bagian yang perlu diperbaiki</label>
                                <select id="bagian" name="bagian" class="input" required>
                                    <option value="murid">Data Calon Murid</option>
                                    <option value="orang_tua">Data Orang Tua/Wali</option>
                                    <option value="dokumen">Dokumen</option>
                                    <option value="angket">Angket</option>
                                </select>
                            </div>
                            <div>
                                <label for="catatan-perbaikan" class="field-label">Catatan untuk orang tua</label>
                                <textarea id="catatan-perbaikan" name="catatan" rows="3" required maxlength="1000" class="input"
                                          placeholder="Contoh: Nama pada akta kelahiran belum sesuai. Mohon perbaiki nama lengkap."></textarea>
                            </div>
                            <button type="submit" class="btn-secondary w-full">Kirim Permintaan Perbaikan</button>
                        </form>
                    </details>

                    <details class="mt-2 rounded-md border border-line p-3">
                        <summary class="cursor-pointer text-small font-semibold text-ink-muted">
                            Tetapkan tidak diterima (kuota penuh)
                        </summary>
                        <form method="POST" action="{{ route('admin.pendaftaran.tolak-kuota', $pendaftaran) }}" class="mt-3 space-y-3">
                            @csrf
                            <div>
                                <label for="catatan-kuota" class="field-label">Catatan (boleh dikosongkan)</label>
                                <textarea id="catatan-kuota" name="catatan" rows="2" class="input" maxlength="500"></textarea>
                            </div>
                            <button type="submit" class="btn-danger w-full">Tetapkan Tidak Diterima</button>
                        </form>
                    </details>
                </section>
            @endif

            @if ($pendaftaran->status === StatusPendaftaran::Diterima)
                <section class="card card-pad">
                    <h2 class="text-h4">Berkas Fisik</h2>
                    <p class="mt-1 text-small text-ink-muted">
                        Catat setelah orang tua menyerahkan akta, KK, KTP, dan pas foto ke sekolah.
                    </p>

                    <div class="mt-3">
                        @if ($pendaftaran->status_berkas_fisik === 'sudah')
                            <span class="badge-primary"><x-icon name="check-circle" :size="16" /> Sudah Diserahkan</span>
                        @else
                            <span class="badge-warning"><x-icon name="alert" :size="16" /> Belum Diserahkan</span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.pendaftaran.berkas-fisik', $pendaftaran) }}" class="mt-3">
                        @csrf
                        <input type="hidden" name="status_berkas_fisik"
                               value="{{ $pendaftaran->status_berkas_fisik === 'sudah' ? 'belum' : 'sudah' }}">
                        <button type="submit" class="btn-secondary w-full">
                            {{ $pendaftaran->status_berkas_fisik === 'sudah' ? 'Tandai Belum Diserahkan' : 'Tandai Sudah Diserahkan' }}
                        </button>
                    </form>
                </section>

                <section class="card card-pad">
                    <h2 class="text-h4">Uang Pangkal</h2>
                    <dl class="mt-2 space-y-1.5 text-small">
                        <div class="flex justify-between gap-2">
                            <dt class="text-ink-muted">Total tagihan</dt>
                            <dd class="font-medium text-ink">Rp{{ number_format($pendaftaran->totalUangPangkal(), 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-2">
                            <dt class="text-ink-muted">Sudah dibayar</dt>
                            <dd class="font-medium text-ink">Rp{{ number_format($pendaftaran->totalDibayar(), 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-2 border-t border-line pt-1.5">
                            <dt class="font-semibold text-ink">Sisa</dt>
                            <dd class="font-semibold text-primary-700">Rp{{ number_format($pendaftaran->sisaUangPangkal(), 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('admin.pembayaran', ['cari' => $pendaftaran->nomor_registrasi, 'status' => 'semua']) }}"
                       class="btn-secondary mt-3 w-full">Lihat Pembayaran</a>
                </section>
            @endif

            <section class="card card-pad">
                <h2 class="text-h4">Catatan Perbaikan</h2>
                @php $catatan = $pendaftaran->catatanPerbaikan->sortByDesc('id_catatan'); @endphp
                @if ($catatan->isEmpty())
                    <p class="mt-2 text-small text-ink-muted">Belum ada catatan perbaikan.</p>
                @else
                    <ul class="mt-3 space-y-2">
                        @foreach ($catatan as $item)
                            <li class="rounded-md border border-line p-3 text-small">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-semibold text-ink">{{ $item->labelBagian() }}</p>
                                    @if ($item->selesai_pada)
                                        <span class="badge-primary text-caption">Selesai</span>
                                    @else
                                        <span class="badge-warning text-caption">Menunggu</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-ink">{{ $item->catatan }}</p>
                                <p class="mt-1 text-caption text-ink-muted">
                                    {{ $item->createdBy?->nama ?? 'Admin' }} ·
                                    {{ $item->created_at?->translatedFormat('j M Y, H:i') }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </aside>
    </div>
</x-layouts.admin>
