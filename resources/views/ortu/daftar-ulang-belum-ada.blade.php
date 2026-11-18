<x-layouts.ortu judul="Daftar Ulang">
    <div class="card card-pad">
        <x-empty-state judul="Fitur Daftar Ulang Belum Tersedia" ikon="refresh"
                       pesan="Bapak/Ibu belum memiliki murid aktif yang terdaftar di sekolah pada tahun ajaran sebelumnya. Silakan lakukan Pendaftaran Baru jika anak baru pertama kali mendaftar.">
            <a href="{{ route('ortu.pendaftaran') }}" class="btn-primary mt-3">Menu Pendaftaran</a>
        </x-empty-state>
    </div>
</x-layouts.ortu>
