@php $lengkap = $dokumen->count() >= count($daftarDokumen); @endphp

<div class="space-y-4">
    <div class="grid gap-3 tablet:grid-cols-2">
        @foreach ($daftarDokumen as $jenis)
            @php $berkas = $dokumen->get($jenis->value); @endphp
            <section class="card card-pad">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-h4">{{ $jenis->label() }}</h3>
                        <p class="mt-0.5 text-caption text-ink-muted">JPG, PNG, atau PDF · maks. 2 MB</p>
                    </div>
                    @if ($berkas)
                        <span class="badge-primary"><x-icon name="check-circle" :size="14" /> Berhasil</span>
                    @else
                        <span class="badge-neutral"><x-icon name="info" :size="14" /> Belum diunggah</span>
                    @endif
                </div>

                @if ($berkas)
                    <p class="mt-3 truncate rounded-md bg-canvas px-3 py-2 text-small text-ink-muted">
                        {{ basename($berkas->file_path) }}
                    </p>
                @endif

                <form method="POST" action="{{ route('ortu.pendaftaran.dokumen', $jenis->value) }}"
                      enctype="multipart/form-data" class="mt-3 space-y-2">
                    @csrf
                    <label for="dokumen-{{ $jenis->value }}" class="sr-only">{{ $jenis->label() }}</label>
                    <input id="dokumen-{{ $jenis->value }}" name="dokumen" type="file"
                           accept="image/*,application/pdf" required
                           class="block w-full text-small text-ink file:mr-3 file:rounded-md file:border-0 file:bg-primary-50 file:px-3 file:py-2 file:text-small file:font-semibold file:text-primary-700">
                    <button type="submit" class="btn-secondary btn-sm w-full">
                        <x-icon name="upload" :size="16" /> {{ $berkas ? 'Ganti Berkas' : 'Unggah Berkas' }}
                    </button>
                </form>
            </section>
        @endforeach
    </div>

    <div>
        <x-banner type="info">
            Meskipun pendaftaran dilakukan online, <strong>berkas fisik tetap wajib diserahkan</strong> langsung ke sekolah setelah pendaftaran diterima.
        </x-banner>
    </div>

    <form method="POST" action="{{ route('ortu.pendaftaran.formulir.simpan', 3) }}">
        @csrf
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <a href="{{ route('ortu.pendaftaran.formulir', ['langkah' => 2]) }}" class="btn-secondary order-2 sm:order-1">
                <x-icon name="arrow-left" :size="16" /> Kembali
            </a>
            <div class="order-1 sm:order-2">
                <button type="submit" class="btn-primary w-full sm:w-auto" @disabled(! $lengkap)>
                    Lanjut
                    <x-icon name="arrow-right" :size="18" />
                </button>
                @if (! $lengkap)
                    <p class="mt-1.5 text-caption text-ink-muted">Unggah keempat dokumen untuk melanjutkan.</p>
                @endif
            </div>
        </div>
    </form>
</div>
