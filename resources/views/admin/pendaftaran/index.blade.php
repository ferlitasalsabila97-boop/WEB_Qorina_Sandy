@php
    use App\Enums\StatusPembayaran;
    use App\Enums\StatusPendaftaran;
@endphp

<x-layouts.admin judul="Daftar Pendaftaran"
    :deskripsi="'Seluruh pendaftar tahun ajaran '.$tahunAjaran.'.'">
    <x-slot:aksi>
        <a href="{{ route('admin.belum-melengkapi') }}" class="btn-secondary btn-sm">Belum Melengkapi Formulir</a>
        <a href="{{ route('admin.rekapitulasi') }}" class="btn-primary btn-sm">
            <x-icon name="download" :size="16" /> Rekapitulasi
        </a>
    </x-slot:aksi>

    <form method="GET" action="{{ route('admin.pendaftaran') }}" class="card card-pad">
        <div class="grid gap-3 sm:grid-cols-2 desktop:grid-cols-4">
            <div>
                <label for="cari" class="field-label">Cari</label>
                <input id="cari" type="search" name="cari" value="{{ $cari }}" class="input"
                       placeholder="Nama, NIS, atau nomor registrasi">
            </div>
            <div>
                <label for="status" class="field-label">Status</label>
                <select id="status" name="status" class="input">
                    <option value="semua">Semua status</option>
                    @foreach (StatusPendaftaran::cases() as $opsi)
                        <option value="{{ $opsi->value }}" @selected($status === $opsi->value)>{{ $opsi->label() }}</option>
                    @endforeach
                </select>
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
                <button type="submit" class="btn-primary flex-1">Tampilkan</button>
                <a href="{{ route('admin.pendaftaran') }}" class="btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="mt-4 card">
        @if ($pendaftaran->isEmpty())
            <div class="p-6">
                <x-empty-state judul="Tidak ada pendaftar" ikon="users"
                               pesan="Pendaftar yang sesuai filter akan tampil di sini." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Nomor Registrasi</th>
                            <th>Calon Murid</th>
                            <th>Kelompok</th>
                            <th>Dikirim</th>
                            <th>Status</th>
                            <th>Berkas Fisik</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftaran as $p)
                            <tr>
                                <td class="whitespace-nowrap font-medium">{{ $p->nomor_registrasi }}</td>
                                <td>
                                    <p class="font-medium text-ink">{{ $p->siswa?->nama ?? '—' }}</p>
                                    <p class="text-caption text-ink-muted">{{ $p->jenis === 'daftar_ulang' ? 'Daftar Ulang' : 'Murid Baru' }}</p>
                                </td>
                                <td class="whitespace-nowrap">{{ $p->kelompok?->nama ?? '—' }}</td>
                                <td class="whitespace-nowrap">
                                    {{ $p->dikirim_pada?->translatedFormat('j M Y') ?? 'Belum dikirim' }}
                                </td>
                                <td>
                                    @if ($p->status === StatusPendaftaran::MenungguPembayaranFormulir && ! $p->dikirim_pada && $p->pembayaranFormulir?->status === StatusPembayaran::Terverifikasi)
                                        <span class="badge-primary">
                                            <x-icon name="check-circle" :size="16" />
                                            <span>Pembayaran Formulir Terverifikasi</span>
                                        </span>
                                    @else
                                        <x-status-badge :status="$p->status" />
                                    @endif
                                </td>
                                <td>
                                    @if ($p->status_berkas_fisik === 'sudah')
                                        <span class="badge-primary text-caption"><x-icon name="check-circle" :size="14" /> Sudah</span>
                                    @else
                                        <span class="badge-warning text-caption"><x-icon name="alert" :size="14" /> Belum</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.pendaftaran.show', $p) }}" class="btn-secondary btn-sm">Buka</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-line px-4 py-3">
                {{ $pendaftaran->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
