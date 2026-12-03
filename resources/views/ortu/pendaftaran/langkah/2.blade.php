@php
    $dataPeran = function (string $peran) use ($keluarga) {
        $baris = $keluarga->get($peran);

        if (! $baris) {
            return [];
        }

        return $baris->data ?? ['nama' => $baris->nama];
    };
    $peranTerpilih = old('peran', $keluarga->keys()->first() ?? 'ibu');
@endphp

<form method="POST" action="{{ route('ortu.pendaftaran.formulir.simpan', 2) }}" class="space-y-4"
      x-data="{ peran: '{{ $peranTerpilih }}' }">
    @csrf

    @if ($errors->any())
        <x-banner type="danger" judul="Mohon periksa kembali">
            Ada isian yang belum lengkap atau belum sesuai. Periksa kolom yang ditandai, lalu coba lanjutkan.
        </x-banner>
    @endif

    <section class="card card-pad">
        <fieldset>
            <legend class="field-label">Siapa yang mendaftarkan anak?</legend>
            <div class="flex flex-wrap gap-3">
                @foreach (['ayah' => 'Ayah', 'ibu' => 'Ibu', 'wali' => 'Wali'] as $nilaiOpsi => $label)
                    <label class="flex min-h-[48px] cursor-pointer items-center gap-2 rounded-md border px-4"
                           :class="peran === '{{ $nilaiOpsi }}' ? 'border-primary-600 bg-primary-50' : 'border-line-strong'">
                        <input type="radio" name="peran" value="{{ $nilaiOpsi }}" x-model="peran"
                               class="border-line-strong text-primary-600 focus:ring-primary-600">
                        <span class="text-body">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('peran')
                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
            @enderror
        </fieldset>
    </section>

    <x-form-keluarga peran="ayah" label="Data Ayah Kandung"
                     :data="$dataPeran('ayah')" :agama="$agama" :pendidikan="$pendidikan"
                     :penghasilan="$penghasilan" :wajib="true" />

    <x-form-keluarga peran="ibu" label="Data Ibu Kandung"
                     :data="$dataPeran('ibu')" :agama="$agama" :pendidikan="$pendidikan"
                     :penghasilan="$penghasilan" :wajib="true" />

    <div x-show="peran === 'wali'" x-cloak x-transition.opacity>
        <x-form-keluarga peran="wali" label="Data Wali"
                         :data="$dataPeran('wali')" :agama="$agama" :pendidikan="$pendidikan"
                         :penghasilan="$penghasilan" :wajib="true" />
    </div>

    <p class="text-small text-ink-muted">
        Data Ayah, Ibu, dan Wali (jika dipilih) wajib diisi. Untuk kolom teks yang tidak diketahui, isi dengan "-".
    </p>

    @include('ortu.pendaftaran.partials.navigasi', ['langkah' => 2, 'bisaSimpan' => true])
</form>
