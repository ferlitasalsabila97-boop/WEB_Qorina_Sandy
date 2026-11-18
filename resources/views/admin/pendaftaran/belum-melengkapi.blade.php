@php
    $wa = function (?string $nomor) {
        $digit = preg_replace('/\D/', '', (string) $nomor);

        return 'https://wa.me/'.($digit ?: '');
    };
@endphp

<x-layouts.admin judul="Belum Melengkapi Formulir"
    deskripsi="Pendaftar yang pembayaran formulirnya sudah terverifikasi tetapi formulirnya belum dikirim.">
    <x-slot:aksi>
        <a href="{{ route('admin.pendaftaran') }}" class="btn-secondary btn-sm">Daftar Pendaftaran</a>
    </x-slot:aksi>

    <div class="card card-pad">
        <x-banner type="warning" judul="Tindak lanjut manual lewat WhatsApp">
            Sistem tidak mengirim notifikasi otomatis. Hubungi orang tua satu per satu untuk mengingatkan melengkapi formulir.
        </x-banner>

        <form method="GET" action="{{ route('admin.belum-melengkapi') }}" class="mt-4 flex gap-2 sm:max-w-md">
            <label for="cari" class="sr-only">Cari nama atau nomor registrasi</label>
            <input id="cari" type="search" name="cari" value="{{ $cari }}" class="input"
                   placeholder="Cari nama atau nomor registrasi…">
            <button type="submit" class="btn-secondary btn-sm shrink-0">Cari</button>
        </form>
    </div>

    <div class="mt-4 card">
        @if ($daftar->isEmpty())
            <div class="p-6">
                <x-empty-state judul="Semua sudah melengkapi" ikon="check-circle"
                               pesan="Tidak ada pendaftar yang menunggu pengisian formulir pada saat ini." />
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Calon Murid</th>
                            <th>Nomor Registrasi</th>
                            <th>Kelompok</th>
                            <th>Pembayaran Diverifikasi</th>
                            <th>Nomor WhatsApp</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftar as $p)
                            @php
                                $ortu = $p->siswa?->orangTua;
                            @endphp
                            <tr>
                                <td class="font-medium text-ink">{{ $p->siswa?->nama ?? '—' }}</td>
                                <td class="whitespace-nowrap">{{ $p->nomor_registrasi }}</td>
                                <td class="whitespace-nowrap">{{ $p->kelompok?->nama ?? '—' }}</td>
                                <td class="whitespace-nowrap">
                                    {{ $p->pembayaranFormulir?->diverifikasi_pada?->translatedFormat('j M Y') ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap">{{ $ortu?->telp ?? '—' }}</td>
                                <td class="text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.pendaftaran.show', $p) }}" class="btn-secondary btn-sm">Buka</a>
                                        @if ($ortu?->telp)
                                            <a href="{{ $wa($ortu->telp) }}" target="_blank" rel="noopener" class="btn-primary btn-sm">
                                                <x-icon name="whatsapp" :size="16" /> Ingatkan
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-line px-4 py-3">
                {{ $daftar->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
