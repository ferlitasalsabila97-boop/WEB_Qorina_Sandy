@props([
    'peran',
    'label',
    'data' => [],
    'agama' => [],
    'pendidikan' => [],
    'penghasilan' => [],
    'wajib' => false,
])

@php
    $nilai = fn (string $kunci, $bawaan = null) => old($peran.'.'.$kunci, $data[$kunci] ?? $bawaan);
    $isWajib = $wajib || in_array($peran, ['ayah', 'ibu'], true);
@endphp

<div class="card card-pad space-y-4">
    <div class="flex items-center justify-between gap-2">
        <h3 class="text-h4">{{ $label }}</h3>
        @if ($isWajib)
            <span class="badge-primary text-caption">Wajib</span>
        @else
            <span class="badge-neutral text-caption">Wajib saat dipilih</span>
        @endif
    </div>

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[nama]'" label="Nama lengkap"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('nama')" />
        <x-field :name="$peran.'[telepon]'" label="Nomor WhatsApp/telepon" type="tel" inputmode="tel"
                  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('telepon')" placeholder="0812xxxxxxxx" />
    </div>

    @if ($peran === 'wali')
        <x-field :name="$peran.'[hubungan]'" label="Hubungan dengan murid"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('hubungan')"
                 placeholder="Contoh: Kakek, Bibi. Isi '-' jika tidak diketahui." />
    @endif

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[tempat_lahir]'" label="Tempat lahir"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('tempat_lahir')" placeholder="Contoh: Samarinda. Isi '-' jika tidak diketahui." />
        <x-field :name="$peran.'[tanggal_lahir]'" label="Tanggal lahir" type="date"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('tanggal_lahir')" />
    </div>

    <x-field :name="$peran.'[alamat]'" label="Alamat" type="textarea"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('alamat')"
             placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan. Isi '-' jika tidak diketahui." />

    @if (in_array($peran, ['ayah', 'ibu'], true))
        @php
            $opsiHubunganMurid = $peran === 'ayah'
                ? ['Ayah Kandung', 'Ayah Tiri', 'Ayah Angkat/Asuh']
                : ['Ibu Kandung', 'Ibu Tiri', 'Ibu Angkat/Asuh'];
        @endphp
        <x-field :name="$peran.'[hubungan_murid]'" label="Hubungan Murid" type="select"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('hubungan_murid')">
            <option value="">Pilih</option>
            @foreach ($opsiHubunganMurid as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('hubungan_murid') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>
    @endif

    <div class="grid gap-4 tablet:grid-cols-3">
        <x-field :name="$peran.'[warga_negara]'" label="Warga negara"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('warga_negara', 'Indonesia')" />
        <x-field :name="$peran.'[agama]'" label="Agama" type="select"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('agama')">
            <option value="">Pilih agama</option>
            @foreach ($agama as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('agama') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>
        <x-field :name="$peran.'[pendidikan]'" label="Pendidikan terakhir" type="select"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('pendidikan')">
            <option value="">Pilih pendidikan</option>
            @foreach ($pendidikan as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('pendidikan') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>
    </div>

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[jurusan]'" label="Jurusan"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('jurusan')" placeholder="Isi '-' jika tidak ada." />
        <x-field :name="$peran.'[pekerjaan]'" label="Pekerjaan"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('pekerjaan')" placeholder="Contoh: Karyawan swasta. Isi '-' jika tidak ada." />
    </div>

    <div class="grid gap-4 tablet:grid-cols-3">
        @php
            $opsiStatusPekerjaan = $peran === 'ibu'
                ? ['PNS', 'TNI', 'Polri', 'Pegawai Swasta', 'Pensiun', 'Wiraswasta', 'IRT/Lainnya']
                : ['PNS', 'TNI', 'Polri', 'Pegawai Swasta', 'Pensiun', 'Wiraswasta'];
        @endphp
        <x-field :name="$peran.'[status_pekerjaan]'" label="Status pekerjaan" type="select"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('status_pekerjaan')">
            <option value="">Pilih status pekerjaan</option>
            @foreach ($opsiStatusPekerjaan as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('status_pekerjaan') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>
        <x-field :name="$peran.'[jabatan]'" label="Jabatan"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('jabatan')" placeholder="Isi '-' jika tidak ada." />
        <x-field :name="$peran.'[pangkat]'" label="Pangkat/golongan"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('pangkat')" placeholder="Isi '-' jika tidak ada." />
    </div>

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[instansi]'" label="Nama instansi"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('instansi')" placeholder="Isi '-' jika tidak ada." />
        <x-field :name="$peran.'[instansi_alamat]'" label="Alamat instansi"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('instansi_alamat')" placeholder="Isi '-' jika tidak ada." />
    </div>

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[penghasilan]'" label="Penghasilan per bulan" type="select"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('penghasilan')">
            <option value="">Pilih rentang</option>
            @foreach ($penghasilan as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('penghasilan') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>
        <x-field :name="$peran.'[tanggungan]'" label="Jumlah tanggungan" type="number" inputmode="numeric" :min="0" :step="1"  :required="$peran !== 'wali'" x-bind:required="{{ $peran === 'wali' ? 'peran === ' . chr(39) . 'wali' . chr(39) : 'true' }}" :value="$nilai('tanggungan')" />
    </div>

    <p class="text-caption text-ink-muted">
        Penghasilan dan tanggungan hanya dipakai untuk administrasi sekolah, tidak dipublikasikan.
    </p>
</div>
