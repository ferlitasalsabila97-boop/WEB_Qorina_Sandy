<x-layouts.admin judul="Profil Saya"
    deskripsi="Kelola data akun dan lihat riwayat aktivitas verifikasi Anda.">

    <div class="grid gap-4 desktop:grid-cols-[1.3fr_1fr]">
        <div class="grid gap-4">
            <section class="card card-pad">
                <h2 class="text-h4">Informasi Akun</h2>

                <form method="POST" action="{{ route('admin.profil.update') }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')

                    <x-field name="nama" label="Nama Lengkap" :value="old('nama', $user->nama)" required />
                    <x-field name="email" label="Alamat Email" type="email" :value="old('email', $user->email)" required />
                    <x-field name="jabatan_label" label="Label Jabatan" :value="old('jabatan_label', $user->jabatan_label)"
                             placeholder="Contoh: Kepala Sekolah, Staf, Guru Jaga" />

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">Simpan Profil</button>
                    </div>
                </form>
            </section>

            <section class="card card-pad">
                <h2 class="text-h4">Ganti Kata Sandi</h2>

                <form method="POST" action="{{ route('admin.profil.password') }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')

                    <x-field name="current_password" label="Kata Sandi Saat Ini" type="password" required autocomplete="current-password" />
                    <x-field name="password" label="Kata Sandi Baru" type="password" required autocomplete="new-password" hint="Minimal 8 karakter." />
                    <x-field name="password_confirmation" label="Ulangi Kata Sandi Baru" type="password" required autocomplete="new-password" />

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
                    </div>
                </form>
            </section>
        </div>

        <aside class="card self-start">
            <div class="border-b border-line px-4 py-3">
                <h2 class="text-h4">Riwayat Aktivitas Saya</h2>
            </div>

            @if ($riwayat->isEmpty())
                <p class="p-4 text-small text-ink-muted">Belum ada aktivitas tercatat.</p>
            @else
                <ul class="divide-y divide-line">
                    @foreach ($riwayat as $log)
                        <li class="px-4 py-3 text-small">
                            <p class="font-semibold text-ink">{{ str_replace('_', ' ', ucfirst($log->aksi)) }}</p>
                            <p class="mt-0.5 text-ink-muted">
                                {{ $log->objek ? $log->objek.' #'.$log->objek_id : 'Sistem' }}
                                @if ($log->keterangan)
                                    · {{ $log->keterangan }}
                                @endif
                            </p>
                            <p class="mt-1 text-caption text-ink-muted">{{ $log->created_at?->translatedFormat('j M Y, H:i') }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </aside>
    </div>
</x-layouts.admin>
