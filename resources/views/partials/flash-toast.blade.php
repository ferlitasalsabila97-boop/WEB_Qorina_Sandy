@if (session('sukses') || session('galat') || session('info'))
    <div class="pointer-events-none fixed inset-x-0 bottom-4 z-50 flex justify-center px-4 sm:bottom-6">
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             x-transition
             @class([
                 'pointer-events-auto flex items-start gap-2.5 rounded-md border px-4 py-3 shadow-card',
                 'border-primary-600/30 bg-primary-50 text-primary-700' => session('sukses'),
                 'border-danger-600/30 bg-danger-50 text-danger-600' => session('galat'),
                 'border-line bg-surface text-ink' => session('info') && ! session('sukses') && ! session('galat'),
             ])>
            <x-icon :name="session('galat') ? 'alert' : (session('sukses') ? 'check-circle' : 'info')" :size="18" class="mt-0.5" />
            <p class="text-small font-medium">{{ session('sukses') ?? session('galat') ?? session('info') }}</p>
            <button type="button" class="ml-2 text-ink-muted hover:text-ink" @click="tampil = false">
                <span class="sr-only">Tutup notifikasi</span>
                <x-icon name="close" :size="16" />
            </button>
        </div>
    </div>
@endif
