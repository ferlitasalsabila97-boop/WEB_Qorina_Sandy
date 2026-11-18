@php
    use App\Enums\JenisDokumen;

    $ortu = $siswa->orangTua;
    $pendaftaranList = $siswa->pendaftaran->sortByDesc('id_pendaftaran');
    $pTerbaru = $siswa->pendaftaranTerbaru();
    $dataTambahan = $siswa->data_tambahan ?? [];
    $wa = $ortu?->telp ? 'https://wa.me/'.preg_replace('/\D/', '', $ortu->telp) : null;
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
    </x-slot:aksi>

    <div class="grid gap-4 desktop:grid-cols-[1.8fr_1fr]">
        <div class="grid gap-4">
            {{-- Form Profil & NIS --}}
            <section class="card card-pad">
                <h2 class="text-h4">Profil & Identitas Murid</h2>
                <p class="mt-1 text-small text-ink-muted">NIS diisi manual oleh admin sekolah.</p>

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
                            <label class="field-label">Pendampingan Khusus</label>
                            <label class="flex min-h-[44px] cursor-pointer items-center gap-2 rounded-md border border-line px-3">
                                <input type="checkbox" name="kebutuhan_khusus" value="1" @checked(old('kebutuhan_khusus', $siswa->kebutuhan_khusus))
                                       class="rounded border-line-strong text-primary-600 focus:ring-primary-600">
                                <span class="text-small text-ink">Memerlukan pendampingan khusus</span>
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

            {{-- Riwayat Kelompok & Pendaftaran --}}
            <section class="card card-pad">
                <h2 class="text-h4">Riwayat Kelompok & Pendaftaran</h2>
                <p class="mt-1 text-small text-ink-muted">Riwayat pendaftaran dan kelompok tidak pernah ditimpa agar tercatat berkesinambungan.</p>

                <div class="mt-4 space-y-3">
                    @foreach ($pendaftaranList as $p)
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
                    @endforeach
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

        {{-- Side info --}}
        <aside class="grid gap-4 self-start">
            <section class="card card-pad">
                <h2 class="text-h4">Data Orang Tua / Wali</h2>
                @if ($ortu)
                    <dl class="mt-3 space-y-2 text-small">
                        <div>
                            <dt class="text-ink-muted">Nama Ibu Kandung</dt>
                            <dd class="font-semibold text-ink">{{ $ortu->nama_ibu ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">Nama Ayah Kandung</dt>
                            <dd class="font-semibold text-ink">{{ $ortu->nama_ayah ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">Nomor WhatsApp</dt>
                            <dd class="font-semibold text-ink">{{ $ortu->telp ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">Pekerjaan</dt>
                            <dd class="font-semibold text-ink">{{ $ortu->pekerjaan ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">Alamat Orang Tua</dt>
                            <dd class="font-semibold text-ink">{{ $ortu->alamat ?: '—' }}</dd>
                        </div>
                    </dl>
                @else
                    <p class="mt-2 text-small text-ink-muted">Belum ada relasi orang tua.</p>
                @endif
            </section>

            <section class="card card-pad">
                <h2 class="text-h4">Dokumen Persyaratan</h2>
                <div class="mt-3 space-y-2 text-small">
                    @foreach (JenisDokumen::semua() as $jenis)
                        @php
                            $dok = $pTerbaru?->dokumen->firstWhere('jenis_dokumen', $jenis);
                        @endphp
                        <div class="flex items-center justify-between rounded-md border border-line p-2.5">
                            <span class="font-medium text-ink">{{ $jenis->label() }}</span>
                            @if ($dok)
                                <a href="{{ route('berkas.dokumen', $dok) }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">
                                    <x-icon name="eye" :size="14" /> Lihat
                                </a>
                            @else
                                <span class="badge-neutral text-caption">Belum ada</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        </aside>
    </div>
</x-layouts.admin>
