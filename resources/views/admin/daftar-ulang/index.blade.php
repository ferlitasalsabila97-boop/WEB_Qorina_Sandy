<x-layouts.admin judul="Daftar Ulang"
    :deskripsi="'Pendaftaran kembali murid aktif tahun ajaran '.$tahunAjaran.'.'">

    <div class="grid gap-3 sm:grid-cols-2">
        <div class="card card-pad flex items-center justify-between">
            <div>
                <p class="text-small text-ink-muted">Menunggu Verifikasi</p>
                <p class="font-heading text-h2 text-warning-700">{{ $jumlahMenunggu }}</p>
            </div>
            <x-icon name="clock" :size="32" class="text-warning-700/40" />
        </div>
        <div class="card card-pad flex items-center justify-between">
            <div>
                <p class="text-small text-ink-muted">Daftar Ulang Disetujui</p>
                <p class="font-heading text-h2 text-primary-700">{{ $jumlahDisetujui }}</p>
            </div>
            <x-icon name="check-circle" :size="32" class="text-primary-600/40" />
        </div>
    </div>

    <div class="mt-4 card card-pad">
        <form method="GET" action="{{ route('admin.daftar-ulang') }}" class="flex gap-2 sm:max-w-md">
            <label for="cari" class="sr-only">Cari nama atau registrasi</label>
            <input id="cari" type="search" name="cari" value="{{ $cari }}" class="input"
                   placeholder="Cari nama atau nomor registrasi…">
            <button type="submit" class="btn-secondary btn-sm shrink-0">Cari</button>
        </form>
    </div>

    <div class="mt-4 card">
        @if ($daftarUlang->isEmpty())
            <div class="p-6">
                <x-empty-state judul="Tidak ada permohonan daftar ulang" ikon="refresh"
                               pesan="Permohonan daftar ulang dari orang tua murid aktif akan tampil di sini." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Calon Murid</th>
                            <th>No. Registrasi</th>
                            <th>Kelompok Dituju</th>
                            <th>Dikirim</th>
                            <th>Status</th>
                            <th>Catatan Perubahan</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarUlang as $p)
                            <tr>
                                <td class="font-medium text-ink">{{ $p->siswa?->nama ?? '—' }}</td>
                                <td class="whitespace-nowrap">{{ $p->nomor_registrasi }}</td>
                                <td class="whitespace-nowrap">{{ $p->kelompok?->nama ?? '—' }}</td>
                                <td class="whitespace-nowrap">{{ $p->dikirim_pada?->translatedFormat('j M Y') }}</td>
                                <td><x-status-badge :status="$p->status" /></td>
                                <td class="max-w-xs text-small text-ink-muted">{{ $p->catatan ?: '—' }}</td>
                                <td class="text-right">
                                    @if ($p->status->value === 'menunggu_verifikasi')
                                        <form method="POST" action="{{ route('admin.daftar-ulang.verifikasi', $p) }}" class="inline-block">
                                            @csrf
                                            <button type="submit" class="btn-primary btn-sm">Setujui</button>
                                        </form>
                                    @else
                                        <span class="text-caption text-ink-muted">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-line px-4 py-3">
                {{ $daftarUlang->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
