@php
    $siswa = $pendaftaran->siswa;
    $tambahan = $siswa->data_tambahan ?? [];
    $angket = $pendaftaran->angket ?? [];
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

<form method="POST" action="{{ route('ortu.pendaftaran.kirim') }}" class="space-y-4"
      x-data="{ satu: false, dua: false }">
    @csrf

    <section class="card card-pad">
        <div class="flex items-center justify-between gap-2">
            <h3 class="text-h4">Data Calon Murid</h3>
            <a href="{{ route('ortu.pendaftaran.formulir', ['langkah' => 1]) }}" class="btn-text">Ubah</a>
        </div>
        <dl class="mt-3 grid gap-2 text-small sm:grid-cols-2">
            @foreach ([
                'Nama lengkap' => $siswa->nama,
                'Nama panggilan' => $siswa->nama_panggilan,
                'Jenis kelamin' => $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                'Tempat, tanggal lahir' => trim(($siswa->tempat_lahir ?? '').', '.($siswa->tanggal_lahir?->translatedFormat('j F Y') ?? ''), ', '),
                'Kelompok' => $pendaftaran->kelompok?->nama,
                'Berkebutuhan khusus' => $siswa->kebutuhan_khusus ? 'Ya' : 'Tidak',
                'Agama' => $tambahan['agama'] ?? null,
                'Alamat' => $siswa->alamat,
            ] as $label => $nilai)
                <div>
                    <dt class="text-ink-muted">{{ $label }}</dt>
                    <dd class="font-medium text-ink">{{ $nilai ?: '—' }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    <section class="card card-pad">
        <div class="flex items-center justify-between gap-2">
            <h3 class="text-h4">Data Orang Tua/Wali</h3>
            <a href="{{ route('ortu.pendaftaran.formulir', ['langkah' => 2]) }}" class="btn-text">Ubah</a>
        </div>
        <dl class="mt-3 grid gap-2 text-small sm:grid-cols-2">
            @forelse ($pendaftaran->keluarga as $anggota)
                <div>
                    <dt class="text-ink-muted">{{ $anggota->labelPeran() }}</dt>
                    <dd class="font-medium text-ink">{{ $anggota->nama }}</dd>
                </div>
                <div>
                    <dt class="text-ink-muted">Telepon {{ $anggota->labelPeran() }}</dt>
                    <dd class="font-medium text-ink">{{ $anggota->data['telepon'] ?? '—' }}</dd>
                </div>
            @empty
                <p class="text-ink-muted">Belum diisi.</p>
            @endforelse
        </dl>
    </section>

    <section class="card card-pad">
        <div class="flex items-center justify-between gap-2">
            <h3 class="text-h4">Dokumen</h3>
            <a href="{{ route('ortu.pendaftaran.formulir', ['langkah' => 3]) }}" class="btn-text">Ubah</a>
        </div>
        <ul class="mt-3 grid gap-2 text-small sm:grid-cols-2">
            @foreach ($daftarDokumen as $jenis)
                <li class="flex items-center gap-2">
                    <x-icon :name="$pendaftaran->dokumen->contains(fn ($d) => $d->jenis_dokumen === $jenis) ? 'check-circle' : 'alert'"
                            :size="16" class="text-primary-700" />
                    <span>{{ $jenis->label() }}</span>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="card card-pad">
        <div class="flex items-center justify-between gap-2">
            <h3 class="text-h4">Angket</h3>
            <a href="{{ route('ortu.pendaftaran.formulir', ['langkah' => 4]) }}" class="btn-text">Ubah</a>
        </div>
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

    <section class="card card-pad space-y-3">
        <h3 class="text-h4">Pernyataan</h3>

        <label class="flex items-start gap-3 rounded-md border border-line p-3">
            <input type="checkbox" name="setuju_data_benar" value="1" x-model="satu"
                   class="mt-1 rounded border-line-strong text-primary-600 focus:ring-primary-600">
            <span class="text-small text-ink">
                Saya menyatakan bahwa seluruh data dan dokumen yang saya berikan adalah benar dan sesuai aslinya. Apabila di kemudian hari terdapat ketidaksesuaian, saya bersedia menerima konsekuensi sesuai dengan aturan lembaga PAUD Al-Jihad.
            </span>
        </label>
        @error('setuju_data_benar')
            <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
        @enderror

        <div class="rounded-md border border-line p-3">
            <p class="text-small font-semibold text-ink">Pernyataan Kesanggupan</p>
            <ul class="mt-2 space-y-1.5 text-small text-ink-muted">
                <li>• Melunasi uang pangkal sesuai tanggal yang ditetapkan dan SPP sebelum tanggal 10.</li>
                <li>• Mentaati semua peraturan dan tata tertib sekolah.</li>
                <li>• Siap menanggung segala risiko/akibat pelanggaran peraturan sekolah.</li>
                <li>• Segala bentuk pembayaran yang telah dibayarkan tidak akan ditarik kembali.</li>
            </ul>
            <label class="mt-3 flex items-start gap-3">
                <input type="checkbox" name="setuju_kesanggupan" value="1" x-model="dua"
                       class="mt-1 rounded border-line-strong text-primary-600 focus:ring-primary-600">
                <span class="text-small text-ink">Saya menyatakan kesanggupan sebagaimana di atas.</span>
            </label>
            @error('setuju_kesanggupan')
                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
            @enderror
        </div>
    </section>

    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('ortu.pendaftaran.formulir', ['langkah' => 4]) }}" class="btn-secondary order-2 sm:order-1">
            <x-icon name="arrow-left" :size="16" /> Kembali
        </a>
        <div class="order-1 sm:order-2">
            <button type="submit" class="btn-primary w-full sm:w-auto" :disabled="!(satu && dua)"
                    :class="!(satu && dua) ? 'opacity-60' : ''">
                Kirim Pendaftaran
            </button>
            <p class="mt-1.5 text-caption text-ink-muted">Kedua pernyataan di atas perlu dicentang.</p>
        </div>
    </div>
</form>
