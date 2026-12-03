<x-layouts.ortu judul="Daftar Ulang">
    <div class="card card-pad">
        <x-empty-state judul="Daftar Ulang Belum Tersedia" ikon="refresh"
                       pesan="Saat ini belum ada murid yang memenuhi syarat daftar ulang{{ isset($tahunAjaran) ? ' untuk tahun ajaran '.$tahunAjaran : '' }}. Daftar ulang diperuntukkan bagi murid yang sudah diterima pada tahun ajaran sebelumnya dan melanjutkan pendidikan pada tahun ajaran berikutnya.">
            <a href="{{ route('ortu.pendaftaran') }}" class="btn-primary mt-3">Menu Pendaftaran</a>
        </x-empty-state>
    </div>
</x-layouts.ortu>
