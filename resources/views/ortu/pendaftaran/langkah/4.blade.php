@php
    $angket = $pendaftaran->angket ?? [];
    $nilai = fn (string $kunci) => old($kunci, $angket[$kunci] ?? null);
@endphp

<form method="POST" action="{{ route('ortu.pendaftaran.formulir.simpan', 4) }}" class="space-y-4">
    @csrf

    <section class="card card-pad space-y-4">
        <x-field name="sumber_informasi" label="Dari mana Bapak/Ibu mengetahui sekolah ini?" type="select" :value="$nilai('sumber_informasi')">
            <option value="">Pilih</option>
            @foreach (['Keluarga/teman', 'Media sosial', 'Spanduk/brosur', 'Tetangga', 'Alumni', 'Lainnya'] as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('sumber_informasi') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>

        <x-field name="kesan" label="Apa kesan Bapak/Ibu terhadap sekolah ini?" type="textarea" :value="$nilai('kesan')" />

        <x-field name="alasan_memilih" label="Mengapa memilih Qorina KB/RA Al-Jihad?" type="textarea" :value="$nilai('alasan_memilih')" />

        <x-field name="harapan" label="Apa harapan Bapak/Ibu terhadap putra-putri selama belajar di sini?" type="textarea" :value="$nilai('harapan')" />

        <x-field name="pendapat_biaya" label="Bagaimana pendapat Bapak/Ibu tentang biaya pendidikan?" type="textarea" :value="$nilai('pendapat_biaya')" />

        <x-field name="antar_jemput" label="Apakah anak membutuhkan antar-jemput?" type="select" :value="$nilai('antar_jemput')">
            <option value="">Pilih</option>
            @foreach (['Ya', 'Tidak', 'Belum tahu'] as $opsi)
                <option value="{{ $opsi }}" @selected($nilai('antar_jemput') === $opsi)>{{ $opsi }}</option>
            @endforeach
        </x-field>

        <x-field name="saran" label="Saran untuk sekolah" type="textarea" opsional :value="$nilai('saran')" />
    </section>

    @include('ortu.pendaftaran.partials.navigasi', ['langkah' => 4, 'bisaSimpan' => true])
</form>
