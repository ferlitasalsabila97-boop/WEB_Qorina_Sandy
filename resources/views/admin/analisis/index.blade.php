<x-layouts.admin judul="Analisis Data — Bagian SM"
    deskripsi="Hasil analisis clustering murid baru dan absensi guru yang diimpor dari bagian Science and Mathematics (SM).">

    <div class="card card-pad mb-4 flex flex-wrap items-center justify-between gap-3">
        <nav class="flex flex-wrap gap-2" aria-label="Navigasi Analisis">
            <a href="{{ route('admin.analisis', ['tab' => 'murid']) }}"
               @class([
                   'rounded-pill border px-4 py-2 text-small font-semibold',
                   'border-primary-600 bg-primary-600 text-white' => $tab === 'murid',
                   'border-line-strong bg-surface text-ink hover:border-primary-600' => $tab !== 'murid',
               ])>
                Clustering Murid Baru (Ferlita Salsabila)
            </a>
            <a href="{{ route('admin.analisis', ['tab' => 'guru']) }}"
               @class([
                   'rounded-pill border px-4 py-2 text-small font-semibold',
                   'border-primary-600 bg-primary-600 text-white' => $tab === 'guru',
                   'border-line-strong bg-surface text-ink hover:border-primary-600' => $tab !== 'guru',
               ])>
                Clustering Absensi Guru (Muh Risky Ramadan)
            </a>
        </nav>

        <button type="button" onclick="document.getElementById('dialog-impor').showModal()" class="btn-primary btn-sm">
            <x-icon name="upload" :size="16" /> Impor Data SM
        </button>
    </div>

    @if ($tab === 'murid')
        <div class="card card-pad space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                <div>
                    <h2 class="text-h3 text-ink">Clustering Pendaftaran Murid Baru (K-Prototypes)</h2>
                    <p class="text-small text-ink-muted">
                        Dianalisis berdasarkan variabel usia pendaftaran, siklus bulan daftar, area alamat, dan kelompok pendidikan.
                    </p>
                </div>
                <div class="text-caption text-ink-muted">
                    Terakhir diimpor: <strong class="text-ink">{{ $imporMuridPada?->translatedFormat('j F Y, H:i') ?? 'Belum ada data' }}</strong>
                </div>
            </div>

            @if ($dataMurid)
                @if (isset($dataMurid['clusters']))
                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach ($dataMurid['clusters'] as $c)
                            <div class="rounded-md border border-line p-4 bg-canvas">
                                <p class="text-small font-semibold text-primary-700">{{ $c['nama'] ?? 'Cluster' }}</p>
                                <p class="mt-1 font-heading text-h2 text-ink">{{ $c['jumlah'] ?? 0 }} <span class="text-small font-normal text-ink-muted">murid</span></p>
                                <p class="mt-2 text-small text-ink-muted">{{ $c['karakteristik'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @elseif (isset($dataMurid['rows']))
                    <div class="overflow-x-auto">
                        <table class="table-admin">
                            <thead>
                                <tr>
                                    @foreach (array_keys($dataMurid['rows'][0] ?? []) as $col)
                                        <th>{{ ucfirst($col) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (array_slice($dataMurid['rows'], 0, 15) as $row)
                                    <tr>
                                        @foreach ($row as $val)
                                            <td>{{ $val }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @else
                <x-empty-state judul="Belum Ada Hasil Impor Murid Baru" ikon="chart"
                               pesan="Gunakan tombol 'Impor Data SM' di atas untuk mengunggah berkas JSON/CSV hasil pengerjaan tim Science and Mathematics." />
            @endif
        </div>
    @elseif ($tab === 'guru')
        <div class="card card-pad space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                <div>
                    <h2 class="text-h3 text-ink">Clustering Absensi Guru (K-Means & Agglomerative)</h2>
                    <p class="text-small text-ink-muted">
                        Evaluasi tingkat kehadiran, keterlambatan, dan jam kerja pengajar. Data ini bersifat privat internal admin.
                    </p>
                </div>
                <div class="text-caption text-ink-muted">
                    Terakhir diimpor: <strong class="text-ink">{{ $imporGuruPada?->translatedFormat('j F Y, H:i') ?? 'Belum ada data' }}</strong>
                </div>
            </div>

            @if ($dataGuru)
                @if (isset($dataGuru['rows']))
                    <div class="overflow-x-auto">
                        <table class="table-admin">
                            <thead>
                                <tr>
                                    @foreach (array_keys($dataGuru['rows'][0] ?? []) as $col)
                                        <th>{{ ucfirst($col) }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dataGuru['rows'] as $row)
                                    <tr>
                                        @foreach ($row as $val)
                                            <td>{{ $val }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="rounded-md border border-line p-4 bg-canvas text-small">
                        <pre class="overflow-x-auto">{{ json_encode($dataGuru, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                @endif
            @else
                <x-empty-state judul="Belum Ada Hasil Impor Absensi Guru" ikon="chart"
                               pesan="Gunakan tombol 'Impor Data SM' di atas untuk mengunggah berkas JSON/CSV hasil pengerjaan tim Science and Mathematics." />
            @endif
        </div>
    @endif

    {{-- Modal Dialog Impor --}}
    <dialog id="dialog-impor" class="rounded-md border border-line bg-surface p-6 shadow-card backdrop:bg-ink/50 max-w-md w-full">
        <h3 class="font-heading text-h3 text-ink">Impor Hasil Analisis SM</h3>
        <p class="mt-1 text-small text-ink-muted">Unggah berkas JSON atau CSV yang diekspor dari script Python tim Science and Mathematics.</p>

        <form method="POST" action="{{ route('admin.analisis.impor') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <div>
                <label for="jenis" class="field-label">Jenis Analisis</label>
                <select id="jenis" name="jenis" class="input" required>
                    <option value="murid_baru">Clustering Murid Baru (K-Prototypes)</option>
                    <option value="absensi_guru">Clustering Absensi Guru (K-Means/Agglomerative)</option>
                </select>
            </div>

            <div>
                <label for="berkas" class="field-label">Berkas (JSON atau CSV)</label>
                <input id="berkas" name="berkas" type="file" accept=".json,.csv,.txt" required class="input p-2">
            </div>

            <div class="flex justify-end gap-2 border-t border-line pt-3">
                <button type="button" onclick="document.getElementById('dialog-impor').close()" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Impor Data</button>
            </div>
        </form>
    </dialog>
</x-layouts.admin>
