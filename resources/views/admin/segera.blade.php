<x-layouts.admin :judul="$judul" deskripsi="Modul ini sedang disiapkan dan akan segera tersedia.">
    <div class="card card-pad">
        <div class="flex items-start gap-4">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-pill bg-warning-50 text-warning-700">
                <x-icon name="settings" :size="24" />
            </span>
            <div>
                <h2 class="text-h4 text-ink">{{ $judul }} belum selesai dibangun</h2>
                <p class="mt-1 text-body text-ink-muted">
                    Halaman ini adalah penanda modul admin. Fungsinya akan ditambahkan pada tahap berikutnya sesuai urutan pengerjaan.
                </p>
                <a href="{{ route('admin.dashboard') }}" class="btn-secondary mt-4">
                    <x-icon name="arrow-left" :size="16" /> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-layouts.admin>
