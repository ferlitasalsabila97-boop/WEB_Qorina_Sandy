@php
    use App\Enums\StatusPembayaran;

    $kartu = [
        ['label' => 'Total Pendaftar', 'nilai' => $ringkasan['total'], 'ikon' => 'users', 'tautan' => route('admin.pendaftaran')],
        ['label' => 'Menunggu Verifikasi Pembayaran', 'nilai' => $ringkasan['verifikasi_pembayaran'], 'ikon' => 'wallet', 'tautan' => route('admin.pembayaran-formulir'), 'sorot' => $ringkasan['verifikasi_pembayaran'] > 0],
        ['label' => 'Menunggu Verifikasi Data', 'nilai' => $ringkasan['verifikasi_data'], 'ikon' => 'document', 'tautan' => route('admin.pendaftaran'), 'sorot' => $ringkasan['verifikasi_data'] > 0],
        ['label' => 'Diterima', 'nilai' => $ringkasan['diterima'], 'ikon' => 'check-circle', 'tautan' => route('admin.pendaftaran')],
        ['label' => 'Pembayaran Menunggu Konfirmasi', 'nilai' => $ringkasan['konfirmasi_uang_pangkal'], 'ikon' => 'coins', 'tautan' => route('admin.pembayaran'), 'sorot' => $ringkasan['konfirmasi_uang_pangkal'] > 0],
    ];
@endphp

<x-layouts.admin judul="Dashboard" :deskripsi="'Ringkasan pendaftaran tahun ajaran '.$tahunAjaran.'.'">
    <x-slot:aksi>
        <a href="{{ route('admin.pembayaran-formulir') }}" class="btn-secondary btn-sm w-full justify-center sm:w-auto">Verifikasi Pembayaran</a>
        <a href="{{ route('admin.pembayaran.tunai') }}" class="btn-primary btn-sm w-full justify-center sm:w-auto">
            <x-icon name="plus" :size="16" /> Catat Pembayaran Tunai
        </a>
    </x-slot:aksi>

    <div class="grid gap-3 sm:grid-cols-2 desktop:grid-cols-5">
        @foreach ($kartu as $k)
            <a href="{{ $k['tautan'] }}" @class([
                'card p-4 transition-colors hover:border-primary-600/40',
                'border-warning-700/30 bg-warning-50' => ! empty($k['sorot']),
            ])>
                <div class="flex items-start justify-between gap-2">
                    <p class="text-small text-ink-muted">{{ $k['label'] }}</p>
                    <x-icon :name="$k['ikon']" :size="18" class="text-ink-muted" />
                </div>
                <p class="mt-2 font-heading text-h2 text-ink">{{ number_format($k['nilai'], 0, ',', '.') }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 desktop:grid-cols-3">
        {{-- Kuota --}}
        <section class="card card-pad min-w-0 desktop:col-span-2">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 class="min-w-0 text-h3">Kuota Kelompok</h2>
                <a href="{{ route('admin.pengaturan') }}" class="btn-text">Atur kuota</a>
            </div>

            @if ($kelompok->isEmpty())
                <x-empty-state judul="Belum ada kelompok" ikon="users"
                               pesan="Tambahkan kelompok usia pada menu Pengaturan." />
            @else
                <div class="grid gap-4 tablet:grid-cols-3">
                    @foreach ($kelompok as $k)
                        @php
                            $persen = $k['model']->kuota > 0 ? round($k['terisi'] / $k['model']->kuota * 100) : 0;
                        @endphp
                        <div class="rounded-md border border-line p-4">
                            <div class="flex items-start justify-between gap-2">
                                <p class="min-w-0 flex-1 font-semibold text-ink">{{ $k['model']->nama }}</p>
                                @if ($k['penuh'])
                                    <span class="badge-neutral shrink-0"><x-icon name="info" :size="14" /> Penuh</span>
                                @elseif ($k['menipis'])
                                    <span class="badge-warning shrink-0"><x-icon name="alert" :size="14" /> Menipis</span>
                                @endif
                            </div>
                            <p class="mt-1 text-small text-ink-muted">terisi {{ $k['terisi'] }} dari {{ $k['model']->kuota }}</p>
                            <div class="mt-2 h-2 overflow-hidden rounded-pill bg-disabled">
                                <div @class(['h-full rounded-pill', 'bg-warning-700' => $k['menipis'], 'bg-primary-600' => ! $k['menipis'] && ! $k['penuh'], 'bg-status-neutral' => $k['penuh']])
                                     style="width: {{ min(100, max(2, $persen)) }}%"></div>
                            </div>
                            <p class="mt-1.5 text-small font-semibold text-ink">Sisa {{ $k['sisa'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Tugas --}}
        <section class="card card-pad min-w-0">
            <h2 class="mb-4 text-h3">Perlu Ditindaklanjuti</h2>
            <ul class="space-y-2">
                @foreach ([
                    ['label' => 'Bukti formulir menunggu', 'jumlah' => $ringkasan['verifikasi_pembayaran'], 'tautan' => route('admin.pembayaran-formulir')],
                    ['label' => 'Pendaftaran perlu diverifikasi', 'jumlah' => $ringkasan['verifikasi_data'], 'tautan' => route('admin.pendaftaran')],
                    ['label' => 'Uang pangkal menunggu konfirmasi', 'jumlah' => $ringkasan['konfirmasi_uang_pangkal'], 'tautan' => route('admin.pembayaran')],
                    ['label' => 'Berkas fisik belum diserahkan', 'jumlah' => $ringkasan['berkas_belum'], 'tautan' => route('admin.pendaftaran')],
                ] as $tugas)
                    <li>
                        <a href="{{ $tugas['tautan'] }}" class="flex items-center justify-between gap-3 rounded-md border border-line px-3 py-2.5 hover:bg-canvas">
                            <span class="min-w-0 flex-1 text-small text-ink">{{ $tugas['label'] }}</span>
                            <span @class([
                                'flex h-6 min-w-6 shrink-0 items-center justify-center rounded-pill px-1.5 text-caption font-bold',
                                'bg-danger-600 text-white' => $tugas['jumlah'] > 0,
                                'bg-disabled text-ink-muted' => $tugas['jumlah'] === 0,
                            ])>{{ $tugas['jumlah'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div class="mt-5 grid gap-5 desktop:grid-cols-3">
        {{-- Pendaftar terbaru --}}
        <section class="card min-w-0 desktop:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3">
                <h2 class="min-w-0 text-h3">Pendaftar Terbaru</h2>
                <a href="{{ route('admin.pendaftaran') }}" class="btn-text">Lihat semua</a>
            </div>

            @if ($terbaru->isEmpty())
                <div class="p-4">
                    <x-empty-state judul="Belum ada pendaftar" ikon="users"
                                   pesan="Pendaftar tahun ajaran {{ $tahunAjaran }} akan tampil di sini." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="table-admin">
                        <thead>
                            <tr>
                                <th>No. Registrasi</th>
                                <th>Calon Murid</th>
                                <th>Kelompok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($terbaru as $p)
                                <tr>
                                    <td class="font-medium">{{ $p->nomor_registrasi }}</td>
                                    <td>{{ $p->siswa?->nama }}</td>
                                    <td>{{ $p->kelompok?->nama }}</td>
                                    <td><x-status-badge :status="$p->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Status pembayaran --}}
        <section class="card card-pad min-w-0">
            <h2 class="mb-4 text-h3">Status Uang Pangkal</h2>
            <ul class="space-y-2.5">
                @foreach (StatusPembayaran::cases() as $status)
                    @continue(! in_array($status, [StatusPembayaran::BelumBayar, StatusPembayaran::MenungguKonfirmasi, StatusPembayaran::CicilanBerjalan, StatusPembayaran::Lunas], true))
                    <li class="flex items-center justify-between gap-3">
                        <span class="text-small text-ink-muted">{{ $status->label() }}</span>
                        <span class="font-semibold text-ink">{{ (int) ($pembayaran[$status->value] ?? 0) }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-4 text-caption text-ink-muted">Dihitung dari baris pembayaran uang pangkal, bukan jumlah siswa.</p>
        </section>
    </div>
</x-layouts.admin>
