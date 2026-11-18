@php
    use App\Enums\JenisPembayaran;
    use App\Enums\StatusPembayaran;
    use App\Models\Pengaturan;

    $biayaFormulir = Pengaturan::angka('biaya_formulir', 20000);
    $tagihan = $dipilih
        ? $dipilih->pembayaran
            ->filter(fn ($baris) => $baris->jenis === JenisPembayaran::UangPangkal
                && in_array($baris->status, [StatusPembayaran::BelumBayar, StatusPembayaran::Ditolak], true))
            ->sortBy('cicilan_ke')
        : collect();
@endphp

<x-layouts.admin judul="Catat Pembayaran Tunai"
    deskripsi="Dipakai guru jaga atau kepala sekolah saat menerima uang langsung di sekolah.">
    <x-slot:aksi>
        <a href="{{ route('admin.pembayaran') }}" class="btn-secondary btn-sm">
            <x-icon name="arrow-left" :size="16" /> Daftar Pembayaran
        </a>
    </x-slot:aksi>

    <div class="card card-pad">
        <h2 class="text-h4">1. Cari Siswa</h2>
        <form method="GET" action="{{ route('admin.pembayaran.tunai') }}" class="mt-3 flex gap-2">
            <label for="cari" class="sr-only">Cari nama atau NIS</label>
            <input id="cari" type="search" name="cari" value="{{ $cari }}" class="input"
                   placeholder="Ketik nama, NIS, atau nomor registrasi…">
            <button type="submit" class="btn-secondary btn-sm shrink-0">
                <x-icon name="search" :size="16" /> Cari
            </button>
        </form>

        @if ($cari !== '' && $daftar->isEmpty())
            <div class="mt-4 rounded-md border border-line bg-canvas p-4 text-small text-ink-muted">
                Tidak ada siswa yang cocok. Pastikan pendaftaran sudah diterima atau sedang diverifikasi.
            </div>
        @endif

        @if ($daftar->isNotEmpty())
            <ul class="mt-4 grid gap-2">
                @foreach ($daftar as $p)
                    <li>
                        <a href="{{ route('admin.pembayaran.tunai', ['cari' => $cari, 'pendaftaran' => $p->id_pendaftaran]) }}"
                           @class([
                               'flex flex-wrap items-center justify-between gap-2 rounded-md border px-4 py-3',
                               'border-primary-600 bg-primary-50' => $dipilih?->is($p),
                               'border-line hover:border-primary-600' => ! $dipilih?->is($p),
                           ])>
                            <span>
                                <span class="block font-semibold text-ink">{{ $p->siswa?->nama ?? '—' }}</span>
                                <span class="block text-small text-ink-muted">
                                    {{ $p->nomor_registrasi }} · {{ $p->kelompok?->nama }} · {{ $p->status->label() }}
                                </span>
                            </span>
                            <span class="text-small font-semibold text-primary-700">Pilih</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    @if ($dipilih)
        <div class="mt-4 card card-pad"
             x-data="{
                 jenis: '{{ old('jenis', 'formulir') }}',
                 nominal: '{{ old('nominal', $biayaFormulir) }}',
                 pilihTagihan(el) {
                     if (! el.value) return;
                     const opsi = el.options[el.selectedIndex];
                     this.nominal = opsi.dataset.nominal ?? this.nominal;
                 }
             }">
            <h2 class="text-h4">2. Isi Pembayaran</h2>
            <p class="mt-1 text-small text-ink-muted">
                Siswa: <span class="font-semibold text-ink">{{ $dipilih->siswa?->nama }}</span>
                · {{ $dipilih->nomor_registrasi }} · {{ $dipilih->kelompok?->nama }}
            </p>

            <form method="POST" action="{{ route('admin.pembayaran.tunai.simpan') }}" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="id_pendaftaran" value="{{ $dipilih->id_pendaftaran }}">

                <fieldset>
                    <legend class="field-label">Jenis pembayaran</legend>
                    <div class="flex flex-wrap gap-3">
                        <label class="flex min-h-[48px] cursor-pointer items-center gap-2 rounded-md border px-4"
                               :class="jenis === 'formulir' ? 'border-primary-600 bg-primary-50' : 'border-line-strong'">
                            <input type="radio" name="jenis" value="formulir" x-model="jenis"
                                   @change="nominal = '{{ $biayaFormulir }}'"
                                   class="border-line-strong text-primary-600 focus:ring-primary-600">
                            <span class="text-body">Biaya formulir</span>
                        </label>
                        <label class="flex min-h-[48px] cursor-pointer items-center gap-2 rounded-md border px-4"
                               :class="jenis === 'uang_pangkal' ? 'border-primary-600 bg-primary-50' : 'border-line-strong'">
                            <input type="radio" name="jenis" value="uang_pangkal" x-model="jenis"
                                   class="border-line-strong text-primary-600 focus:ring-primary-600">
                            <span class="text-body">Uang pangkal</span>
                        </label>
                    </div>
                </fieldset>

                <div x-show="jenis === 'uang_pangkal'" x-cloak>
                    @if ($tagihan->isNotEmpty())
                        <label for="id_bayar" class="field-label">Tagihan yang dibayar</label>
                        <select id="id_bayar" name="id_bayar" class="input" @change="pilihTagihan($event)">
                            @foreach ($tagihan as $t)
                                <option value="{{ $t->id_bayar }}" data-nominal="{{ $t->nominal }}"
                                        @selected((string) old('id_bayar') === (string) $t->id_bayar)>
                                    {{ $t->cicilan_ke ? 'Cicilan '.$t->cicilan_ke : 'Uang Pangkal' }}
                                    · Rp{{ number_format($t->nominal, 0, ',', '.') }}
                                    · {{ $t->status->label() }}
                                </option>
                            @endforeach
                        </select>
                        <p class="field-hint">Sisa uang pangkal saat ini Rp{{ number_format($dipilih->sisaUangPangkal(), 0, ',', '.') }}.</p>
                    @else
                        <x-banner type="info">
                            Belum ada tagihan uang pangkal untuk siswa ini. Pembayaran tunai akan dibuat sebagai tagihan baru.
                        </x-banner>
                    @endif
                </div>

                <div>
                    <label for="nominal" class="field-label">Nominal diterima</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-small font-semibold text-ink-muted">Rp</span>
                        <input id="nominal" name="nominal" type="number" inputmode="numeric" min="1000" step="1000"
                               x-model="nominal" required class="input pl-10">
                    </div>
                    @error('nominal')
                        <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
                    @enderror
                </div>

                <div>
                    <label for="catatan" class="field-label">Catatan (boleh dikosongkan)</label>
                    <input id="catatan" name="catatan" type="text" maxlength="255" class="input"
                           placeholder="Contoh: Diterima oleh Bu Rina di kantor sekolah.">
                </div>

                <dl class="rounded-md border border-line bg-canvas p-3 text-small">
                    <div class="flex justify-between gap-2">
                        <dt class="text-ink-muted">Metode</dt>
                        <dd class="font-semibold text-ink">Tunai (tetap)</dd>
                    </div>
                    <div class="mt-1 flex justify-between gap-2">
                        <dt class="text-ink-muted">Dicatat oleh</dt>
                        <dd class="font-semibold text-ink">{{ auth()->user()->nama }}</dd>
                    </div>
                </dl>

                <button type="submit" class="btn-primary w-full">
                    <x-icon name="check-circle" :size="18" /> Simpan Pembayaran
                </button>
                <p class="text-caption text-ink-muted">Sisa pembayaran diperbarui otomatis setelah disimpan.</p>
            </form>
        </div>
    @endif
</x-layouts.admin>
