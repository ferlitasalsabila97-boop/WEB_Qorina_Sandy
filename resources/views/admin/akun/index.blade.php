<x-layouts.admin judul="Akun Admin"
    deskripsi="Kelola akun pengguna admin, staf, dan kepala sekolah. Semua akun admin memiliki hak akses yang sama.">

    <div class="grid gap-4 desktop:grid-cols-[1.5fr_1fr]">
        <div class="card">
            <div class="border-b border-line px-4 py-3">
                <h2 class="text-h4">Daftar Akun Admin</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Terakhir Masuk</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($akun as $a)
                            <tr>
                                <td class="font-medium text-ink">{{ $a->nama }}</td>
                                <td>{{ $a->jabatan_label ?? 'Admin' }}</td>
                                <td>{{ $a->email }}</td>
                                <td>
                                    @if ($a->is_active)
                                        <span class="badge-primary text-caption">Aktif</span>
                                    @else
                                        <span class="badge-neutral text-caption">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-small text-ink-muted">
                                    {{ $a->last_login_at?->translatedFormat('j M Y, H:i') ?? 'Belum pernah' }}
                                </td>
                                <td class="text-right">
                                    @if ($a->is(auth()->user()))
                                        <span class="text-caption text-ink-muted">Akun saya</span>
                                    @else
                                        <div class="flex justify-end gap-2">
                                            <form method="POST" action="{{ route('admin.akun.toggle', $a) }}">
                                                @csrf
                                                <button type="submit" class="btn-secondary btn-sm">
                                                    {{ $a->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-pad self-start">
            <h2 class="text-h4">Tambah Akun Admin Baru</h2>
            <p class="mt-1 text-small text-ink-muted">Semua akun admin memiliki hak akses yang sama. Setiap tindakan verifikasi dan pencatatan tercatat atas namanya.</p>

            <form method="POST" action="{{ route('admin.akun.store') }}" class="mt-4 space-y-3">
                @csrf
                <x-field name="nama" label="Nama Lengkap" :value="old('nama')" required />
                <x-field name="email" label="Alamat Email" type="email" :value="old('email')" required />
                <x-field name="jabatan_label" label="Label Jabatan" :value="old('jabatan_label')" placeholder="Kepala Sekolah / Staf / Guru Jaga" />
                <x-field name="password" label="Kata Sandi Awal" type="password" required hint="Minimal 8 karakter." />
                <x-field name="password_confirmation" label="Ulangi Kata Sandi" type="password" required />

                <button type="submit" class="btn-primary w-full">Tambah Akun</button>
            </form>

            <hr class="my-4 border-line">

            <details class="rounded-md border border-line p-3">
                <summary class="cursor-pointer text-small font-semibold text-ink">Atur ulang kata sandi akun lain</summary>
                <form method="POST" action="{{ route('admin.akun.reset-password', $akun->firstWhere('id_user', '!=', auth()->id())?->id_user ?? 0) }}"
                      class="mt-3 space-y-3" x-data="{ id: '' }" @submit="if(!id){ $event.preventDefault(); }" id="form-reset">
                    @csrf
                    <div>
                        <label for="reset_id" class="field-label">Pilih akun</label>
                        <select id="reset_id" name="user_id" class="input" x-model="id" required
                                onchange="this.form.action = '{{ url('admin/akun') }}/' + this.value + '/reset-password'">
                            <option value="">Pilih akun…</option>
                            @foreach ($akun as $a)
                                @continue($a->is(auth()->user()))
                                <option value="{{ $a->id_user }}">{{ $a->nama }} ({{ $a->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <x-field name="password" label="Kata Sandi Baru" type="password" required />
                    <x-field name="password_confirmation" label="Ulangi Kata Sandi Baru" type="password" required />
                    <button type="submit" class="btn-secondary w-full">Atur Ulang Kata Sandi</button>
                </form>
            </details>
        </div>
    </div>
</x-layouts.admin>
