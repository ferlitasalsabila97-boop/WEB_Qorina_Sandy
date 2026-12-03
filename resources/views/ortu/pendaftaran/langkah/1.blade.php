@php
    $siswa = $pendaftaran->siswa;
    $tambahan = $siswa->data_tambahan ?? [];
    $nilai = fn (string $kunci) => old($kunci, $tambahan[$kunci] ?? null);
@endphp

<form method="POST" action="{{ route('ortu.pendaftaran.formulir.simpan', 1) }}" class="space-y-4">
    @csrf

    <section class="card card-pad space-y-4">
        <h3 class="text-h4">Identitas Anak</h3>

        <x-field name="nama" label="Nama lengkap" required :value="$siswa->nama"
                 placeholder="Sesuai akta kelahiran" />

        <x-field name="nama_panggilan" label="Nama panggilan" required :value="$siswa->nama_panggilan"
                 placeholder="Nama sehari-hari. Isi '-' jika tidak ada." />

        <fieldset>
            <legend class="field-label">Jenis kelamin</legend>
            <div class="flex flex-wrap gap-4">
                @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $nilaiOpsi => $label)
                    <label class="flex min-h-[48px] items-center gap-2 rounded-md border border-line-strong px-4">
                        <input type="radio" name="jenis_kelamin" value="{{ $nilaiOpsi }}" required
                               @checked(old('jenis_kelamin', $siswa->jenis_kelamin) === $nilaiOpsi)
                               class="border-line-strong text-primary-600 focus:ring-primary-600">
                        <span class="text-body">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('jenis_kelamin')
                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
            @enderror
        </fieldset>

        <div class="grid gap-4 tablet:grid-cols-2">
            <x-field name="tempat_lahir" label="Tempat lahir" required :value="$siswa->tempat_lahir" placeholder="Contoh: Samarinda" />
            <x-field name="tanggal_lahir" label="Tanggal lahir" type="date" required
                     :value="$siswa->tanggal_lahir?->format('Y-m-d')" />
        </div>

        <x-field name="alamat" label="Alamat tempat tinggal" type="textarea" required :value="$siswa->alamat"
                 placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan" />

        <div class="grid gap-4 tablet:grid-cols-3">
            <x-field name="anak_ke" label="Anak ke-" type="number" inputmode="numeric" :min="1" :step="1" required :value="$nilai('anak_ke')" />
            <x-field name="dari_bersaudara" label="Dari ... bersaudara" type="number" inputmode="numeric" :min="0" :step="1" required :value="$nilai('dari_bersaudara')" />
            <x-field name="keadaan" label="Keadaan anak" type="select" required :value="$nilai('keadaan')">
                <option value="">Pilih</option>
                @foreach (['Lengkap', 'Yatim', 'Piatu', 'Yatim Piatu'] as $opsi)
                    <option value="{{ $opsi }}" @selected($nilai('keadaan') === $opsi)>{{ $opsi }}</option>
                @endforeach
            </x-field>
        </div>

        <div class="grid gap-4 tablet:grid-cols-2">
            <x-field name="warga_negara" label="Warga negara" opsional :value="$nilai('warga_negara') ?? 'Indonesia'" />
            <x-field name="agama" label="Agama" type="select" required :value="$nilai('agama')">
                <option value="">Pilih agama</option>
                @foreach ($agama as $opsi)
                    <option value="{{ $opsi }}" @selected($nilai('agama') === $opsi)>{{ $opsi }}</option>
                @endforeach
            </x-field>
        </div>

        <div class="grid gap-4 tablet:grid-cols-2">
            <x-field name="bahasa" label="Bahasa sehari-hari" opsional :value="$nilai('bahasa')" placeholder="Contoh: Indonesia" />
            <x-field name="golongan_darah" label="Golongan darah" type="select" required :value="$nilai('golongan_darah')">
                <option value="">Pilih golongan darah</option>
                @foreach ($golonganDarah as $opsi)
                    <option value="{{ $opsi }}" @selected($nilai('golongan_darah') === $opsi)>{{ $opsi }}</option>
                @endforeach
            </x-field>
        </div>

        <div class="grid gap-4 tablet:grid-cols-2">
            <x-field name="riwayat_penyakit" label="Riwayat penyakit" required :value="$nilai('riwayat_penyakit')"
                     placeholder="Contoh: Asma. Isi 'Tidak ada' jika tidak ada." />
            <x-field name="imunisasi" label="Imunisasi" required :value="$nilai('imunisasi')" placeholder="Contoh: Lengkap. Isi '-' jika tidak diketahui." />
        </div>

        <x-field name="tinggal_bersama" label="Tinggal bersama" type="select" required :value="$nilai('tinggal_bersama')">
            <option value="">Pilih</option>
            @foreach (['Ayah dan Ibu', 'Ayah', 'Ibu', 'Wali', 'Lainnya'] as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('tinggal_bersama') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>

        <div class="grid gap-4 tablet:grid-cols-2">
            <x-field name="asal_sekolah" label="Asal sekolah" opsional :value="$nilai('asal_sekolah')"
                     placeholder="Contoh: Belum sekolah / TK Pertiwi" />
            <x-field name="alamat_sekolah_asal" label="Alamat sekolah asal" opsional :value="$nilai('alamat_sekolah_asal')" />
        </div>
    </section>

    <section class="card card-pad space-y-4">
        <h3 class="text-h4">Kelompok Pendaftaran</h3>
        <x-field name="id_kelompok" label="Kelompok yang dipilih" type="select" required :value="$pendaftaran->id_kelompok">
            <option value="">Pilih kelompok</option>
            @foreach ($kelompok as $k)
                <option value="{{ $k->id_kelompok }}" @selected((string) old('id_kelompok', $pendaftaran->id_kelompok) === (string) $k->id_kelompok)>
                    {{ $k->nama }} · {{ $k->rentang_usia }}
                </option>
            @endforeach
        </x-field>

        <fieldset>
            <legend class="field-label">Apakah anak berkebutuhan khusus?</legend>
            <div class="flex flex-wrap gap-4">
                @foreach (['1' => 'Ya', '0' => 'Tidak'] as $nilaiOpsi => $label)
                    <label class="flex min-h-[48px] items-center gap-2 rounded-md border border-line-strong px-4">
                        <input type="radio" name="kebutuhan_khusus" value="{{ $nilaiOpsi }}" required
                               @checked((string) old('kebutuhan_khusus', $siswa->kebutuhan_khusus ? '1' : '0') === $nilaiOpsi)
                               class="border-line-strong text-primary-600 focus:ring-primary-600">
                        <span class="text-body">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            <p class="field-hint">Hanya untuk persiapan pendampingan di sekolah.</p>
            @error('kebutuhan_khusus')
                <p class="field-error"><x-icon name="alert" :size="16" /><span>{{ $message }}</span></p>
            @enderror
        </fieldset>
    </section>

    @include('ortu.pendaftaran.partials.navigasi', ['langkah' => 1, 'bisaSimpan' => true])
</form>
