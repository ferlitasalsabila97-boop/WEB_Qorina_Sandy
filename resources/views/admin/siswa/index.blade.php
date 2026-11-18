<x-layouts.admin judul="Data Siswa"
    :deskripsi="'Seluruh data siswa terdaftar tahun ajaran '.$tahunAjaran.'.'">
    <x-slot:aksi>
        <a href="{{ route('admin.rekapitulasi', ['laporan' => 'siswa']) }}" class="btn-primary btn-sm">
            <x-icon name="download" :size="16" /> Ekspor Data Siswa
        </a>
    </x-slot:aksi>

    <form method="GET" action="{{ route('admin.siswa') }}" class="card card-pad">
        <div class="grid gap-3 sm:grid-cols-2 desktop:grid-cols-4">
            <div>
                <label for="cari" class="field-label">Cari</label>
                <input id="cari" type="search" name="cari" value="{{ $cari }}" class="input"
                       placeholder="Nama, NIS, atau nama orang tua">
            </div>
            <div>
                <label for="kelompok" class="field-label">Kelompok Usia</label>
                <select id="kelompok" name="kelompok" class="input">
                    <option value="">Semua kelompok</option>
                    @foreach ($kelompok as $k)
                        <option value="{{ $k->id_kelompok }}" @selected((string) $idKelompok === (string) $k->id_kelompok)>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="kebutuhan_khusus" class="field-label">Pendampingan Khusus</label>
                <select id="kebutuhan_khusus" name="kebutuhan_khusus" class="input">
                    <option value="">Semua</option>
                    <option value="1" @selected((string) $kebutuhan === '1')>Ya (Pendampingan Khusus)</option>
                    <option value="0" @selected((string) $kebutuhan === '0')>Tidak</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-primary flex-1">Terapkan</button>
                <a href="{{ route('admin.siswa') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="mt-4 card">
        @if ($siswa->isEmpty())
            <div class="p-6">
                <x-empty-state judul="Data siswa tidak ditemukan" ikon="users"
                               pesan="Gunakan kata kunci atau filter lain untuk menemukan siswa." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama Murid</th>
                            <th>L/P</th>
                            <th>Kelompok Aktif</th>
                            <th>Orang Tua/Wali</th>
                            <th>Pendampingan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $s)
                            @php
                                $p = $s->pendaftaranTerbaru();
                                $ortu = $s->orangTua;
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap font-medium text-ink">
                                    {{ $s->nis ?: '—' }}
                                </td>
                                <td>
                                    <p class="font-medium text-ink">{{ $s->nama }}</p>
                                    @if ($s->nama_panggilan)
                                        <p class="text-caption text-ink-muted">"{{ $s->nama_panggilan }}"</p>
                                    @endif
                                </td>
                                <td>{{ $s->jenis_kelamin }}</td>
                                <td class="whitespace-nowrap">{{ $p?->kelompok?->nama ?? '—' }}</td>
                                <td>
                                    <p class="text-small font-medium text-ink">{{ $ortu?->nama_ibu ?? $ortu?->nama_ayah ?? '—' }}</p>
                                    <p class="text-caption text-ink-muted">{{ $ortu?->telp ?? '—' }}</p>
                                </td>
                                <td>
                                    @if ($s->kebutuhan_khusus)
                                        <span class="badge-warning text-caption"><x-icon name="alert" :size="14" /> Ya</span>
                                    @else
                                        <span class="badge-neutral text-caption">Tidak</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.siswa.show', $s) }}" class="btn-secondary btn-sm">Buka Profil</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-line px-4 py-3">
                {{ $siswa->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
