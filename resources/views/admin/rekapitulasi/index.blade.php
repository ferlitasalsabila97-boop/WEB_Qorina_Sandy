<x-layouts.admin judul="Rekapitulasi dan Ekspor"
    deskripsi="Pratinjau dan unduh rekap pendaftaran, data murid, atau pembayaran dalam format CSV (dapat dibuka di Excel).">

    <div class="card card-pad mb-4">
        <form method="GET" action="{{ route('admin.rekapitulasi') }}" class="grid gap-3 sm:grid-cols-2 desktop:grid-cols-4">
            <div>
                <label for="laporan" class="field-label">Jenis Laporan</label>
                <select id="laporan" name="laporan" class="input">
                    <option value="pendaftaran" @selected($laporan === 'pendaftaran')>Rekap Pendaftaran</option>
                    <option value="siswa" @selected($laporan === 'siswa')>Rekap Data Murid</option>
                    <option value="pembayaran" @selected($laporan === 'pembayaran')>Rekap Pembayaran</option>
                </select>
            </div>

            <div>
                <label for="tahun_ajaran" class="field-label">Tahun Ajaran</label>
                <input id="tahun_ajaran" type="text" name="tahun_ajaran" value="{{ $tahunAjaran }}" class="input"
                       placeholder="Contoh: 2026/2027">
            </div>

            <div>
                <label for="kelompok" class="field-label">Kelompok</label>
                <select id="kelompok" name="kelompok" class="input">
                    <option value="">Semua kelompok</option>
                    @foreach ($kelompok as $k)
                        <option value="{{ $k->id_kelompok }}" @selected((string) $idKelompok === (string) $k->id_kelompok)>
                            {{ $k->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="btn-secondary flex-1">Tampilkan</button>
                <a href="{{ route('admin.rekapitulasi.ekspor', request()->query()) }}" class="btn-primary">
                    <x-icon name="download" :size="16" /> Ekspor
                </a>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="flex items-center justify-between gap-2 border-b border-line px-4 py-3">
            <h2 class="text-h4">Pratinjau Data (Maks. 10 baris)</h2>
            <span class="badge-neutral text-caption">{{ $laporan === 'siswa' ? 'Data Murid' : ucfirst($laporan) }}</span>
        </div>

        @if ($preview->isEmpty())
            <div class="p-6">
                <x-empty-state judul="Tidak ada data untuk ditampilkan" ikon="document"
                               pesan="Coba ubah filter atau pastikan data sudah tersedia di sistem." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        @if ($laporan === 'pendaftaran')
                            <tr>
                                <th>No. Registrasi</th>
                                <th>Calon Murid</th>
                                <th>Jenis</th>
                                <th>Kelompok</th>
                                <th>Tahun Ajaran</th>
                                <th>Status</th>
                                <th>Berkas Fisik</th>
                            </tr>
                        @elseif ($laporan === 'siswa')
                            <tr>
                                <th>No. Registrasi</th>
                                <th>NIS</th>
                                <th>Nama Murid</th>
                                <th>Kelompok</th>
                                <th>Tahun Ajaran</th>
                                <th>Orang Tua (Ibu)</th>
                                <th>No. WhatsApp</th>
                            </tr>
                        @else
                            <tr>
                                <th>Tanggal</th>
                                <th>No. Registrasi</th>
                                <th>Nama Murid</th>
                                <th>Jenis</th>
                                <th class="text-right">Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                            </tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach ($preview as $row)
                            @if ($laporan === 'pendaftaran')
                                <tr>
                                    <td class="font-medium">{{ $row->nomor_registrasi }}</td>
                                    <td>{{ $row->siswa?->nama ?? '—' }}</td>
                                    <td>{{ $row->jenis === 'daftar_ulang' ? 'Daftar Ulang' : 'Murid Baru' }}</td>
                                    <td>{{ $row->kelompok?->nama ?? '—' }}</td>
                                    <td>{{ $row->tahun_ajaran }}</td>
                                    <td><x-status-badge :status="$row->status" /></td>
                                    <td>{{ $row->status_berkas_fisik === 'sudah' ? 'Sudah' : 'Belum' }}</td>
                                </tr>
                            @elseif ($laporan === 'siswa')
                                @php $pAcuan = $row->pendaftaran->first(); @endphp
                                <tr>
                                    <td class="font-medium">{{ $pAcuan?->nomor_registrasi ?? '—' }}</td>
                                    <td>{{ $row->nis ?: '—' }}</td>
                                    <td class="font-medium">{{ $row->nama }}</td>
                                    <td>{{ $pAcuan?->kelompok?->nama ?? '—' }}</td>
                                    <td>{{ $pAcuan?->tahun_ajaran ?? '—' }}</td>
                                    <td>{{ $row->orangTua?->nama_ibu ?? '—' }}</td>
                                    <td>{{ $row->orangTua?->telp ?? '—' }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td class="whitespace-nowrap">{{ $row->created_at?->translatedFormat('j M Y') }}</td>
                                    <td>{{ $row->pendaftaran?->nomor_registrasi ?? '—' }}</td>
                                    <td>{{ $row->pendaftaran?->siswa?->nama ?? '—' }}</td>
                                    <td>{{ $row->jenis->label() }}{{ $row->cicilan_ke ? ' '.$row->cicilan_ke : '' }}</td>
                                    <td class="text-right font-medium">{{ $row->rupiah() }}</td>
                                    <td>{{ $row->metode->label() }}</td>
                                    <td><x-status-badge :status="$row->status" /></td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-4">
        <x-banner type="info">
            @if ($laporan === 'siswa')
                Berkas ekspor Data Murid menggunakan format CSV (UTF-8) yang dapat dibuka di Microsoft Excel dan memuat seluruh isian formulir pendaftaran (data calon murid, orang tua/wali, dokumen, angket, dan pernyataan) dari pendaftaran diterima. Gunakan filter Tahun Ajaran/Kelompok sebelum mengekspor untuk membatasi data.
            @else
                Berkas ekspor menggunakan format CSV dengan UTF-8 agar dapat dibuka langsung di Microsoft Excel. Gunakan filter di atas sebelum mengekspor untuk membatasi data.
            @endif
        </x-banner>
    </div>
</x-layouts.admin>
