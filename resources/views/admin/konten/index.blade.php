<x-layouts.admin judul="Konten Website (CMS)"
    deskripsi="Kelola teks profil, tim guru, pengumuman, dan FAQ tanpa memerlukan pengembang.">

    <div class="card card-pad mb-4">
        <nav class="flex flex-wrap gap-2" aria-label="Navigasi CMS">
            @foreach ([
                'teks' => 'Teks Profil & Halaman',
                'guru' => 'Tim Pengajar & Guru',
                'faq' => 'Pertanyaan Umum (FAQ)',
                'pengumuman' => 'Pengumuman Beranda',
            ] as $k => $label)
                <a href="{{ route('admin.konten', ['tab' => $k]) }}"
                   @class([
                       'rounded-pill border px-4 py-2 text-small font-semibold',
                       'border-primary-600 bg-primary-600 text-white' => $tab === $k,
                       'border-line-strong bg-surface text-ink hover:border-primary-600' => $tab !== $k,
                   ])>
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>

    @if ($tab === 'teks')
        <form method="POST" action="{{ route('admin.konten.simpan-teks') }}" class="grid gap-4">
            @csrf

            <div class="card card-pad space-y-3">
                <h2 class="text-h4">Beranda Publik</h2>
                <x-field name="konten[beranda_hero_judul]" label="Judul Utama (Hero Title)" :value="$konten['beranda_hero_judul']?->isi ?? ''" />
                <x-field name="konten[beranda_hero_subjudul]" label="Subjudul Hero" :value="$konten['beranda_hero_subjudul']?->isi ?? ''" />
                <div>
                    <label for="sambutan_kepala_sekolah" class="field-label">Sambutan Kepala Sekolah</label>
                    <textarea id="sambutan_kepala_sekolah" name="konten[sambutan_kepala_sekolah]" rows="4" class="input">{{ $konten['sambutan_kepala_sekolah']?->isi ?? '' }}</textarea>
                </div>
            </div>

            <div class="card card-pad space-y-3">
                <h2 class="text-h4">Profil Yayasan</h2>
                <div>
                    <label for="profil_sejarah" class="field-label">Sejarah Yayasan</label>
                    <textarea id="profil_sejarah" name="konten[profil_sejarah]" rows="4" class="input">{{ $konten['profil_sejarah']?->isi ?? '' }}</textarea>
                </div>
                <div>
                    <label for="profil_visi" class="field-label">Visi</label>
                    <input id="profil_visi" name="konten[profil_visi]" value="{{ $konten['profil_visi']?->isi ?? '' }}" class="input">
                </div>
                <div>
                    <label for="profil_misi" class="field-label">Misi (Satu per baris)</label>
                    <textarea id="profil_misi" name="konten[profil_misi]" rows="4" class="input">{{ $konten['profil_misi']?->isi ?? '' }}</textarea>
                </div>
                <div>
                    <label for="profil_naungan_disdik" class="field-label">Keterangan Naungan — Dinas Pendidikan (KB)</label>
                    <textarea id="profil_naungan_disdik" name="konten[profil_naungan_disdik]" rows="3" class="input">{{ $konten['profil_naungan_disdik']?->isi ?? '' }}</textarea>
                </div>
                <div>
                    <label for="profil_naungan_kemenag" class="field-label">Keterangan Naungan — Kementerian Agama (RA A &amp; RA B)</label>
                    <textarea id="profil_naungan_kemenag" name="konten[profil_naungan_kemenag]" rows="3" class="input">{{ $konten['profil_naungan_kemenag']?->isi ?? '' }}</textarea>
                </div>
            </div>

            <div class="card card-pad space-y-3">
                <h2 class="text-h4">Program Pendidikan</h2>
                <div>
                    <label for="program_kb" class="field-label">Deskripsi Program Kelompok Bermain (KB)</label>
                    <textarea id="program_kb" name="konten[program_kb]" rows="3" class="input">{{ $konten['program_kb']?->isi ?? '' }}</textarea>
                </div>
                <div>
                    <label for="program_ra_a" class="field-label">Deskripsi Program Raudhatul Athfal A (RA A)</label>
                    <textarea id="program_ra_a" name="konten[program_ra_a]" rows="3" class="input">{{ $konten['program_ra_a']?->isi ?? '' }}</textarea>
                </div>
                <div>
                    <label for="program_ra_b" class="field-label">Deskripsi Program Raudhatul Athfal B (RA B)</label>
                    <textarea id="program_ra_b" name="konten[program_ra_b]" rows="3" class="input">{{ $konten['program_ra_b']?->isi ?? '' }}</textarea>
                </div>
            </div>

            <div class="card card-pad space-y-3">
                <h2 class="text-h4">Info Pendaftaran Publik</h2>
                <div>
                    <label for="info_persyaratan" class="field-label">Persyaratan Pendaftaran (Satu per baris)</label>
                    <textarea id="info_persyaratan" name="konten[info_persyaratan]" rows="4" class="input">{{ $konten['info_persyaratan']?->isi ?? '' }}</textarea>
                </div>
                <div>
                    <label for="info_berkas_fisik" class="field-label">Berkas Fisik (Satu per baris)</label>
                    <textarea id="info_berkas_fisik" name="konten[info_berkas_fisik]" rows="4" class="input">{{ $konten['info_berkas_fisik']?->isi ?? '' }}</textarea>
                </div>
                <div>
                    <label for="info_rincian_uang_pangkal" class="field-label">Rincian Biaya Pendaftaran / Uang Pangkal (Satu per baris)</label>
                    <textarea id="info_rincian_uang_pangkal" name="konten[info_rincian_uang_pangkal]" rows="9" class="input">{{ $konten['info_rincian_uang_pangkal']?->isi ?? '' }}</textarea>
                    <p class="field-hint">Format tiap baris: <code>Nama komponen = nominal</code> (contoh: <code>Perlengkapan Sekolah = 400000</code>). Nominal ditulis angka saja. Total akan ditampilkan otomatis di halaman Info Pendaftaran. Pastikan total rincian selaras dengan Nominal Uang Pangkal di Pengaturan.</p>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary">
                    <x-icon name="check-circle" :size="18" /> Simpan Semua Teks
                </button>
            </div>
        </form>
    @elseif ($tab === 'guru')
        <div class="grid gap-4 desktop:grid-cols-[1.5fr_1fr]">
            <div class="card">
                <div class="border-b border-line px-4 py-3">
                    <h2 class="text-h4">Daftar Tim Pengajar</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Urutan</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($guru as $g)
                                <tr>
                                    <td>
                                        <div class="h-10 w-10 overflow-hidden rounded-pill bg-canvas border border-line">
                                            @if ($g->foto)
                                                <img src="{{ $g->fotoUrl() }}" alt="{{ $g->nama }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full items-center justify-center font-bold text-ink-muted">
                                                    {{ strtoupper(substr($g->nama, 0, 1)) }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="font-medium text-ink">{{ $g->nama }}</td>
                                    <td class="text-small text-ink-muted">{{ $g->jabatan }}</td>
                                    <td>{{ $g->urutan }}</td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('admin.konten.guru.destroy', $g) }}" class="inline-block"
                                              onsubmit="return confirm('Hapus data pengajar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card card-pad self-start">
                <h2 class="text-h4">Tambah / Ubah Pengajar</h2>
                <form method="POST" action="{{ route('admin.konten.guru.store') }}" enctype="multipart/form-data" class="mt-3 space-y-3">
                    @csrf
                    <x-field name="nama" label="Nama Pengajar" required />
                    <x-field name="jabatan" label="Jabatan / Tugas" placeholder="Contoh: Guru RA A" required />
                    <x-field name="urutan" label="Urutan Tampil" type="number" value="1" required />
                    <div>
                        <label for="foto_guru" class="field-label">Foto Profil (Opsional)</label>
                        <input id="foto_guru" name="foto" type="file" accept="image/*" class="input p-2">
                    </div>
                    <button type="submit" class="btn-primary w-full">Simpan Pengajar</button>
                </form>
            </div>
        </div>
    @elseif ($tab === 'faq')
        <div class="grid gap-4 desktop:grid-cols-[1.5fr_1fr]">
            <div class="card">
                <div class="border-b border-line px-4 py-3">
                    <h2 class="text-h4">Daftar Pertanyaan Umum (FAQ)</h2>
                </div>
                <div class="divide-y divide-line">
                    @foreach ($faq as $f)
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-2">
                                <span class="badge-neutral text-caption">{{ $f->kategori }}</span>
                                <form method="POST" action="{{ route('admin.konten.faq.destroy', $f) }}" onsubmit="return confirm('Hapus FAQ ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                            <p class="mt-2 font-semibold text-ink">{{ $f->pertanyaan }}</p>
                            <p class="mt-1 text-small text-ink-muted">{{ $f->jawaban }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card card-pad self-start">
                <h2 class="text-h4">Tambah FAQ</h2>
                <form method="POST" action="{{ route('admin.konten.faq.store') }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label for="kategori_faq" class="field-label">Kategori</label>
                        <select id="kategori_faq" name="kategori" class="input" required>
                            <option value="Pendaftaran">Pendaftaran</option>
                            <option value="Pembayaran">Pembayaran</option>
                            <option value="Setelah Diterima">Setelah Diterima</option>
                            <option value="Umum">Umum</option>
                        </select>
                    </div>
                    <x-field name="pertanyaan" label="Pertanyaan" required />
                    <div>
                        <label for="jawaban_faq" class="field-label">Jawaban</label>
                        <textarea id="jawaban_faq" name="jawaban" rows="3" class="input" required></textarea>
                    </div>
                    <x-field name="urutan" label="Urutan" type="number" value="1" required />
                    <button type="submit" class="btn-primary w-full">Simpan FAQ</button>
                </form>
            </div>
        </div>
    @elseif ($tab === 'pengumuman')
        <div class="grid gap-4 desktop:grid-cols-[1.5fr_1fr]">
            <div class="card">
                <div class="border-b border-line px-4 py-3">
                    <h2 class="text-h4">Pengumuman Beranda</h2>
                </div>
                <div class="divide-y divide-line">
                    @foreach ($pengumuman as $p)
                        <div class="p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span @class(['badge-primary' => $p->aktif, 'badge-neutral' => ! $p->aktif])>
                                    {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                <form method="POST" action="{{ route('admin.konten.pengumuman.destroy', $p) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                            <p class="mt-2 font-semibold text-ink">{{ $p->judul }}</p>
                            @if ($p->isi)
                                <p class="mt-1 text-small text-ink-muted">{{ $p->isi }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card card-pad self-start">
                <h2 class="text-h4">Tambah Pengumuman Baru</h2>
                <form method="POST" action="{{ route('admin.konten.pengumuman.store') }}" class="mt-3 space-y-3">
                    @csrf
                    <x-field name="judul" label="Judul Pengumuman" required />
                    <div>
                        <label for="isi_p" class="field-label">Isi Pengumuman (Opsional)</label>
                        <textarea id="isi_p" name="isi" rows="3" class="input"></textarea>
                    </div>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <x-field name="mulai" label="Tanggal Mulai" type="date" />
                        <x-field name="selesai" label="Tanggal Selesai" type="date" />
                    </div>
                    <button type="submit" class="btn-primary w-full">Simpan Pengumuman</button>
                </form>
            </div>
        </div>
    @endif
</x-layouts.admin>
