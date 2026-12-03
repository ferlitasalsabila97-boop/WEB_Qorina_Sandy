<x-layouts.admin judul="Pengaturan Sistem"
    deskripsi="Atur parameter pendaftaran, kuota kelompok, biaya, rekening, dan kontak sekolah.">

    <form method="POST" action="{{ route('admin.pengaturan.simpan') }}" class="grid gap-4">
        @csrf

        {{-- Pendaftaran & Tahun Ajaran --}}
        <div class="card card-pad space-y-4">
            <h2 class="text-h4">Status & Periode Pendaftaran</h2>

            <div class="flex items-center gap-3 rounded-md border border-line p-3">
                <input type="checkbox" id="pendaftaran_dibuka" name="pendaftaran_dibuka" value="1"
                       @checked(old('pendaftaran_dibuka', $pengaturan['pendaftaran_dibuka']))
                       class="h-5 w-5 rounded border-line-strong text-primary-600 focus:ring-primary-600">
                <label for="pendaftaran_dibuka" class="cursor-pointer">
                    <span class="block font-semibold text-ink">Buka Pendaftaran Murid Baru</span>
                    <span class="block text-small text-ink-muted">Bila dicentang, pendaftaran murid baru dapat diakses oleh calon orang tua.</span>
                </label>
            </div>

            <div class="flex items-center gap-3 rounded-md border border-line p-3">
                <input type="checkbox" id="daftar_ulang_dibuka" name="daftar_ulang_dibuka" value="1"
                       @checked(old('daftar_ulang_dibuka', $pengaturan['daftar_ulang_dibuka']))
                       class="h-5 w-5 rounded border-line-strong text-primary-600 focus:ring-primary-600">
                <label for="daftar_ulang_dibuka" class="cursor-pointer">
                    <span class="block font-semibold text-ink">Buka Daftar Ulang</span>
                    <span class="block text-small text-ink-muted">Bila dicentang, orang tua murid yang memenuhi syarat dapat mengajukan daftar ulang untuk tahun ajaran target.</span>
                </label>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 desktop:grid-cols-4">
                <x-field name="tahun_ajaran_aktif" label="Tahun Ajaran Aktif" :value="old('tahun_ajaran_aktif', $pengaturan['tahun_ajaran_aktif'])" required />
                <x-field name="tahun_ajaran_daftar_ulang" label="Tahun Ajaran Daftar Ulang (Target)" :value="old('tahun_ajaran_daftar_ulang', $pengaturan['tahun_ajaran_daftar_ulang'])" required hint="Contoh: 2027/2028. Digunakan saat daftar ulang dibuka." />
                <x-field name="tanggal_buka" label="Tanggal Buka (Opsional)" type="date" :value="old('tanggal_buka', $pengaturan['tanggal_buka'])" />
                <x-field name="tanggal_tutup" label="Tanggal Tutup (Opsional)" type="date" :value="old('tanggal_tutup', $pengaturan['tanggal_tutup'])" />
            </div>
        </div>

        {{-- Kuota Kelompok --}}
        <div class="card card-pad space-y-4">
            <h2 class="text-h4">Kuota & Kelompok Usia</h2>

            <div class="grid gap-3 sm:grid-cols-3">
                @foreach ($kelompok as $k)
                    <div>
                        <label for="kuota_{{ $k->id_kelompok }}" class="field-label">Kuota {{ $k->nama }} (Siswa)</label>
                        <input id="kuota_{{ $k->id_kelompok }}" name="kuota[{{ $k->id_kelompok }}]" type="number" min="0"
                               value="{{ old('kuota.'.$k->id_kelompok, $k->kuota) }}" required class="input">
                        <p class="field-hint">{{ $k->rentang_usia }} · {{ $k->naungan }}</p>
                    </div>
                @endforeach
            </div>

            <x-field name="ambang_kuota_menipis" label="Ambang Sisa Kuota Menipis" type="number"
                     :value="old('ambang_kuota_menipis', $pengaturan['ambang_kuota_menipis'])"
                     hint="Sisa kuota pada atau di bawah angka ini akan memicu peringatan kuota menipis." required />
        </div>

        {{-- Biaya & Pembayaran --}}
        <div class="card card-pad space-y-4">
            <h2 class="text-h4">Biaya & Skema Pembayaran</h2>

            <div class="grid gap-3 sm:grid-cols-3">
                <x-field name="biaya_formulir" label="Biaya Formulir (Rp)" type="number"
                         :value="old('biaya_formulir', $pengaturan['biaya_formulir'])" required />
                <x-field name="biaya_uang_pangkal" label="Nominal Uang Pangkal (Rp)" type="number"
                         :value="old('biaya_uang_pangkal', $pengaturan['biaya_uang_pangkal'])" required />
                <x-field name="maks_cicilan" label="Maksimal Bulan Cicilan" type="number" min="1" max="12"
                         :value="old('maks_cicilan', $pengaturan['maks_cicilan'])" required />
            </div>
        </div>

        {{-- Rekening --}}
        <div class="card card-pad space-y-4">
            <h2 class="text-h4">Rekening Tujuan Transfer</h2>

            <div class="grid gap-3 sm:grid-cols-3">
                <x-field name="rekening_bank" label="Nama Bank" :value="old('rekening_bank', $pengaturan['rekening_bank'])" required />
                <x-field name="rekening_nomor" label="Nomor Rekening" :value="old('rekening_nomor', $pengaturan['rekening_nomor'])" required />
                <x-field name="rekening_nama" label="Nama Pemilik Rekening" :value="old('rekening_nama', $pengaturan['rekening_nama'])" required />
            </div>
        </div>

        {{-- Kontak Bantuan --}}
        <div class="card card-pad space-y-4">
            <h2 class="text-h4">Kontak Bantuan & Lokasi</h2>

            <div class="grid gap-3 sm:grid-cols-2">
                <x-field name="nomor_whatsapp" label="Nomor WhatsApp Admin (Awal 62)" :value="old('nomor_whatsapp', $pengaturan['nomor_whatsapp'])"
                         hint="Contoh: 6281200000000 (tanpa + atau 0 di depan)" required />
                <x-field name="jam_layanan" label="Jam Layanan Sekolah" :value="old('jam_layanan', $pengaturan['jam_layanan'])"
                         placeholder="Contoh: Senin–Jumat, 08.00–13.00 WITA" />
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <x-field name="telepon" label="Nomor Telepon Kantor" :value="old('telepon', $pengaturan['telepon'])" />
                <x-field name="email" label="Email Sekolah" type="email" :value="old('email', $pengaturan['email'])" />
                <x-field name="alamat" label="Alamat Yayasan" :value="old('alamat', $pengaturan['alamat'])" />
            </div>

            <div class="flex items-center gap-3 rounded-md border border-line p-3">
                <input type="checkbox" id="angket_aktif" name="angket_aktif" value="1"
                       @checked(old('angket_aktif', $pengaturan['angket_aktif']))
                       class="h-5 w-5 rounded border-line-strong text-primary-600 focus:ring-primary-600">
                <label for="angket_aktif" class="cursor-pointer">
                    <span class="block font-semibold text-ink">Aktifkan Angket Orang Tua</span>
                    <span class="block text-small text-ink-muted">Bila aktif, formulir langkah 4 berisi pertanyaan angket harapan orang tua.</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn-primary">
                <x-icon name="check-circle" :size="18" /> Simpan Perubahan Pengaturan
            </button>
        </div>
    </form>
</x-layouts.admin>
