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
@endphp

<div class="card card-pad space-y-4">
    <div class="flex items-center justify-between gap-2">
        <h3 class="text-h4">{{ $label }}</h3>
        @if (! $wajib)
            <span class="badge-neutral text-caption">Boleh dikosongkan</span>
        @else
            <span class="badge-primary text-caption">Wajib</span>
        @endif
    </div>

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[nama]'" label="Nama lengkap" :required="$wajib" :value="$nilai('nama')" />
        <x-field :name="$peran.'[telepon]'" label="Nomor WhatsApp/telepon" type="tel" inputmode="tel"
                 :required="$wajib" :value="$nilai('telepon')" placeholder="0812xxxxxxxx" />
    </div>

    @if ($peran === 'wali')
        <x-field :name="$peran.'[hubungan]'" label="Hubungan dengan murid" :value="$nilai('hubungan')"
                 placeholder="Contoh: Kakek, Bibi" />
    @endif

    <x-field :name="$peran.'[tempat_tanggal_lahir]'" label="Tempat dan tanggal lahir"
             :value="$nilai('tempat_tanggal_lahir')" placeholder="Contoh: Samarinda, 12 Mei 1990" />

    <x-field :name="$peran.'[alamat]'" label="Alamat" type="textarea" :value="$nilai('alamat')"
             placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan" />

    <div class="grid gap-4 tablet:grid-cols-3">
        <x-field :name="$peran.'[warga_negara]'" label="Warga negara" :value="$nilai('warga_negara', 'Indonesia')" />
        <x-field :name="$peran.'[agama]'" label="Agama" type="select" :value="$nilai('agama')">
            <option value="">Pilih agama</option>
            @foreach ($agama as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('agama') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>
        <x-field :name="$peran.'[pendidikan]'" label="Pendidikan terakhir" type="select" :value="$nilai('pendidikan')">
            <option value="">Pilih pendidikan</option>
            @foreach ($pendidikan as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('pendidikan') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>
    </div>

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[jurusan]'" label="Jurusan" opsional :value="$nilai('jurusan')" />
        <x-field :name="$peran.'[pekerjaan]'" label="Pekerjaan" :value="$nilai('pekerjaan')" placeholder="Contoh: Karyawan swasta" />
    </div>

    <div class="grid gap-4 tablet:grid-cols-3">
        <x-field :name="$peran.'[status_pekerjaan]'" label="Status pekerjaan" :value="$nilai('status_pekerjaan')" placeholder="Contoh: Tetap" />
        <x-field :name="$peran.'[jabatan]'" label="Jabatan" :value="$nilai('jabatan')" />
        <x-field :name="$peran.'[pangkat]'" label="Pangkat/golongan" opsional :value="$nilai('pangkat')" />
    </div>

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[instansi]'" label="Nama instansi" :value="$nilai('instansi')" />
        <x-field :name="$peran.'[instansi_alamat]'" label="Alamat instansi" :value="$nilai('instansi_alamat')" />
    </div>

    <div class="grid gap-4 tablet:grid-cols-2">
        <x-field :name="$peran.'[penghasilan]'" label="Penghasilan per bulan" type="select" opsional :value="$nilai('penghasilan')">
            <option value="">Pilih rentang</option>
            @foreach ($penghasilan as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('penghasilan') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>
        <x-field :name="$peran.'[tanggungan]'" label="Jumlah tanggungan" type="number" inputmode="numeric" opsional :value="$nilai('tanggungan')" />
    </div>

    <p class="text-caption text-ink-muted">
        Penghasilan dan tanggungan hanya dipakai untuk administrasi sekolah, tidak dipublikasikan.
    </p>
</div>
