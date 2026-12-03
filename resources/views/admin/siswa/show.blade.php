@php
    use App\Enums\JenisDokumen;
    use App\Enums\StatusPendaftaran;

    $ortu = $siswa->orangTua;
    $pendaftaranList = $siswa->pendaftaran->sortByDesc('id_pendaftaran');
    $pTerbaru = $pendaftaranList->first(fn ($p) => $p->status === StatusPendaftaran::Diterima);
    $dataTambahan = $siswa->data_tambahan ?? [];
    $angket = $pTerbaru?->angket ?? [];
    $wa = $ortu?->telp ? 'https://wa.me/'.preg_replace('/\D/', '', $ortu->telp) : null;
    $labelAngket = [
        'sumber_informasi' => 'Sumber informasi',
        'kesan' => 'Kesan terhadap sekolah',
        'alasan_memilih' => 'Alasan memilih',
        'harapan' => 'Harapan',
        'pendapat_biaya' => 'Pendapat tentang biaya',
        'antar_jemput' => 'Kebutuhan antar-jemput',
        'saran' => 'Saran',
    ];

    $formatTanggal = function ($nilai) {
        if (! filled($nilai)) {
            return null;
        }
        try {
            return \Illuminate\Support\Carbon::parse($nilai)->translatedFormat('j F Y');
        } catch (\Throwable $e) {
            return (string) $nilai;
        }
    };

    $dataMurid = [
        'Nama lengkap' => $siswa->nama,
        'Nama panggilan' => $siswa->nama_panggilan,
        'Jenis kelamin' => $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : ($siswa->jenis_kelamin === 'P' ? 'Perempuan' : null),
        'Tempat lahir' => $siswa->tempat_lahir,
        'Tanggal lahir' => $siswa->tanggal_lahir?->translatedFormat('j F Y'),
        'NIS' => $siswa->nis,
        'Kelompok pendaftaran (diterima)' => $pTerbaru?->kelompok?->nama,
        'Anak ke-' => $dataTambahan['anak_ke'] ?? null,
        'Dari jumlah bersaudara' => $dataTambahan['dari_bersaudara'] ?? null,
        'Keadaan' => $dataTambahan['keadaan'] ?? null,
        'Berkebutuhan khusus' => $siswa->kebutuhan_khusus ? 'Ya' : 'Tidak',
        'Agama' => $dataTambahan['agama'] ?? null,
        'Warga negara' => $dataTambahan['warga_negara'] ?? null,
        'Bahasa sehari-hari' => $dataTambahan['bahasa'] ?? null,
        'Golongan darah' => $dataTambahan['golongan_darah'] ?? null,
        'Riwayat penyakit' => $dataTambahan['riwayat_penyakit'] ?? null,
        'Imunisasi' => $dataTambahan['imunisasi'] ?? null,
        'Tinggal bersama' => $dataTambahan['tinggal_bersama'] ?? null,
        'Asal sekolah' => $dataTambahan['asal_sekolah'] ?? null,
        'Alamat sekolah asal' => $dataTambahan['alamat_sekolah_asal'] ?? null,
        'Alamat tempat tinggal' => $siswa->alamat,
    ];
    $kunciTambahanDikenal = ['anak_ke', 'dari_bersaudara', 'keadaan', 'agama', 'warga_negara', 'bahasa', 'golongan_darah', 'riwayat_penyakit', 'imunisasi', 'tinggal_bersama', 'asal_sekolah', 'alamat_sekolah_asal'];
    $tambahanLain = collect($dataTambahan)->except($kunciTambahanDikenal);
@endphp

<x-layouts.admin :judul="$siswa->nama"
    :deskripsi="'NIS: '.($siswa->nis ?: 'Belum diisi').' · '.($pTerbaru?->kelompok?->nama ?? 'Belum ada kelompok').' (' . $tahunAjaran . ')'">
    <x-slot:aksi>
        <a href="{{ route('admin.siswa') }}" class="btn-secondary btn-sm">
            <x-icon name="arrow-left" :size="16" /> Kembali ke Daftar Siswa
        </a>
        @if ($wa)
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-primary btn-sm">
                <x-icon name="whatsapp" :size="16" /> Hubungi Orang Tua
            </a>
        @endif
        @if ($pTerbaru)
            <a href="{{ route('admin.pendaftaran.show', $pTerbaru) }}" class="btn-secondary btn-sm">
                <x-icon name="document" :size="16" /> Detail Pendaftaran Diterima
            </a>
        @endif
    </x-slot:aksi>

    <div class="grid gap-4">
        {{-- Form Profil & NIS --}}
        <section class="card card-pad">
            <h2 class="text-h4">Ubah Profil & NIS (Admin)</h2>
            <p class="mt-1 text-small text-ink-muted">Perubahan di sini memperbarui profil siswa. Data isian formulir lengkap ditampilkan pada bagian di bawah.</p>

            <form method="POST" action="{{ route('admin.siswa.update', $siswa) }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid gap-3 sm:grid-cols-2">
                    <x-field name="nis" label="Nomor Induk Siswa (NIS)" :value="old('nis', $siswa->nis)" placeholder="Contoh: 202601001" hint="Diisi manual oleh admin" />
                    <x-field name="nama" label="Nama Lengkap" :value="old('nama', $siswa->nama)" required />
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <x-field name="nama_panggilan" label="Nama Panggilan" :value="old('nama_panggilan', $siswa->nama_panggilan)" />
                    <x-field name="tempat_lahir" label="Tempat Lahir" :value="old('tempat_lahir', $siswa->tempat_lahir)" />
                    <x-field name="tanggal_lahir" label="Tanggal Lahir" type="date" :value="old('tanggal_lahir', $siswa->tanggal_lahir?->toDateString())" />
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="jenis_kelamin" class="field-label">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="input">
                            <option value="">Pilih</option>
                            <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'P')>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label">Berkebutuhan Khusus</label>
                        <label class="flex min-h-[44px] cursor-pointer items-center gap-2 rounded-md border border-line px-3">
                            <input type="checkbox" name="kebutuhan_khusus" value="1" @checked(old('kebutuhan_khusus', $siswa->kebutuhan_khusus))
                                   class="rounded border-line-strong text-primary-600 focus:ring-primary-600">
                            <span class="text-small text-ink">Berkebutuhan khusus</span>
                        </label>
                    </div>
                </div>

                <x-field name="alamat" label="Alamat Tempat Tinggal" :value="old('alamat', $siswa->alamat)" />

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary">
                        <x-icon name="check-circle" :size="18" /> Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </section>

        {{-- Data isian formulir (pendaftaran terbaru) --}}
        <section class="card card-pad">
            <h2 class="text-h4">Data Calon Murid (Isian Formulir)</h2>
            @if ($pTerbaru)
                <p class="mt-1 text-small text-ink-muted">Berdasarkan pendaftaran diterima (terbaru): {{ $pTerbaru->nomor_registrasi }} ({{ $pTerbaru->tahun_ajaran }}).</p>
            @else
                <p class="mt-1 text-small text-ink-muted">Belum ada data pendaftaran diterima.</p>
            @endif
            <dl class="mt-3 grid gap-2 text-small sm:grid-cols-2">
                @foreach ($dataMurid as $label => $nilai)
                    <div @class(['sm:col-span-2' => in_array($label, ['Riwayat penyakit', 'Imunisasi', 'Alamat sekolah asal', 'Alamat tempat tinggal'], true)])>
                        <dt class="text-ink-muted">{{ $label }}</dt>
                        <dd class="whitespace-pre-line font-medium text-ink">{{ filled($nilai) || $nilai === 0 || $nilai === '0' ? $nilai : '—' }}</dd>
                    </div>
                @endforeach
                @foreach ($tambahanLain as $kunci => $nilai)
                    <div class="sm:col-span-2">
                        <dt class="text-ink-muted">{{ \Illuminate\Support\Str::headline(str_replace('_', ' ', (string) $kunci)) }}</dt>
                        <dd class="whitespace-pre-line font-medium text-ink">{{ filled($nilai) || $nilai === 0 || $nilai === '0' ? (is_array($nilai) ? json_encode($nilai, JSON_UNESCAPED_UNICODE) : $nilai) : '—' }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- Data orang tua/wali --}}
        <section class="card card-pad">
            <h2 class="text-h4">Data Orang Tua/Wali (Isian Formulir)</h2>
            @if (! $pTerbaru || $pTerbaru->keluarga->isEmpty())
                <p class="mt-2 text-small text-ink-muted">Belum diisi.</p>
            @else
                @php
                    $labelKeluarga = [
                        'nama' => 'Nama lengkap',
                        'telepon' => 'Nomor WhatsApp/telepon',
                        'hubungan' => 'Hubungan dengan murid',
                        'hubungan_murid' => 'Hubungan murid',
                        'tempat_lahir' => 'Tempat lahir',
                        'tanggal_lahir' => 'Tanggal lahir',
                        'tempat_tanggal_lahir' => 'Tempat dan tanggal lahir',
                        'alamat' => 'Alamat',
                        'warga_negara' => 'Warga negara',
                        'agama' => 'Agama',
                        'pendidikan' => 'Pendidikan terakhir',
                        'jurusan' => 'Jurusan',
                        'pekerjaan' => 'Pekerjaan',
                        'status_pekerjaan' => 'Status pekerjaan',
                        'jabatan' => 'Jabatan',
                        'pangkat' => 'Pangkat/golongan',
                        'instansi' => 'Nama instansi',
                        'instansi_alamat' => 'Alamat instansi',
                        'penghasilan' => 'Penghasilan per bulan',
                        'tanggungan' => 'Jumlah tanggungan',
                    ];
                    $urutanKeluarga = array_keys($labelKeluarga);
                @endphp
                <div class="mt-3 grid gap-3">
                    @foreach ($pTerbaru->keluarga as $anggota)
                        @php
                            $data = $anggota->data ?? [];
                            $kunciTambahan = collect(array_keys($data))->diff($urutanKeluarga)->values();
                        @endphp
                        <div class="rounded-md border border-line p-3">
                            <p class="text-small font-semibold text-primary-700">{{ $anggota->labelPeran() }}</p>
                            <dl class="mt-2 grid gap-2 text-small sm:grid-cols-2">
                                @foreach ($urutanKeluarga as $kunci)
                                    @continue($kunci === 'hubungan' && $anggota->peran !== 'wali')
                                    @continue($kunci === 'hubungan_murid' && ! in_array($anggota->peran, ['ayah', 'ibu'], true))
                                    @php
                                        $nilai = $kunci === 'nama' ? ($data['nama'] ?? $anggota->nama) : ($data[$kunci] ?? null);
                                        if ($kunci === 'tanggal_lahir') {
                                            $nilai = $formatTanggal($nilai);
                                        }
                                        $lebarPenuh = in_array($kunci, ['alamat', 'instansi_alamat', 'tempat_tanggal_lahir'], true);
                                    @endphp
                                    <div @class(['sm:col-span-2' => $lebarPenuh])>
                                        <dt class="text-ink-muted">{{ $labelKeluarga[$kunci] }}</dt>
                                        <dd class="whitespace-pre-line font-medium text-ink">{{ filled($nilai) || $nilai === 0 || $nilai === '0' ? $nilai : '—' }}</dd>
                                    </div>
                                @endforeach
                                @foreach ($kunciTambahan as $kunci)
                                    @php $nilai = $data[$kunci] ?? null; @endphp
                                    <div class="sm:col-span-2">
                                        <dt class="text-ink-muted">{{ \Illuminate\Support\Str::headline(str_replace('_', ' ', (string) $kunci)) }}</dt>
                                        <dd class="whitespace-pre-line font-medium text-ink">{{ filled($nilai) || $nilai === 0 || $nilai === '0' ? (is_array($nilai) ? json_encode($nilai, JSON_UNESCAPED_UNICODE) : $nilai) : '—' }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Dokumen --}}
        <section class="card card-pad">
            <h2 class="text-h4">Dokumen Persyaratan (Isian Formulir)</h2>
            <p class="mt-1 text-small text-ink-muted">Berkas disimpan privat. Hanya admin dan pemilik akun yang dapat membuka.</p>

            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                @foreach (JenisDokumen::semua() as $jenis)
                    @php $berkas = $pTerbaru?->dokumen->firstWhere('jenis_dokumen', $jenis); @endphp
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
        <section class="card card-pad">
            <h2 class="text-h4">Angket Orang Tua (Isian Formulir)</h2>
            @if (empty(array_filter((array) $angket)))
                <p class="mt-2 text-small text-ink-muted">Belum diisi.</p>
            @endif
            <dl class="mt-3 grid gap-2 text-small">
                @foreach ($labelAngket as $kunci => $label)
                    <div>
                        <dt class="text-ink-muted">{{ $label }}</dt>
                        <dd class="whitespace-pre-line text-ink">{{ filled($angket[$kunci] ?? null) ? $angket[$kunci] : '—' }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- Pernyataan --}}
        <section class="card card-pad">
            <h2 class="text-h4">Pernyataan & Pengiriman (Isian Formulir)</h2>
            @if (! $pTerbaru)
                <p class="mt-2 text-small text-ink-muted">Belum ada data pendaftaran/formulir.</p>
            @else
                <dl class="mt-3 grid gap-2 text-small sm:grid-cols-2">
                    <div>
                        <dt class="text-ink-muted">Pernyataan data benar</dt>
                        <dd class="font-medium text-ink">{{ $pTerbaru->setuju_data_benar ? 'Ya' : 'Belum' }}</dd>
                    </div>
                    <div>
                        <dt class="text-ink-muted">Pernyataan kesanggupan</dt>
                        <dd class="font-medium text-ink">{{ $pTerbaru->setuju_kesanggupan ? 'Ya' : 'Belum' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-ink-muted">Waktu pengiriman formulir</dt>
                        <dd class="font-medium text-ink">{{ $pTerbaru->dikirim_pada?->translatedFormat('j F Y, H:i') ?? 'Belum dikirim' }}</dd>
                    </div>
                </dl>
            @endif
        </section>

        {{-- Riwayat Kelompok & Pendaftaran --}}
        <section class="card card-pad">
            <h2 class="text-h4">Riwayat Kelompok & Pendaftaran</h2>
            <p class="mt-1 text-small text-ink-muted">Riwayat pendaftaran dan kelompok tidak pernah ditimpa agar tercatat berkesinambungan.</p>

            <div class="mt-4 space-y-3">
                @forelse ($pendaftaranList as $p)
                    <div class="rounded-md border border-line p-3 text-small">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-semibold text-ink">{{ $p->tahun_ajaran }}</span>
                                <span class="ml-2 text-ink-muted">· {{ $p->kelompok?->nama ?? '—' }} ({{ $p->jenis === 'daftar_ulang' ? 'Daftar Ulang' : 'Murid Baru' }})</span>
                            </div>
                            <x-status-badge :status="$p->status" />
                        </div>
                        <div class="mt-2 flex flex-wrap items-center justify-between gap-2 border-t border-line/60 pt-2 text-caption text-ink-muted">
                            <span>No. Registrasi: <strong class="text-ink">{{ $p->nomor_registrasi }}</strong></span>
                            <a href="{{ route('admin.pendaftaran.show', $p) }}" class="text-primary-700 underline hover:text-primary-800">
                                Buka Detail Pendaftaran
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-small text-ink-muted">Belum ada riwayat pendaftaran.</p>
                @endforelse
            </div>
        </section>

        {{-- Riwayat Pembayaran --}}
        <section class="card">
            <div class="border-b border-line px-4 py-3">
                <h2 class="text-h4">Riwayat Transaksi Pembayaran</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tahun Ajaran</th>
                            <th>Jenis</th>
                            <th class="text-right">Nominal</th>
                            <th>Metode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $adaBayar = false; @endphp
                        @foreach ($pendaftaranList as $p)
                            @foreach ($p->pembayaran->sortBy('id_bayar') as $bayar)
                                @php $adaBayar = true; @endphp
                                <tr>
                                    <td class="whitespace-nowrap">{{ $bayar->created_at?->translatedFormat('j M Y') }}</td>
                                    <td>{{ $p->tahun_ajaran }}</td>
                                    <td>{{ $bayar->jenis->label() }}{{ $bayar->cicilan_ke ? ' '.$bayar->cicilan_ke : '' }}</td>
                                    <td class="whitespace-nowrap text-right font-medium">{{ $bayar->rupiah() }}</td>
                                    <td>{{ $bayar->metode->label() }}</td>
                                    <td><x-status-badge :status="$bayar->status" /></td>
                                </tr>
                            @endforeach
                        @endforeach
                        @if (! $adaBayar)
                            <tr>
                                <td colspan="6" class="p-4 text-center text-small text-ink-muted">Belum ada catatan transaksi pembayaran.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.admin>
