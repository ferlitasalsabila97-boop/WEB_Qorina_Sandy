<x-layouts.ortu judul="Daftar Ulang">
    <div class="card card-pad">
        <h2 class="font-heading text-h3 text-ink">Daftar Ulang Tahun Ajaran {{ $tahunAjaran }}</h2>
        <p class="mt-1 text-small text-ink-muted">Pendaftaran kembali untuk melanjutkan pendidikan di Qorina KB/RA Al-Jihad pada tahun ajaran berikutnya.</p>
    </div>

    @if ($pDaftarUlang)
        <div class="mt-4 card card-pad">
            <x-banner type="info" judul="Daftar Ulang Terkirim">
                Permohonan daftar ulang untuk <strong class="text-ink">{{ $siswa->nama }}</strong> telah dikirim pada tanggal
                {{ $pDaftarUlang->dikirim_pada?->translatedFormat('j F Y') }}.
            </x-banner>

            <dl class="mt-4 grid gap-3 text-small sm:grid-cols-2">
                <div>
                    <dt class="text-ink-muted">Tahun Ajaran Target</dt>
                    <dd class="font-semibold text-ink">{{ $pDaftarUlang->tahun_ajaran }}</dd>
                </div>
                <div>
                    <dt class="text-ink-muted">Kelompok Dituju</dt>
                    <dd class="font-semibold text-ink">{{ $pDaftarUlang->kelompok?->nama ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-ink-muted">Status</dt>
                    <dd class="mt-1"><x-status-badge :status="$pDaftarUlang->status" /></dd>
                </div>
            </dl>
        </div>
    @elseif (! $dibuka)
        <div class="mt-4 card card-pad">
            <x-banner type="info" judul="Daftar Ulang Belum Dibuka">
                Daftar ulang untuk tahun ajaran <strong class="text-ink">{{ $tahunAjaran }}</strong> belum dibuka.
                Silakan tunggu informasi dari sekolah. Daftar ulang diperuntukkan bagi murid yang melanjutkan pendidikan pada tahun ajaran berikutnya.
            </x-banner>

            <dl class="mt-4 grid gap-2 text-small sm:grid-cols-2">
                <div>
                    <dt class="text-ink-muted">Nama Murid</dt>
                    <dd class="font-semibold text-ink">{{ $siswa->nama }}</dd>
                </div>
                <div>
                    <dt class="text-ink-muted">Kelompok Saat Ini</dt>
                    <dd class="font-semibold text-ink">{{ $pLama->kelompok?->nama ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    @else
        <form method="POST" action="{{ route('ortu.daftar-ulang.simpan') }}" class="mt-4 grid gap-4">
            @csrf

            <div class="card card-pad">
                <h3 class="text-h4">Data Murid</h3>
                <dl class="mt-3 grid gap-2 text-small sm:grid-cols-2">
                    <div>
                        <dt class="text-ink-muted">Nama Murid</dt>
                        <dd class="font-semibold text-ink">{{ $siswa->nama }}</dd>
                    </div>
                    <div>
                        <dt class="text-ink-muted">Kelompok Saat Ini</dt>
                        <dd class="font-semibold text-ink">{{ $pLama->kelompok?->nama ?? '—' }}</dd>
                    </div>
                </dl>

                <div class="mt-4">
                    <label for="id_kelompok" class="field-label">Kelompok Usia Berikutnya</label>
                    <select id="id_kelompok" name="id_kelompok" class="input" required>
                        @foreach ($semuaKelompok as $k)
                            <option value="{{ $k->id_kelompok }}" @selected($k->id_kelompok === $kelompokDisarankan->id_kelompok)>
                                {{ $k->nama }} ({{ $k->rentang_usia }}) — @if($k->id_kelompok === $kelompokDisarankan->id_kelompok) Disarankan @else Opsi @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="field-hint">Sistem menyarankan kelompok {{ $kelompokDisarankan->nama }} berdasarkan jenjang sebelumnya.</p>
                </div>
            </div>

            <div class="card card-pad">
                <h3 class="text-h4">Konfirmasi Data</h3>
                <p class="mt-1 text-small text-ink-muted">Apabila ada perubahan alamat, pekerjaan, atau nomor WhatsApp, tuliskan pada kolom catatan di bawah.</p>

                <div class="mt-3">
                    <label for="perubahan_data" class="field-label">Catatan Perubahan Data (Opsional)</label>
                    <textarea id="perubahan_data" name="perubahan_data" rows="3" class="input"
                              placeholder="Contoh: Nomor WA berganti ke 08123456789 atau pindah alamat ke Jl. Merdeka No. 5.">{{ old('perubahan_data') }}</textarea>
                </div>

                <div class="mt-4">
                    <label class="flex items-start gap-3 rounded-md border border-line p-3">
                        <input type="checkbox" name="setuju_data_benar" value="1" required
                               class="mt-1 rounded border-line-strong text-primary-600 focus:ring-primary-600">
                        <span class="text-small text-ink">
                            Saya menyatakan data di atas benar dan mendaftarkan kembali putra/putri saya untuk tahun ajaran {{ $tahunAjaran }}.
                        </span>
                    </label>
                </div>

                <button type="submit" class="btn-primary mt-4 w-full">
                    <x-icon name="check-circle" :size="18" /> Kirim Daftar Ulang
                </button>
            </div>
        </form>
    @endif
</x-layouts.ortu>
