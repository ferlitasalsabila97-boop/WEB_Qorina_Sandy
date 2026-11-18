# design.md — Spesifikasi Desain UI/UX Lengkap

**Website PAUD Yayasan Qorina KB/RA Al-Jihad** (Tamu · Orang Tua/Wali · Admin)

Dokumen ini adalah satu-satunya acuan untuk membuat ulang seluruh UI/UX dari nol memakai alat desain berbasis AI (Gemini, Stitch, atau sejenisnya) maupun Figma. Isinya: aturan, sistem desain, navigasi, spesifikasi setiap halaman dan keadaannya, fitur per peran, alur, data contoh, rencana 2 hari, dan prompt siap pakai.

Label: `[TERBUKA]` = belum dijawab mitra (pakai teks pengganti bertanda kurung siku), `[ASUMSI]` = keputusan sementara yang boleh diubah.

---

## 0. Aturan Wajib untuk Pembuat Desain (manusia atau AI)

1. **Semua teks antarmuka berbahasa Indonesia**, sopan, menyapa pengguna dengan *Bapak/Ibu*. Kalimat pendek, tanpa istilah teknis.
2. **Istilah baku:** *Calon Murid* (sebelum diterima), *Murid* (setelah diterima), *Orang Tua/Wali*, *Info Pendaftaran*, *Status Pendaftaran*, *Biaya Formulir*, *Uang Pangkal*. **Dilarang:** santri, wali murid, PPDB, Lulus, Belum Lolos, seleksi administrasi, QRIS.
3. **Hanya 10 status baku** (bagian 4). Jangan membuat status baru.
4. **Metode pembayaran hanya Transfer dan Tunai.** Tidak ada QRIS, dompet digital, atau kartu.
5. **Satu tombol utama per layar.** Tombol lain sekunder atau teks.
6. **Status selalu ikon + teks**, tidak pernah warna saja.
7. **Mobile-first (360 px)**, lalu desktop (1440 px). Orang tua utamanya memakai HP, tetapi tablet dan komputer harus rapi.
8. **Data hanya fiktif.** Semua nama, angka, rekening, dan jadwal adalah contoh; fakta yang harus dari sekolah ditulis `[...]` (mis. `[nama bank]`, `[jam layanan]`).
9. **Jangan mengarang fakta sekolah** (sejarah, kurikulum, prestasi, kegiatan). Pakai teks pengganti bertanda kurung siku.
10. **Konsisten:** komponen, warna, huruf, jarak, dan posisi navigasi sama di semua layar.
11. Setiap layar penting wajib punya keadaan: normal, memuat, kosong, galat, sukses, dan dialog konfirmasi bila ada tindakan berisiko.
12. Tombol bantuan **Chat WhatsApp** (tautan luar) ada di seluruh alur pendaftaran dan pembayaran.

---

## 1. Ringkasan Produk

**Yayasan Qorina KB/RA Al-Jihad** (Samarinda) menyelenggarakan Kelompok Bermain (KB, usia 2–4 tahun, Dinas Pendidikan) dan Raudhatul Athfal (RA A usia 4–5 tahun, RA B usia 5–6 tahun, Kementerian Agama). Website ini menggantikan pendaftaran kertas dengan:

- **Website profil** (informasi, galeri kegiatan, info pendaftaran, kontak).
- **Pendaftaran online hybrid:** unggah online, **berkas fisik tetap diserahkan** ke sekolah.
- **Pembayaran:** Biaya Formulir Rp20.000 (di awal) dan Uang Pangkal (lunas atau cicilan maksimal 6 bulan) setelah diterima.
- **Panel admin:** verifikasi pembayaran dan data, data murid, kegiatan, konten website (CMS), pengaturan, dashboard, ekspor Excel.

**Tiga jenis pengguna:**

| Pengguna | Tujuan | Perangkat utama |
| --- | --- | --- |
| **Tamu** (belum login) | Mengenal sekolah, melihat info pendaftaran, memutuskan mendaftar | HP |
| **Orang Tua/Wali** (login) | Mendaftarkan anak, membayar, memantau status | HP (sebagian tablet/komputer) |
| **Admin** (kepala sekolah, staf, guru jaga; semua hak akses sama) | Memverifikasi, mencatat pembayaran, mengelola data dan konten | Desktop; mobile untuk catat pembayaran tunai |

Tujuan UX: orang tua dapat mendaftar dari awal sampai pembayaran **tanpa bantuan**, selalu tahu *statusnya* dan *langkah berikutnya*. Admin dapat bekerja cepat dan akurat.

Tone visual: hangat, bersih, ramah anak tetapi tidak kekanak-kanakan; banyak ruang kosong; foto kegiatan asli.

---

## 2. Perubahan Terbaru yang Wajib Dipatuhi

### 2.1 Navigasi berubah menurut status pengguna
- **Tamu (sebelum login):** menu atas: `Beranda`, `Profil`, `Program`, `Galeri Kegiatan`, `Info Pendaftaran`, `Kontak`, tombol `Masuk`, dan tombol utama `Daftar Sekarang`.
- **Orang Tua/Wali (sesudah login):** navigasi lebih terfokus dengan menu utama khusus **`Pendaftaran`**. Daftar menu rinci di bagian 5.

### 2.2 Menu `Pendaftaran` = alur 4 tahap (stepper makro)

| Tahap | Nama | Isi | Kapan aktif |
| --- | --- | --- | --- |
| 1 | **Bayar Biaya Formulir** | Info rekening (tombol Salin), nominal Rp20.000, unggah bukti transfer. Setelah dikirim, status: *Menunggu Verifikasi* | Selalu, sejak orang tua login |
| 2 | **Isi Formulir dan Dokumen** | Formulir online (5 langkah, lihat 7.3) dan unggah dokumen persyaratan | **Terbuka otomatis** setelah admin memverifikasi pembayaran biaya formulir |
| 3 | **Status dan Verifikasi** | Progres dan status dari admin (Menunggu Verifikasi, Perlu Perbaikan, Diterima, Tidak Diterima (Kuota Penuh)), pengingat berkas fisik wajib diserahkan | Setelah formulir dikirim |
| 4 | **Uang Pangkal** | Pilih skema Lunas atau Cicilan (maks. 6 bulan), sisa tagihan, jatuh tempo, unggah bukti cicilan | **Aktif hanya setelah status Diterima** |

Tahap yang belum aktif tampil **terkunci** (ikon gembok + keterangan syarat membukanya), bukan disembunyikan.

### 2.3 Penamaan agar tidak tertukar
- **Tahap 1–4** = stepper makro menu Pendaftaran.
- **Langkah 1–5** = sub-stepper formulir di dalam Tahap 2.
- Jika alat desain atau catatan lama menyebut "Langkah 1–4", baca sebagai Tahap 1–4.

### 2.4 Koreksi penulisan
Label kebutuhan khusus ditulis **"Apakah anak berkebutuhan khusus? Ya/Tidak"** (bukan "Berkumpulan Khusus"). Fungsinya menggantikan observasi fisik. Kalimat yang lebih lembut yang disarankan untuk pertanyaan: *Apakah anak memerlukan pendampingan khusus?* (Ya/Tidak).

### 2.5 Keputusan lain yang berlaku
- Formulir online: **angket wajib** (langkah 4), persetujuan **dua centang** (langkah 5), tanpa tanda tangan.
- **Biaya formulir tidak dikembalikan**; orang tua yang sudah bayar tapi belum mengisi formulir diingatkan saat kuota menipis (banner di website; admin menindaklanjuti manual lewat WhatsApp).
- Penerimaan hanya berdasar **kuota** (tidak ada seleksi). Bila kuota penuh: *Tidak Diterima (Kuota Penuh)*.
- Pembayaran tunai dicatat admin (guru jaga/kepala sekolah). Admin **wajib** mencocokkan bukti transfer dengan mutasi rekening sebelum memverifikasi/mengonfirmasi.
- Registrasi akun meminta **nomor WhatsApp**. Layar sukses menampilkan **nomor registrasi**.
- Halaman publik **Profil Yayasan dan Tim Guru** dan **CMS konten** termasuk lingkup.

---

## 3. Sistem Desain

### 3.1 Warna (token)

| Token | Hex | Pemakaian |
| --- | --- | --- |
| `primary-600` | `#2E7D32` | Tombol utama, tautan, menu aktif, status positif |
| `primary-700` | `#1B5E20` | Hover/tekan tombol utama |
| `primary-100` | `#D9ECDD` | Garis halus, latar ikon |
| `primary-50` | `#EAF6EC` | Latar kartu hijau, badge sukses |
| `warning-700` | `#B45309` | Teks/ikon status menunggu dan perhatian |
| `warning-50` | `#FEF3E2` | Latar badge dan banner menunggu |
| `error-600` | `#B3261E` | Galat nyata dan penolakan bukti |
| `error-50` | `#FDECEA` | Latar badge/banner galat |
| `neutral-status-text` | `#4B5563` | Teks status netral (Tidak Diterima) |
| `neutral-status-bg` | `#F3F4F6` | Latar status netral |
| `bg` | `#FAFAF7` | Latar halaman (krem putih) |
| `surface` | `#FFFFFF` | Kartu, panel, input |
| `border` | `#E7E5E0` | Garis kartu dan pemisah |
| `border-strong` | `#D9D7D1` | Garis input |
| `text` | `#1F2937` | Teks utama |
| `text-muted` | `#6B7280` | Teks sekunder |
| `text-disabled` | `#9CA3AF` | Teks nonaktif |
| `disabled-bg` | `#F0EFEA` | Latar kontrol nonaktif |
| `focus-ring` | `#2E7D32` 2 px + offset 2 px | Fokus papan ketik |

Aturan: kontras teks terhadap latar minimal 4,5:1 (periksa dengan alat kontras). Merah dipakai hanya untuk galat dan penolakan bukti. **Tidak Diterima (Kuota Penuh) memakai abu netral**, bukan merah.

Warna resmi yayasan belum ditanyakan `[TERBUKA]`; palet di atas adalah usulan dan dapat diganti dengan mengubah token `primary`.

### 3.2 Tipografi
- Judul: **Poppins** (600) atau Nunito; isi: **Nunito Sans** atau Inter. Cadangan: font sistem.
- Skala (desktop / mobile):

| Gaya | Desktop | Mobile | Berat |
| --- | --- | --- | --- |
| H1 | 36/44 | 28/36 | 600 |
| H2 | 28/36 | 24/32 | 600 |
| H3 | 22/30 | 20/28 | 600 |
| H4 | 18/26 | 18/26 | 600 |
| Body-lg | 18/28 | 17/26 | 400 |
| Body | 16/26 | 16/26 | 400 |
| Small | 14/22 | 14/22 | 400 |
| Caption | 12/18 | 12/18 | 400 (bukan informasi penting) |
| Tombol | 16/24 | 16/24 | 600 |

- Isi minimal 16 px. Lebar baris bacaan maksimal ±70 karakter. Angka rupiah ditulis `Rp20.000` (titik ribuan).

### 3.3 Jarak, bentuk, bayangan
- Kisi 4/8 px: 4, 8, 12, 16, 24, 32, 48, 64.
- Radius: kecil 8, sedang 12 (input, tombol), besar 16 (kartu), pil 999 (badge).
- Bayangan: `0 1px 2px rgba(0,0,0,.06)` dan `0 4px 12px rgba(0,0,0,.06)`. Hindari bayangan tebal.
- Wadah: publik maks 1200 px; area orang tua maks 960 px; admin penuh dengan sidebar 260 px.

### 3.4 Breakpoint
Mobile 360–599 · Tablet 600–1023 · Desktop ≥1024 (rancang di 1440). Satu kolom di mobile; 2–3 kolom di desktop.

### 3.5 Ikon dan gambar
- Satu pustaka ikon bergaya garis (mis. Lucide/Heroicons), tebal seragam, **selalu disertai teks**.
- Foto kegiatan asli; sementara pakai kotak bertulis `[Foto kegiatan]`. Ilustrasi hanya untuk keadaan kosong/galat, sederhana dan ramah.
- Izin publikasi foto anak diurus PAUD (tulis pengingat di layar admin kegiatan).

### 3.6 Komponen (spesifikasi)

| Komponen | Spesifikasi |
| --- | --- |
| **Tombol utama** | Latar `primary-600`, teks putih, tinggi 48 px, radius 12, lebar penuh di mobile; hover `primary-700`; nonaktif `disabled-bg` + teks `text-disabled`; keadaan memuat dengan spinner |
| **Tombol sekunder** | Garis `primary-600`, teks hijau, latar transparan, tinggi 48 px |
| **Tombol teks/tautan** | Teks hijau, garis bawah saat hover |
| **Tombol bahaya** (Hapus/Tolak) | Garis atau isi `error-600`, selalu dengan dialog konfirmasi |
| **Kolom isian** | Label di atas (14–16 px, tebal 600), tinggi 48 px, radius 12, garis `border-strong`, fokus cincin hijau; teks bantu di bawah; galat: garis merah + pesan + ikon; `(boleh dikosongkan)` untuk opsional |
| **Pilihan** | Radio/checkbox besar (≥24 px) dengan label dapat diklik; grup pilihan Ya/Tidak berupa tombol pil bila ≤3 opsi |
| **Dropdown** | Sama dengan kolom isian + panah; daftar panjang dapat dicari |
| **Pemilih tanggal** | Kolom dengan ikon kalender; mobile memakai pemilih bawaan |
| **Kotak unggah** | Area putus-putus, tombol `Ambil Foto` dan `Pilih File`, teks `JPG, PNG, atau PDF, maksimal 2 MB`; keadaan: kosong, memilih, mengunggah (bilah kemajuan), berhasil (pratinjau + `Ganti` `Hapus`), gagal (`Coba lagi`) |
| **Badge status** | Pil, ikon + teks, warna sesuai bagian 4 |
| **Stepper makro (Tahap 1–4)** | Horizontal (desktop) atau vertikal ringkas (mobile); keadaan: selesai (centang hijau), aktif (cincin hijau), menunggu (abu), terkunci (gembok) |
| **Sub-stepper formulir (Langkah 1–5)** | Indikator `Langkah n dari 5` + bilah kemajuan persen |
| **Kartu** | Latar putih, garis `border`, radius 16, padding 16–24 |
| **Banner** | Pita berikon dan teks: info (netral), peringatan (oranye), galat (merah), sukses (hijau); dapat ditutup bila bukan penting |
| **Tabel (admin)** | Header abu muda, baris 56 px, hover baris, kolom Status berupa badge, aksi di kanan, paginasi, pilihan filter di atas |
| **Tab** | Garis bawah hijau pada tab aktif |
| **Akordeon (FAQ)** | Judul dapat diklik, ikon panah, isi terbuka di bawah |
| **Dialog** | Judul, teks penjelasan, tombol utama dan sekunder; untuk tindakan berisiko, tombol bahaya |
| **Toast** | Kiri bawah/atas, hilang otomatis 4 detik; teks mis. `Perubahan berhasil disimpan` |
| **Keadaan kosong** | Ilustrasi sederhana, judul, kalimat penjelas, satu tombol aksi |
| **Pemuat** | Skeleton untuk daftar/kartu; spinner untuk tombol |
| **Breadcrumb** | Hanya di admin dan halaman bertingkat |
| **Bilah menu bawah (mobile orang tua)** | 4 ikon + label; item aktif hijau |
| **Sidebar admin** | Lebar 260 px, ikon + label, item aktif latar `primary-50` + teks hijau, gelembung jumlah untuk tugas |

### 3.7 Aksesibilitas
Kontras ≥4,5:1; area sentuh ≥44–48 px; semua kolom berlabel; fokus terlihat; urutan tab logis; teks alternatif foto; zoom 200% tetap rapi; status tidak hanya warna; bahasa sederhana.

### 3.8 Gerak
Minimal: transisi 150–200 ms pada hover, buka akordeon, dan dialog. Tanpa animasi dekoratif. Hormati pengaturan *kurangi gerak*.

---

## 4. Status Baku, Badge, dan Teks

| Status | Ikon | Warna | Teks untuk orang tua | Tombol berikutnya |
| --- | --- | --- | --- | --- |
| **Menunggu Pembayaran Formulir** | dompet | warning | Silakan bayar biaya formulir Rp20.000 untuk mulai mengisi pendaftaran. | Bayar Biaya Formulir |
| **Menunggu Verifikasi** (bukti formulir) | jam | warning | Pembayaran Anda sedang kami periksa. [perkiraan sampai 24 jam di hari kerja, belum final] | Lihat Bukti Saya |
| **Terverifikasi** | centang | primary | Pembayaran diterima. Silakan isi formulir pendaftaran. | Isi Formulir |
| **Ditolak** (bukti) | tanda seru | error | Bukti pembayaran belum sesuai. Mohon unggah ulang bukti yang jelas. + catatan admin | Unggah Ulang Bukti |
| **Menunggu Verifikasi** (data pendaftaran) | jam | warning | Data pendaftaran sedang diperiksa oleh sekolah. | (tidak ada) |
| **Perlu Perbaikan** | pensil | kuning/warning | Ada data yang perlu diperbaiki. Lihat catatan dari sekolah (per bagian formulir). | Perbaiki Data |
| **Diterima** | centang | primary | Selamat, putra/putri Bapak/Ibu diterima di kelompok [KB]. Langkah berikutnya: serahkan berkas fisik dan pilih pembayaran uang pangkal. | Pilih Pembayaran |
| **Tidak Diterima (Kuota Penuh)** | info | **abu netral** | Mohon maaf, kuota kelompok ini sudah penuh. Silakan hubungi sekolah untuk informasi lebih lanjut. | Hubungi Sekolah |
| **Belum Bayar** (uang pangkal) | jam | warning | Tagihan uang pangkal belum dibayar. | Unggah Bukti Pembayaran |
| **Menunggu Konfirmasi Admin** | jam | warning | Bukti pembayaran Anda sedang kami cocokkan. | (tidak ada) |
| **Cicilan Berjalan** | koin | primary muda | Pembayaran berjalan. Sisa: Rp[nominal]. | Unggah Bukti Berikutnya |
| **Lunas** | centang | primary | Pembayaran lunas. Terima kasih. | Lihat Riwayat |
| **Ditolak** (uang pangkal) | tanda seru | error | Bukti pembayaran belum cocok. Mohon hubungi sekolah atau unggah ulang. | Unggah Ulang |

Status tambahan non-pembayaran: berkas fisik **Belum Diserahkan / Sudah Diserahkan** (badge netral/hijau).
Hitungan status baku (10): Menunggu Verifikasi, Terverifikasi, Ditolak, Perlu Perbaikan, Diterima, Tidak Diterima (Kuota Penuh), Belum Bayar, Menunggu Konfirmasi Admin, Cicilan Berjalan, Lunas. (Menunggu Pembayaran Formulir hanya status awal alur Tahap 1.)

Gaya bahasa: sopan dan hangat, kalimat pendek, sebutkan *apa yang terjadi* dan *apa yang perlu dilakukan*; galat tidak menyalahkan pengguna (mis. *Ukuran foto terlalu besar. Kami kecilkan otomatis, silakan coba lagi*).

---

## 5. Navigasi dan Arsitektur Informasi

### 5.1 Tamu (sebelum login)

| Perangkat | Pola |
| --- | --- |
| Desktop | Bilah atas: logo kiri; menu `Beranda` `Profil` `Program` `Galeri Kegiatan` `Info Pendaftaran` `Kontak`; kanan: `Masuk` (sekunder) dan `Daftar Sekarang` (utama). Menu aktif bergaris bawah hijau |
| Mobile | Logo kiri; tombol `Daftar` terlihat; ikon hamburger membuka panel penuh berisi 6 menu + `Masuk` + `Daftar Sekarang` + tautan `FAQ` |
| Footer (semua) | Logo, alamat singkat, tautan menu, WhatsApp, jam layanan, hak cipta |

### 5.2 Orang Tua/Wali (sesudah login) `[ASUMSI: daftar menu rinci]`

| Perangkat | Menu |
| --- | --- |
| Desktop | Logo; `Beranda Saya` · **`Pendaftaran`** (disorot) · `Pembayaran` · `Informasi ▾` (Profil, Program, Galeri Kegiatan, Info Pendaftaran, Kontak, FAQ) · menu pengguna `[Nama] ▾` (Akun dan Bantuan, Keluar) |
| Mobile | Atas: logo + ikon bantuan WhatsApp. **Bilah bawah 4 item:** `Beranda` · `Pendaftaran` · `Pembayaran` · `Akun`. Halaman informasi dibuka dari kartu di Beranda Saya atau menu `Akun` |

Aturan: maksimal 5 item menu utama; label kata biasa; ikon selalu berlabel; item aktif jelas; tombol **Kembali** pada alur bertahap; `Simpan dan lanjutkan nanti` pada formulir.

### 5.3 Admin

Sidebar kiri (260 px): `Dashboard` · `Pendaftaran` (submenu: Verifikasi Pembayaran Formulir, Verifikasi Data, Belum Melengkapi Formulir, Daftar Pendaftaran) · `Pembayaran` · `Data Siswa` · `Daftar Ulang` · `Kegiatan dan Galeri` · `Konten Website` · `Analisis Data` · `Rekapitulasi` · `Pengaturan` · `Akun Admin`. Gelembung angka merah kecil pada menu yang butuh tindakan. Bilah atas: judul halaman, kolom cari, menu pengguna `[Nama Admin]` (Profil, Keluar). Tablet: sidebar menciut menjadi ikon. Login admin memakai halaman Masuk yang sama; setelah login diarahkan ke Dashboard sesuai peran.

### 5.4 Peta situs dan rute

| Area | Halaman (rute usulan) |
| --- | --- |
| Publik | `/` Beranda · `/profil` Profil Yayasan dan Tim Guru · `/program` Program (+ `/program/{kb|ra-a|ra-b}`) · `/galeri` Galeri (+ `/galeri/{id}`) · `/info-pendaftaran` · `/kontak` · `/faq` · `/masuk` Masuk dan Daftar · `/lupa-kata-sandi` (4 layar) |
| Orang tua | `/beranda-saya` · `/pendaftaran` (Tahap 1–4) · `/pendaftaran/bayar-formulir` · `/pendaftaran/formulir` (Langkah 1–5) · `/pendaftaran/terkirim` · `/pendaftaran/status` · `/pendaftaran/uang-pangkal` · `/pembayaran` (ringkasan dan riwayat) · `/daftar-ulang` · `/akun` |
| Admin | `/admin` Dashboard · `/admin/pembayaran-formulir` · `/admin/pendaftaran` · `/admin/pendaftaran/{id}` · `/admin/belum-melengkapi` · `/admin/pembayaran` · `/admin/pembayaran/tunai` · `/admin/siswa` · `/admin/daftar-ulang` · `/admin/kegiatan` · `/admin/konten` · `/admin/pengaturan` · `/admin/analisis` · `/admin/rekapitulasi` · `/admin/akun` · `/admin/profil` |
| Sistem | 404 · Gagal memuat · Sesi berakhir · Pendaftaran ditutup |

---

## 6. Halaman Publik dan Autentikasi

Format tiap halaman: **Tujuan · Susunan (atas ke bawah) · Keadaan · Aksi dan tautan**. Semua teks bertanda `[...]` diisi sekolah.

### 6.1 Beranda (`/`)
- **Tujuan:** kesan pertama, mendorong mendaftar.
- **Susunan:**
  1. Navigasi tamu (5.1).
  2. **Banner status pendaftaran** (tampil bila perlu): *Pendaftaran tahun ajaran [2026/2027] dibuka* (hijau) / *Kuota [RA A] tinggal [n]* (oranye) / *Pendaftaran ditutup* (abu).
  3. **Hero:** label `KB & RA` + `[status akreditasi]`; judul *Tumbuh Kembang Ceria Bersama Qorina KB/RA Al-Jihad*; subjudul `[1–2 kalimat dari sekolah]`; tombol utama `Daftar Sekarang`, sekunder `Lihat Program`; foto `[Foto kegiatan anak]` (desktop di kanan, mobile di bawah teks).
  4. **Kelompok Usia:** 3 kartu: KB (2–4 tahun · Dinas Pendidikan), RA A (4–5 tahun · Kementerian Agama), RA B (5–6 tahun · Kementerian Agama); masing-masing menampilkan **sisa kuota** (bilah kemajuan dan badge `Kuota menipis`/`Penuh` bila perlu) dan tautan `Lihat program`.
  5. **Sambutan Kepala Sekolah:** foto, nama `[nama]`, teks `[sambutan]` (dikelola CMS).
  6. **Alur Pendaftaran:** 4 tahap bernomor (Bayar Biaya Formulir → Isi Formulir dan Dokumen → Status dan Verifikasi → Uang Pangkal) dengan satu kalimat tiap tahap; tombol `Lihat detail` ke Info Pendaftaran.
  7. **Program Unggulan:** 3–4 kartu ikon dan judul `[program unggulan]` (CMS).
  8. **Galeri cuplikan:** 3–6 foto, tombol `Lihat semua`.
  9. **Pengumuman** terbaru (CMS), bila ada.
  10. **Naungan dan legalitas:** `[keterangan]`.
  11. **CTA penutup:** `Siap mendaftarkan putra-putri Bapak/Ibu?` + `Daftar Sekarang` + `Chat WhatsApp`.
  12. Footer.
- **Keadaan:** pendaftaran dibuka / menipis / ditutup (tombol Daftar nonaktif + tautan `Hubungi Sekolah`); galeri atau pengumuman kosong disembunyikan.
- **Mobile:** satu kolom; hero teks di atas foto; kartu kelompok bertumpuk; tombol Daftar terlihat tanpa menggulir.
- **Aksi:** `Daftar Sekarang` → `/masuk` (tab Daftar) bila belum login, `/pendaftaran` bila sudah.

### 6.2 Profil Yayasan dan Tim Guru (`/profil`)
- **Susunan:** judul; **Sejarah Yayasan** `[teks]`; **Visi dan Misi** (dua kartu); **Legalitas dan Naungan** `[keterangan]`; **Tim Pendidik:** kisi (desktop 4 kolom) atau geser horizontal (mobile) berisi kartu guru (foto bulat, nama `[nama]`, jabatan `[jabatan]`); **CTA** `Daftar Sekarang`.
- **Keadaan:** tim guru kosong → teks `[Tim pendidik segera ditampilkan]`; foto belum ada → inisial nama.
- **Catatan:** nama dan foto guru memerlukan izin guru `[TERBUKA]`. Konten dikelola lewat CMS.

### 6.3 Program (`/program`)
- **Susunan:** judul dan pengantar; **tiga kartu besar** KB, RA A, RA B (usia, naungan, ringkasan, sisa kuota, tombol `Lihat detail`); **Kurikulum** `[keterangan]`; **Jadwal Harian** (garis waktu dengan jam `[jam]` dan kegiatan `[kegiatan]`); **Pembiasaan/Nilai** `[keterangan]`; CTA `Daftar Sekarang`.
- **Detail Program (`/program/{kelompok}`) `[TERBUKA: dipakai atau tidak]`:** kepala (nama kelompok, usia, naungan), tentang program, jadwal harian, kegiatan unggulan (kartu), sisa kuota, biaya ringkas, tombol `Daftar Sekarang`.

### 6.4 Galeri Kegiatan (`/galeri`) dan Detail (`/galeri/{id}`)
- **Galeri:** judul; chip kategori `Semua · Belajar · Bermain · Seni` `[ASUMSI]`; kisi kartu (foto utama, judul, tanggal, ikon video bila ada); tombol `Muat lebih banyak`.
- **Keadaan:** memuat (skeleton), kosong (*Belum ada kegiatan*), gagal memuat.
- **Detail:** tautan `← Galeri Kegiatan`; foto besar atau pemutar video (video dimuat saat diketuk); judul, tanggal, deskripsi; kisi foto lain; pemirsa layar penuh dengan geser/berikutnya/tutup; bagian `Kegiatan Lainnya` (3 kartu).

### 6.5 Info Pendaftaran (`/info-pendaftaran`)
- **Susunan:**
  1. Banner status pendaftaran (dibuka/menipis/ditutup).
  2. **Jadwal Penerimaan:** `[tanggal buka–tutup]`.
  3. **Sisa Kuota:** 3 baris KB/RA A/RA B (terisi n dari n, badge).
  4. **Biaya:** kartu *Biaya Formulir Rp20.000* (catatan: *tidak dapat dikembalikan*) dan *Uang Pangkal Rp [nominal]* (lunas atau cicilan maksimal 6 bulan; jadwal disepakati bersama sekolah).
  5. **Persyaratan Dokumen (unggah online):** Akta Kelahiran, Kartu Keluarga, KTP Orang Tua/Wali, Pas Foto 3x4.
  6. **Berkas Fisik yang Diserahkan ke Sekolah** (dengan ikon peringatan): fotokopi akta kelahiran `[2 lembar]`, fotokopi KK `[2 lembar]`, fotokopi KTP orang tua `[2 lembar]`, pas foto 3x4 `[3 lembar]`.
  7. **Alur 4 Tahap** (stepper visual dengan penjelasan singkat tiap tahap).
  8. **FAQ ringkas** (3–4 pertanyaan) + tautan `Lihat semua FAQ`.
  9. CTA `Daftar Sekarang` dan `Chat WhatsApp`.
- **Keadaan:** pendaftaran ditutup → tombol Daftar nonaktif.

### 6.6 Kontak dan Lokasi (`/kontak`)
- **Susunan:** judul; kartu **Alamat** `[alamat]`; **Peta** `[peta]`; **WhatsApp Admin** (tombol `Chat WhatsApp`); **Telepon** `[nomor]`; **Email** `[email]`; **Jam Layanan** `[jam]`; footer. Tidak ada formulir pesan (di luar lingkup).

### 6.7 FAQ (`/faq`)
- **Susunan:** judul; kolom cari; chip kategori `Pendaftaran · Pembayaran · Berkas · Setelah Diterima`; akordeon pertanyaan dengan jawaban `[jawaban dari sekolah]`; kartu `Belum menemukan jawabannya?` + `Chat WhatsApp`.
- **Pertanyaan contoh:** Berkas fisik apa yang harus diserahkan? · Bagaimana cara membayar biaya formulir? · Berapa lama verifikasi? · Apakah biaya formulir dikembalikan? · Bagaimana cara membayar uang pangkal? · Bagaimana jika bukti pembayaran ditolak?
- **Keadaan:** hasil cari kosong (*Pertanyaan tidak ditemukan*).

### 6.8 Masuk dan Daftar Akun (`/masuk`)
- **Susunan:** logo; tab `Masuk` | `Daftar Akun`.
  - **Masuk:** Email, Kata sandi (tampilkan/sembunyikan), `Ingat saya`, tautan `Lupa kata sandi?`, tombol utama `Masuk`.
  - **Daftar Akun:** Nama lengkap, **Nomor WhatsApp**, Email, Kata sandi (min. 8 karakter; indikator kekuatan), Ulangi kata sandi, tombol utama `Buat Akun`; teks `Sudah punya akun? Masuk`.
- **Keadaan:** galat per kolom (email sudah dipakai, kata sandi tidak cocok, nomor tidak valid); gagal masuk (*Email atau kata sandi belum sesuai*); memuat.
- **Aksi:** berhasil daftar/masuk → `/beranda-saya` (orang tua) atau `/admin` (admin). Bila pengguna datang dari tombol Daftar, setelah login kembali ke tujuan semula.

### 6.9 Lupa Kata Sandi (4 layar) `[TERBUKA: mekanisme email atau reset oleh admin]`
1. **Lupa Kata Sandi:** penjelasan, kolom email, `Kirim Tautan Atur Ulang`, `Kembali ke Masuk`, tautan `Atau hubungi admin lewat WhatsApp`.
2. **Cek Email Anda:** email yang dimasukkan, tips *periksa folder spam*, `Kirim Ulang` dengan hitung mundur.
3. **Atur Kata Sandi Baru:** dua kolom sandi, petunjuk kekuatan, `Simpan Kata Sandi`.
4. **Berhasil:** `Kata Sandi Berhasil Diubah` + `Masuk`. Keadaan tambahan: *Tautan sudah kedaluwarsa* + `Minta Tautan Baru`.

### 6.10 Halaman Sistem
- **404:** ilustrasi sederhana, *Halaman yang Bapak/Ibu cari tidak ditemukan*, `Kembali ke Beranda`.
- **Gagal Memuat:** *Terjadi kendala saat memuat halaman. Silakan coba lagi.*, `Coba Lagi`, tautan WhatsApp.
- **Sesi Berakhir:** *Sesi Anda telah berakhir. Data formulir yang sudah diisi tetap tersimpan.*, `Masuk Kembali` (kembali ke halaman semula).
- **Pendaftaran Ditutup:** *Pendaftaran tahun ajaran [2026/2027] belum dibuka / sudah ditutup. Silakan hubungi sekolah untuk informasi lebih lanjut.*, `Hubungi Sekolah`, `Lihat Info Pendaftaran`. Juga sebagai banner di Beranda dan Info Pendaftaran dengan tombol Daftar nonaktif.

---

## 7. Area Orang Tua/Wali

### 7.1 Beranda Saya (`/beranda-saya`)
- **Tujuan:** menjawab dalam 5 detik: *sudah sampai mana* dan *apa langkah berikutnya*.
- **Susunan:**
  1. Navigasi orang tua (5.2).
  2. Sapaan *Halo, Bapak/Ibu [Nama]*.
  3. **Banner pengingat kuota menipis** (oranye) untuk yang sudah membayar biaya formulir tetapi belum mengirim formulir: *Kuota [KB] tinggal [n]. Segera lengkapi formulir Anda.* (batas menipis `[TERBUKA]`).
  4. **Kartu Status Utama** (besar): badge, judul, penjelasan, **satu tombol** `Langkah Berikutnya` sesuai tabel varian di bawah.
  5. **Stepper makro Tahap 1–4** ringkas dengan keadaan selesai/aktif/terkunci.
  6. **Pengumuman sekolah** (CMS) bila ada.
  7. **Pintasan:** `Info Pendaftaran`, `Galeri Kegiatan`, `Bantuan`.
  8. **Kartu Daftar Ulang** (hanya pada periode daftar ulang untuk orang tua dengan murid aktif).
  9. Tombol `Butuh bantuan? Chat WhatsApp`.
- **Varian Kartu Status Utama** (satu desain, enam tampilan):

| Kondisi | Badge | Isi | Tombol |
| --- | --- | --- | --- |
| Belum bayar formulir | Menunggu Pembayaran Formulir | Teks status bagian 4; Tahap 2–4 terkunci | Bayar Biaya Formulir |
| Bukti formulir diperiksa | Menunggu Verifikasi | Tahap 2 terkunci, tombol nonaktif `Isi Formulir` | Lihat Bukti Saya |
| Bukti formulir ditolak | Ditolak | Catatan admin | Unggah Ulang Bukti |
| Formulir terbuka / sedang diisi | Terverifikasi | Progres `Langkah n dari 5`, draf tersimpan | Isi Formulir / Lanjutkan Mengisi |
| Data diperiksa / perbaikan | Menunggu Verifikasi / Perlu Perbaikan | Daftar catatan | Perbaiki Data |
| Diterima / pembayaran | Diterima, Belum Bayar, Cicilan Berjalan, Lunas | Sisa tagihan | Pilih Pembayaran / Unggah Bukti |
| Tidak diterima | Tidak Diterima (Kuota Penuh) | Teks empatik | Hubungi Sekolah |

- **Mobile:** satu kolom; bilah bawah 4 item.

### 7.2 Menu Pendaftaran (`/pendaftaran`)
- **Susunan:** judul `Pendaftaran`; **stepper makro Tahap 1–4** di atas (horizontal di desktop, vertikal ringkas di mobile); konten tahap aktif di bawah; tahap yang terkunci diketuk menampilkan penjelasan *Terbuka setelah [syarat]*.
- Stepper menyimpan keadaan: selesai (centang), aktif, menunggu, terkunci (gembok).

#### 7.2.1 Tahap 1 — Bayar Biaya Formulir
- **Susunan:** kartu **Nominal** `Biaya formulir Rp20.000` + catatan *Biaya formulir tidak dapat dikembalikan*; kartu **Transfer ke**: `Bank [nama bank]`, nomor rekening dengan tombol **Salin** (setelah disalin: `Tersalin`), `a.n. [nama rekening]`; **Kotak Unggah Bukti** (Ambil Foto/Pilih File); tombol utama `Kirim Bukti Bayar`; tautan `Butuh bantuan? Chat WhatsApp`. Bila kuota menipis: banner oranye.
- **Keadaan:** kosong · berkas dipilih (pratinjau) · mengunggah (bilah kemajuan) · gagal (`Coba lagi`) · **terkirim: status Menunggu Verifikasi** (kartu ringkas + tautan `Lihat Bukti`, tombol utama nonaktif) · **Terverifikasi** (otomatis berpindah ke Tahap 2) · **Ditolak** (kartu merah lembut + catatan admin + `Unggah Ulang Bukti`).

#### 7.2.2 Tahap 2 — Isi Formulir dan Dokumen (5 langkah)
**Terkunci** bila biaya formulir belum Terverifikasi (gembok + *Terbuka setelah pembayaran biaya formulir diverifikasi*). Komponen bersama: indikator `Langkah n dari 5` + bilah kemajuan; tombol `Kembali`, `Lanjut`; tautan `Simpan dan lanjutkan nanti`; **draf tersimpan otomatis** (teks kecil `Tersimpan [jam]`); dialog saat keluar dengan data belum disimpan.

**Langkah 1 — Data Calon Murid**
Nama lengkap · Nama panggilan *(boleh kosong)* · Jenis kelamin (Laki-laki/Perempuan) · Tempat lahir · Tanggal lahir · Alamat · Anak ke-berapa dari berapa bersaudara · Keadaan murid (Orang tua lengkap / Yatim / Piatu / Yatim piatu) · Warga negara · Agama · Bahasa sehari-hari · Golongan darah · Riwayat penyakit *(boleh kosong)* · Imunisasi · Tinggal bersama (Ayah dan Ibu / Ayah / Ibu / Wali / Lainnya) · Asal sekolah dan alamat sekolah asal *(boleh kosong)* · **Kelompok yang dipilih** (KB / RA A / RA B; saran otomatis berdasar usia `[ASUMSI]`) · **Apakah anak berkebutuhan khusus? (Ya / Tidak)** dengan teks bantu *Hanya untuk persiapan pendampingan di sekolah.*

**Langkah 2 — Data Orang Tua/Wali**
Pertanyaan teratas: **Siapa yang mendaftarkan anak?** (Ayah / Ibu / Wali).
- Bila **Ayah** atau **Ibu**: tampilkan kartu *Data Ayah Kandung* dan *Data Ibu Kandung*; sembunyikan *Data Wali*.
- Bila **Wali**: tampilkan *Data Wali* (**wajib**) lebih dulu; *Data Ayah* dan *Data Ibu* tetap ada tetapi **tidak wajib**, masing-masing dengan pilihan `Tidak ada / Meninggal / Tidak diketahui` yang menutup kolomnya `[TERBUKA: konfirmasi PAUD]`.
- Isi tiap kartu (Ayah/Ibu/Wali): Nama · Tempat dan tanggal lahir · Alamat (tombol `Samakan alamat dengan calon murid`) · **Nomor WhatsApp/telepon** · Hubungan dengan murid (khusus wali) · Warga negara · Agama · Pendidikan terakhir · Jurusan *(boleh kosong)* · Pekerjaan · Status pekerjaan · Jabatan · Pangkat/golongan *(boleh kosong)* · Nama dan alamat instansi · Penghasilan per bulan (pilih rentang; wajib atau tidak `[TERBUKA]`) · Jumlah tanggungan.
- Kartu dapat dilipat/dibuka; indikator kelengkapan per kartu.

**Langkah 3 — Dokumen**
Empat kartu dokumen: **Akta Kelahiran**, **Kartu Keluarga (KK)**, **KTP Orang Tua/Wali**, **Pas Foto Siswa 3x4**. Tiap kartu: judul, status (`Belum diunggah` / `Berhasil`), kotak unggah (Ambil Foto, Pilih File), pratinjau + `Ganti` `Hapus`, tautan `Lihat contoh foto yang benar`. Format JPG/PNG/PDF maks. 2 MB; foto dikompres otomatis. Catatan bertanda ikon: *Berkas fisik tetap diserahkan ke sekolah.* Keadaan: mengunggah, gagal, ukuran/format salah.

**Langkah 4 — Angket (wajib)**
Kuesioner 10 pertanyaan sesuai formulir sekolah halaman 5 `[isi persis dari sekolah]`: topik sumber informasi sekolah, kesan terhadap sekolah, alasan memilih sekolah, harapan terhadap anak, pendapat tentang biaya, kebutuhan antar-jemput, saran, dan lainnya. Satu pertanyaan per kartu atau daftar ringkas; pilihan ganda sebanyak mungkin, teks bebas hanya untuk saran. Menampilkan *perkiraan waktu pengisian*. Draf tersimpan.

**Langkah 5 — Tinjau dan Kirim**
Kartu ringkasan dengan `Ubah` per bagian (Data Calon Murid, Data Orang Tua/Wali, Dokumen, Angket). **Dua centang wajib (terpisah):**
1. *Saya menyatakan bahwa seluruh data dan dokumen yang saya berikan adalah benar dan sesuai aslinya. Apabila di kemudian hari terdapat ketidaksesuaian, saya bersedia menerima konsekuensi sesuai dengan aturan lembaga PAUD Al-Jihad.*
2. Kartu **Pernyataan Kesanggupan** berisi daftar: *Melunasi uang pangkal sesuai tanggal yang ditetapkan dan SPP sebelum tanggal 10* · *Mentaati semua peraturan dan tata tertib sekolah* · *Siap menanggung segala risiko/akibat pelanggaran peraturan sekolah* · *Segala bentuk pembayaran yang telah dibayarkan tidak akan ditarik kembali*; lalu centang *Saya menyatakan kesanggupan sebagaimana di atas.*
Tombol utama `Kirim Pendaftaran` **nonaktif sampai kedua centang dicentang**. Tanpa kolom tanda tangan. Keadaan: galat (ada bagian belum lengkap, dengan tautan ke bagian itu), mengirim, berhasil.

**Layar Sukses — Pendaftaran Terkirim** (`/pendaftaran/terkirim`)
Ikon centang besar; judul `Pendaftaran Terkirim`; subjudul *Terima kasih, Bapak/Ibu. Data pendaftaran [Nama Anak] sedang kami periksa.*; **Nomor Registrasi** `[REG-0000]` dengan tombol Salin; kartu **Apa selanjutnya?** (1 Sekolah memeriksa data dan dokumen · 2 Cek status di menu Pendaftaran · 3 Jika diterima, serahkan berkas fisik dan pilih pembayaran uang pangkal); kartu pengingat **Siapkan berkas fisik**; tombol utama `Lihat Status Pendaftaran`, sekunder `Kembali ke Beranda`.

#### 7.2.3 Tahap 3 — Status dan Verifikasi
- **Susunan:** kepala (nama calon murid, kelompok, nomor registrasi, tanggal kirim); **kartu status** sesuai kondisi; **garis waktu** peristiwa bertanggal; **panel Berkas Fisik** (ikon peringatan): *Meskipun pendaftaran dilakukan online, berkas fisik tetap wajib diserahkan langsung ke sekolah* + daftar berkas + badge `Belum Diserahkan`/`Sudah Diserahkan`; tombol WhatsApp.
- **Empat kondisi:**
  1. **Menunggu Verifikasi:** badge oranye jam; *Data pendaftaran sedang diperiksa oleh sekolah.*; tanpa tombol.
  2. **Perlu Perbaikan:** badge kuning pensil; daftar **catatan admin dikelompokkan per bagian formulir** (mis. *Data Calon Murid: tanggal lahir belum sesuai akta*; *Dokumen: foto KK kurang jelas*), tiap catatan dengan tombol `Perbaiki` yang membuka langkah terkait; tombol utama `Perbaiki Data`.
  3. **Diterima:** badge hijau; *Selamat, [Nama Anak] diterima di kelompok [KB].*; daftar langkah berikutnya (1 Serahkan berkas fisik, 2 Pilih pembayaran uang pangkal); tombol utama `Pilih Pembayaran` (membuka Tahap 4).
  4. **Tidak Diterima (Kuota Penuh):** badge **abu netral**; teks empatik; tombol utama `Hubungi Sekolah (WhatsApp)`. Tahap 4 tetap terkunci.

#### 7.2.4 Tahap 4 — Uang Pangkal
**Terkunci** sebelum Diterima (*Terbuka setelah pendaftaran diterima*).
- **Keadaan A — Pilih skema:** pilihan `Lunas` / `Cicilan`; untuk cicilan pemilih jumlah bulan (maks. 6) dan catatan *Jadwal cicilan disepakati bersama sekolah*; ringkasan total; tombol utama `Lanjut`.
- **Keadaan B — Cicilan Berjalan:** kartu **SISA Rp[sisa]** + bilah kemajuan `Sudah dibayar Rp[x] dari Rp[total]`; daftar cicilan (tanggal jatuh tempo, nominal, badge: Lunas / Menunggu Konfirmasi Admin / Belum Bayar / Ditolak); kartu rekening (Bank, nomor + Salin, a.n.); kotak unggah bukti; tombol utama `Unggah Bukti Pembayaran`; catatan *Bayar tunai? Hubungi guru jaga atau kepala sekolah di sekolah.* Penanda `Jatuh tempo [tanggal]` dan banner oranye bila terlambat.
- **Keadaan C — Menunggu Konfirmasi Admin:** badge oranye *Bukti pembayaran Anda sedang kami cocokkan.*
- **Keadaan D — Ditolak:** badge merah lembut, catatan admin, tombol `Unggah Ulang`.
- **Keadaan E — Lunas:** badge hijau *Pembayaran lunas. Terima kasih.*; tombol `Lihat Riwayat`.
- **Riwayat Pembayaran** (di bawah): tabel Tanggal · Jenis (Biaya Formulir/Uang Pangkal) · Metode (Transfer/Tunai) · Nominal · Status.

### 7.3 Pembayaran (`/pembayaran`)
Ringkasan seluruh pembayaran: kartu **Biaya Formulir** (status) dan **Uang Pangkal** (total, sisa, status), tombol menuju Tahap 1 atau Tahap 4 sesuai kondisi, dan **Riwayat Pembayaran** lengkap (Tanggal, Jenis, Metode, Nominal, Status). Keadaan kosong: *Belum ada pembayaran.*

### 7.4 Daftar Ulang (`/daftar-ulang`)
- **Tujuan:** murid aktif mendaftar kembali tahun ajaran baru.
- **Susunan:** judul `Daftar Ulang Tahun Ajaran [2027/2028]`; kartu murid (nama, kelompok saat ini) dengan **kelompok berikutnya disarankan otomatis** (mis. *RA A, naik dari KB*) dan dropdown untuk mengubah; ringkasan data terisi otomatis dengan tautan `Ubah` (data murid, data orang tua, telepon); pertanyaan *Ada data yang berubah?*; centang *Saya menyatakan data di atas benar*; tombol utama `Kirim Daftar Ulang`.
- **Keadaan:** sukses (`Daftar Ulang Terkirim` + langkah berikutnya), galat, dan *Daftar ulang belum dibuka*. Biaya/dokumen tambahan `[TERBUKA]`.

### 7.5 Akun dan Bantuan (`/akun`)
Kartu **Profil** (nama, email, nomor WhatsApp, `Ubah`); kartu **Keamanan** (`Ganti Kata Sandi`: lama, baru, ulangi, petunjuk min. 8 karakter); kartu **Bantuan** (FAQ akordeon 6 pertanyaan, tombol WhatsApp, `Jam layanan: [jam]`); tombol sekunder `Keluar`. Keadaan: form ubah, galat, toast sukses.

---

## 8. Area Admin

**Prinsip:** efisien, jelas, minim salah klik. Desktop-first (1440 px). **Hanya dua layar yang wajib punya versi mobile/tablet:** *Catat Pembayaran Tunai* (guru jaga memakai HP) dan *Verifikasi Pembayaran Formulir*. Semua admin memiliki hak akses sama; setiap verifikasi dan pencatatan pembayaran **mencatat nama pelaku dan waktu**. Status memakai badge baku (bagian 4). Tombol Verifikasi/Konfirmasi **nonaktif sampai kotak centang `Sudah dicocokkan dengan mutasi rekening` dicentang**. Pembayaran yang sudah dikonfirmasi **tidak dapat dihapus** (ikon gembok), hanya dikoreksi dengan catatan. Semua tombol Hapus/Tolak memakai dialog konfirmasi.

### 8.1 Kerangka Admin (Shell)
Sidebar (5.3) + bilah atas (judul halaman, kolom cari, menu pengguna). Area isi: kepala halaman (breadcrumb, judul, deskripsi singkat, satu tombol utama). Keadaan umum yang harus didesain di kerangka: kosong, memuat (skeleton), toast sukses `Perubahan berhasil disimpan`, galat umum.

### 8.2 Dashboard (`/admin`)
- **Baris 1:** 5 kartu angka: Total Pendaftar (tahun ajaran aktif) · Menunggu Verifikasi Pembayaran · Menunggu Verifikasi Data · Diterima · Pembayaran Menunggu Konfirmasi.
- **Kartu Kuota per Kelompok:** KB, RA A, RA B dengan bilah `terisi n dari n` dan badge `Kuota menipis` (oranye) atau `Penuh` (abu).
- **Kartu Perlu Ditindaklanjuti Hari Ini:** daftar tugas dengan jumlah dan tautan (bukti formulir menunggu, pendaftaran perlu diverifikasi, uang pangkal menunggu konfirmasi, orang tua belum melengkapi formulir).
- **Kartu Status Pembayaran:** grafik sederhana Lunas / Cicilan Berjalan / Belum Bayar.
- **Kartu Berkas Fisik:** `n belum diserahkan` + tautan.
- **Kartu Analisis Data (SM):** pratinjau grafik hanya baca + `Lihat selengkapnya`.
- **Tombol cepat:** `Catat Pembayaran Tunai` (utama), `Verifikasi Pembayaran`.
- **Keadaan:** memuat, kosong (belum ada pendaftar), pendaftaran ditutup (banner).

### 8.3 Verifikasi Pembayaran Formulir (`/admin/pembayaran-formulir`)
- **Kiri:** tabel No. Registrasi · Nama Orang Tua · Calon Murid · Tanggal · Nominal (Rp20.000) · Status (badge). Filter status (Menunggu Verifikasi/Terverifikasi/Ditolak), tanggal, cari.
- **Kanan (panel detail baris terpilih):** gambar bukti besar dengan zoom; kartu **Data Pembanding** (nominal tercatat Rp20.000, nama pengirim, tanggal unggah); kotak centang **wajib** `Sudah dicocokkan dengan mutasi rekening`; tombol utama `Verifikasi` (nonaktif sampai dicentang); sekunder `Tolak dengan Catatan` → dialog dengan kolom catatan wajib dan alasan cepat (*Bukti tidak jelas · Nominal tidak sesuai · Tidak ada di mutasi rekening*).
- **Keadaan:** daftar kosong, toast terverifikasi, dialog tolak, memuat gambar. **Tablet/mobile:** panel detail menjadi halaman terpisah.

### 8.4 Daftar Pendaftaran (`/admin/pendaftaran`)
Tabel: No. Registrasi · Calon Murid · Kelompok · Orang Tua/Wali · **Nomor WhatsApp** · Tanggal Kirim · Status (badge) · Berkas Fisik (Belum/Sudah) · Aksi `Buka`. Filter: tahun ajaran, kelompok, status, berkas fisik; cari nama atau No. Registrasi; paginasi; tombol sekunder `Ekspor Excel`. Keadaan: kosong, memuat.

### 8.5 Verifikasi Data Pendaftaran (`/admin/pendaftaran/{id}`)
- **Kepala:** nama calon murid, No. Registrasi, kelompok dipilih, badge status, `Dikirim [tanggal]`.
- **Tab:** `Data Calon Murid` · `Orang Tua/Wali` · `Dokumen` · `Angket` · `Pembayaran`. Setiap tab menampilkan isian hanya baca. Pada tiap bagian ada tautan **`Tambah Catatan Perbaikan`** yang membuka kolom catatan terikat bagian itu.
- **Tab Dokumen:** 4 kartu (Akta, KK, KTP, Pas Foto) dengan pratinjau, zoom, dan tanda centang/bendera per dokumen.
- **Kartu kanan (sticky):** *Catatan Perbaikan* (rangkuman catatan per bagian) · **Kuota kelompok** (terisi n dari n) dengan **banner oranye bila penuh:** *Kuota [RA A] penuh. Keputusan ada pada admin.* · **Status Berkas Fisik** (toggle Belum Diserahkan / Sudah Diserahkan).
- **Bilah aksi bawah:** utama `Terima`; sekunder `Perlu Perbaikan` (aktif bila ada catatan); tersier `Tidak Diterima (Kuota Penuh)` (hanya tampil bila kuota penuh). Setiap aksi dengan dialog konfirmasi. Setelah aksi → kembali ke Daftar Pendaftaran dengan toast.

### 8.6 Belum Melengkapi Formulir (`/admin/belum-melengkapi`)
- **Tujuan:** menindaklanjuti orang tua yang sudah membayar biaya formulir tetapi belum mengirim formulir, terutama saat kuota menipis.
- **Susunan:** banner oranye bila kuota menipis (*Kuota RA A tinggal [n]. Hubungi orang tua yang belum melengkapi formulir.*); tabel Orang Tua · Calon Murid (bila diketahui) · Kelompok dipilih · Tanggal Bayar Formulir · Langkah Terakhir (`Langkah 2 dari 5`) · Nomor WhatsApp · Terakhir Dihubungi · Aksi. Aksi: **`Chat WhatsApp`** (tautan `wa.me` dengan pesan awal singkat) dan `Tandai sudah dihubungi`. Filter: kelompok dan jumlah hari sejak bayar. Kartu contoh pesan WhatsApp yang dapat disalin.

### 8.7 Pembayaran Uang Pangkal (`/admin/pembayaran`)
- **Tab Tagihan:** tabel Murid · Kelompok · Skema (Lunas/Cicilan) · Total · Sudah Dibayar · Sisa · Jatuh Tempo Terdekat · Status (Belum Bayar / Menunggu Konfirmasi Admin / Cicilan Berjalan / Lunas / Ditolak). Tombol utama `Buat Tagihan`.
- **Tab Menunggu Konfirmasi:** daftar bukti; panel detail berisi gambar bukti, nominal, nomor cicilan, **kotak centang wajib `Sudah dicocokkan dengan mutasi rekening`**, tombol utama `Konfirmasi` (nonaktif sampai dicentang) dan sekunder `Tolak dengan Catatan`.
- **Detail Murid:** kartu ringkasan (Total, Dibayar, Sisa), jadwal cicilan, **tabel riwayat** (Tanggal · Jenis · Metode Transfer/Tunai · Nominal · Dicatat oleh · Status). Pembayaran terkonfirmasi tampil dengan gembok; koreksi lewat catatan.
- **Dialog Buat Tagihan:** pilih Murid, skema Lunas atau Cicilan, jumlah bulan (maks. 6), total, jadwal. Tombol `Simpan Tagihan`.
- **Keadaan:** kosong, memuat, galat, toast.

### 8.8 Catat Pembayaran Tunai (`/admin/pembayaran/tunai`) — **versi mobile wajib**
Digunakan guru jaga atau kepala sekolah di HP. Satu layar: (1) cari Murid (nama atau No. Registrasi) dengan daftar hasil; (2) pilih jenis `Biaya Formulir` atau `Uang Pangkal`; (3) isi **nominal diterima**; (4) baca-saja `Metode: Tunai` dan `Dicatat oleh: [nama akun]`. Kartu sisa pembayaran setelah disimpan. Tombol utama `Simpan Pembayaran`. **Keadaan:** sukses (ringkasan bukti dan `Catat Pembayaran Lain`), galat nominal melebihi sisa, kosong hasil cari.

### 8.9 Data Siswa (`/admin/siswa`)
- **Daftar:** NIS · Nama · Kelompok · Tahun Ajaran · Orang Tua · badge **Kebutuhan Khusus** (Ya/Tidak) · Status Pembayaran; filter; cari nama atau NIS; tombol `Ekspor Excel`.
- **Detail:** tab `Profil` · `Orang Tua/Wali` · `Riwayat Kelompok` (garis waktu per tahun ajaran; riwayat tidak pernah ditimpa) · `Pembayaran` · `Dokumen`. Bidang dapat diubah dengan `Simpan`. **Kolom NIS** diisi manual oleh admin (teks bantu *Diisi manual oleh admin*; mekanisme penerbitan `[TERBUKA]`).

### 8.10 Daftar Ulang — sisi admin (`/admin/daftar-ulang`)
Tabel Murid · Kelompok Saat Ini · **Kelompok Berikutnya** (disarankan otomatis, dapat diubah) · Status Daftar Ulang (Belum / Menunggu Verifikasi / Selesai). Aksi massal `Setujui Terpilih`. Kartu ringkasan jumlah selesai. Keadaan: kosong, daftar ulang belum dibuka.

### 8.11 Kegiatan dan Galeri (`/admin/kegiatan`)
- **Daftar:** kartu atau tabel (thumbnail, judul, tanggal, jumlah foto/video, aksi `Ubah` `Hapus`); tombol utama `+ Tambah Kegiatan`. Hapus → dialog yang menjelaskan foto dan video ikut hilang dari website.
- **Form:** judul, tanggal, deskripsi, area unggah banyak berkas (thumbnail, hapus per berkas, urutkan seret, kemajuan unggah; video berupa unggahan atau tautan), teks batas berkas, pengingat *Pastikan sudah ada izin orang tua untuk foto anak.* Tombol `Simpan Kegiatan`, sekunder `Batal`. Keadaan: kosong, mengunggah, gagal.

### 8.12 Konten Website — CMS (`/admin/konten`)
- **Hub:** kartu per bagian: Beranda (sambutan, program unggulan), Profil dan Visi-Misi, **Tim Guru**, Program Pendidikan, Info Pendaftaran (jadwal, syarat, biaya), Kontak (alamat, telepon, WhatsApp, email, jam layanan), FAQ, Pengumuman. Tiap kartu menampilkan `Terakhir diubah [tanggal]` dan tombol `Ubah`.
- **Editor teks:** judul, isi berformat sederhana (tebal, daftar, tautan), kolom gambar, tombol `Pratinjau` dan `Simpan`.
- **Pengelola Tim Guru:** daftar (foto, nama, jabatan, urutan seret, sakelar tampil), form tambah/ubah dengan unggah foto dan catatan *Pastikan guru sudah memberi izin.*
- **Pengelola FAQ:** daftar pertanyaan-jawaban, urutan, tambah/ubah/hapus.
- **Pengelola Pengumuman:** judul, isi, tanggal mulai dan akhir, sakelar aktif.
- **Keadaan:** kosong, tersimpan, galat, dialog hapus.

### 8.13 Pengaturan (`/admin/pengaturan`)
Kartu-kartu: **Tahun Ajaran Aktif** · **Status Pendaftaran** (sakelar jelas `Pendaftaran Dibuka/Ditutup` + tanggal buka-tutup) · **Kuota per Kelompok** (KB, RA A, RA B) dan **Ambang kuota menipis** `[nilai TERBUKA]` · **Biaya** (Biaya Formulir Rp20.000, Uang Pangkal nominal, maksimal cicilan default 6 bulan) · **Rekening Tujuan Transfer** (bank, nomor, nama pemilik) · **Kontak Bantuan** (nomor WhatsApp admin, jam layanan). Bilah `Simpan Perubahan` menempel; dialog konfirmasi saat mengubah biaya atau rekening (*Nilai baru langsung tampil kepada orang tua*).

### 8.14 Analisis Data — bagian SM (`/admin/analisis`) — hanya baca
Dua tab. **Murid Baru:** tabel ringkas klaster (nama klaster, jumlah murid, profil seperti usia rata-rata, bulan daftar, area alamat) dan grafik sebaran. **Absensi Guru** `[ASUMSI]`: tabel jumlah guru per klaster, rata-rata keterlambatan, pulang awal, hari absen, persentase kehadiran, grafik perbandingan K-Means dan Agglomerative. Catatan *Hasil analisis diimpor dari berkas bagian Science and Mathematics dan tidak dapat diubah di sini*; tombol `Impor Data Terbaru` dengan tanggal pembaruan; catatan akses terbatas untuk data guru. Keadaan: belum ada data impor.

### 8.15 Rekapitulasi dan Ekspor (`/admin/rekapitulasi`)
Pilih laporan (Rekap Pendaftaran, Rekap Murid, Rekap Pembayaran); filter tahun ajaran, kelompok, status, rentang tanggal; pratinjau beberapa baris; tombol utama `Ekspor Excel`, sekunder `Ekspor CSV`. Keadaan: menyusun berkas, berhasil, hasil kosong.

### 8.16 Akun Admin (`/admin/akun`) `[TERBUKA: dibuat lewat sistem atau developer]`
Daftar akun: Nama · Label jabatan (Kepala Sekolah / Staf / Guru Jaga) · Email · Terakhir Masuk · Status Aktif/Nonaktif. Aksi `Tambah Akun`, `Reset Kata Sandi`, `Nonaktifkan`. Catatan: *Semua akun admin memiliki hak akses sama dan setiap verifikasi serta pencatatan pembayaran tercatat atas nama pelakunya.*

### 8.17 Profil Admin (`/admin/profil`)
Kartu Profil (nama, label jabatan, email, `Ubah`), kartu Keamanan (`Ganti Kata Sandi`), kartu **Riwayat Aktivitas** (aktivitas verifikasi dan pembayaran terbaru oleh akun ini: tanggal, aktivitas, objek).

---

## 9. Daftar Fitur Lengkap per Peran

| Fitur | Tamu | Orang Tua/Wali | Admin |
| --- | :---: | :---: | :---: |
| Melihat Beranda, Profil dan Tim Guru, Program, Galeri, Info Pendaftaran, Kontak, FAQ | ✔ | ✔ | (pratinjau) |
| Melihat kuota per kelompok dan status pendaftaran dibuka/ditutup | ✔ | ✔ | mengatur |
| Registrasi, login, lupa kata sandi | ✔ | | |
| Bayar Biaya Formulir Rp20.000 (transfer, unggah bukti) | | ✔ | memverifikasi |
| Formulir online 5 langkah (data calon murid, orang tua/wali, dokumen, angket, tinjau) dengan draf otomatis | | ✔ | meninjau |
| Persetujuan dua centang (tanpa tanda tangan) | | ✔ | melihat |
| Label anak berkebutuhan khusus (Ya/Tidak) | | ✔ | melihat |
| Unggah 4 dokumen persyaratan | | ✔ | memeriksa |
| Pemantauan status pendaftaran dan catatan perbaikan per bagian | | ✔ | menulis catatan |
| Pengingat berkas fisik dan status penyerahan | | ✔ | mencatat |
| Banner pengingat kuota menipis | | ✔ | menindaklanjuti (WhatsApp manual) |
| Penerimaan berdasarkan kuota | | melihat hasil | menetapkan |
| Uang pangkal: pilih Lunas/Cicilan (maks. 6 bulan), sisa, jatuh tempo, unggah bukti | | ✔ | membuat tagihan, mengonfirmasi |
| Pembayaran tunai | | membayar ke sekolah | mencatat |
| Pencocokan mutasi rekening | | | ✔ (wajib) |
| Riwayat pembayaran | | ✔ | ✔ |
| Daftar ulang | | ✔ | memverifikasi |
| Akun, ganti kata sandi, FAQ, bantuan WhatsApp | | ✔ | profil admin |
| Dashboard, daftar pendaftaran, data siswa, riwayat kelompok | | | ✔ |
| Kegiatan dan galeri (foto/video) | melihat | melihat | ✔ kelola |
| CMS: profil, tim guru, program, info pendaftaran, kontak, FAQ, pengumuman | melihat | melihat | ✔ kelola |
| Pengaturan: tahun ajaran, buka/tutup, kuota, biaya, rekening, kontak | | | ✔ |
| Analisis data bagian SM (hanya baca) | | | ✔ |
| Rekapitulasi dan ekspor Excel/CSV | | | ✔ |
| Kelola akun admin | | | ✔ `[TERBUKA]` |

---

## 10. Aturan Bisnis yang Memengaruhi UI

1. **Tahap 2 terkunci** sampai biaya formulir berstatus *Terverifikasi*.
2. **Tahap 4 terkunci** sampai pendaftaran berstatus *Diterima*; tetap terkunci bila *Tidak Diterima (Kuota Penuh)*.
3. Biaya Formulir dan Uang Pangkal adalah **dua pembayaran terpisah**; tampil terpisah di riwayat.
4. Biaya formulir **tidak dikembalikan**, termasuk bila kuota penuh; tampilkan catatan ini di Tahap 1 dan Info Pendaftaran.
5. Orang tua yang sudah membayar formulir tetapi belum mengirim formulir mendapat **banner pengingat saat kuota menipis**; tidak ada notifikasi otomatis (admin menghubungi lewat WhatsApp).
6. Penerimaan hanya berdasar **kuota**; tidak ada seleksi. Bila kuota penuh, admin mendapat peringatan dan memutuskan.
7. Status *Perlu Perbaikan* selalu disertai catatan **per bagian formulir** dengan tombol `Perbaiki` yang membuka langkah terkait.
8. Cicilan maksimal **6 bulan**; jadwal disepakati bersama sekolah.
9. Admin **wajib** mencentang pencocokan mutasi rekening sebelum memverifikasi/mengonfirmasi transfer.
10. Pembayaran tunai hanya dicatat admin; menyimpan metode dan pencatat.
11. Pembayaran terkonfirmasi **tidak dapat dihapus**.
12. **Berkas fisik** tetap wajib diserahkan; sistem hanya mencatat statusnya.
13. Angket **wajib**; tombol Kirim nonaktif sampai kedua centang persetujuan dicentang.
14. Bila yang mendaftar **Wali**, bagian Wali wajib dan bagian Ayah/Ibu tidak wajib.
15. Pendaftaran dapat **dibuka/ditutup** admin; bila ditutup, tombol `Daftar` nonaktif dan pesan penjelas tampil.
16. Orang tua hanya melihat data miliknya; orang tua tidak dapat membuka halaman admin (arahkan kembali).
17. Draf formulir **tersimpan otomatis** dan tetap ada setelah sesi berakhir.

---

## 11. Peta Alur

### 11.1 Alur utama orang tua (makro)

```mermaid
flowchart TD
    T1[Tahap 1 Bayar Biaya Formulir Rp20.000] --> V1{Admin cocokkan mutasi dan verifikasi}
    V1 -->|Ditolak| T1
    V1 -->|Terverifikasi| T2[Tahap 2 Formulir 5 langkah dan Dokumen]
    T2 --> K[Pendaftaran Terkirim dan Nomor Registrasi]
    K --> T3[Tahap 3 Status dan Verifikasi]
    T3 --> V2{Admin verifikasi data dan cek kuota}
    V2 -->|Perlu Perbaikan| T2
    V2 -->|Tidak Diterima Kuota Penuh| X[Selesai, Hubungi Sekolah]
    V2 -->|Diterima| T4[Tahap 4 Uang Pangkal]
    T3 --> F[Serahkan berkas fisik ke sekolah]
    T4 --> V3{Admin cocokkan mutasi dan konfirmasi}
    V3 -->|Ditolak| T4
    V3 -->|Cicilan Berjalan| T4
    V3 -->|Lunas| L[Selesai, Lunas]
```

### 11.2 Sambungan layar orang tua dan publik

| Dari | Aksi | Ke |
| --- | --- | --- |
| Beranda, Info Pendaftaran | Daftar Sekarang | Masuk/Daftar bila belum login; Pendaftaran bila sudah login |
| Menu atas / hamburger | Profil, Program, Galeri, Info Pendaftaran, Kontak, FAQ | Halaman masing-masing |
| Beranda, Program | Kartu program | Detail Program `[TERBUKA]` |
| Galeri | Kartu kegiatan | Detail Kegiatan |
| Masuk/Daftar | Buat Akun, Masuk | Beranda Saya |
| Masuk/Daftar | Lupa kata sandi | Lupa Kata Sandi → Cek Email → Atur Kata Sandi Baru → Berhasil → Masuk |
| Beranda Saya | Langkah Berikutnya | Tahap yang sesuai di Pendaftaran |
| Pendaftaran Tahap 1 | Kirim Bukti Bayar | Tahap 1 keadaan Menunggu Verifikasi |
| Tahap 1 (Ditolak) | Unggah Ulang Bukti | Tahap 1 form unggah |
| Tahap 1 (Terverifikasi) | Isi Formulir | Tahap 2 Langkah 1 |
| Tahap 2 Langkah 1 ke 5 | Lanjut / Kembali | Langkah berikutnya / sebelumnya |
| Tahap 2 | Simpan dan lanjutkan nanti | Beranda Saya |
| Tahap 2 Langkah 5 | Ubah (per bagian) | Langkah terkait, lalu kembali ke Langkah 5 |
| Tahap 2 Langkah 5 | Kirim Pendaftaran | Pendaftaran Terkirim |
| Pendaftaran Terkirim | Lihat Status Pendaftaran | Tahap 3 |
| Tahap 3 (Perlu Perbaikan) | Perbaiki Data / Perbaiki per catatan | Langkah formulir yang dicatat |
| Tahap 3 (Diterima) | Pilih Pembayaran | Tahap 4 |
| Tahap 3 (Tidak Diterima) | Hubungi Sekolah | WhatsApp (tautan luar) |
| Tahap 4 | Unggah Bukti Pembayaran | Tahap 4 keadaan Menunggu Konfirmasi Admin |
| Pembayaran | Menuju Tahap 1 atau 4 | Tahap yang sesuai |
| Bilah bawah | Beranda · Pendaftaran · Pembayaran · Akun | Beranda Saya · Pendaftaran · Pembayaran · Akun dan Bantuan |
| Akun dan Bantuan | Ganti kata sandi, FAQ, Keluar | Form ganti sandi, akordeon FAQ, Beranda publik |
| Sesi Berakhir | Masuk Kembali | Masuk, lalu kembali ke halaman semula |
| Pendaftaran ditutup | Daftar nonaktif | Info Pendaftaran |

### 11.3 Sambungan layar admin

| Dari | Aksi | Ke |
| --- | --- | --- |
| Masuk | Berhasil (peran admin) | Dashboard |
| Dashboard | Kartu tugas dan tombol cepat | Verifikasi Pembayaran Formulir · Verifikasi Data · Pembayaran Uang Pangkal · Belum Melengkapi Formulir · Catat Pembayaran Tunai |
| Daftar Pendaftaran | Buka | Verifikasi Data Pendaftaran |
| Verifikasi Data | Terima / Perlu Perbaikan / Tidak Diterima | Daftar Pendaftaran + toast |
| Belum Melengkapi Formulir | Chat WhatsApp | wa.me (tautan luar) |
| Pembayaran | Buat Tagihan / Konfirmasi / Tolak | Dialog, lalu daftar tagihan |
| Pembayaran | Baris murid | Detail Murid (riwayat) |
| Data Siswa | Baris murid | Detail Murid |
| Konten Website | Kartu bagian | Editor teks, Tim Guru, FAQ, Pengumuman |
| Menu pengguna | Profil, Keluar | Profil Admin, Masuk |

---

## 12. Keadaan dan Kasus Tepi yang Wajib Didesain

- **Setiap layar daftar:** memuat (skeleton), kosong (ilustrasi + aksi), galat memuat (`Coba Lagi`).
- **Setiap form:** galat per kolom, galat ringkasan, mengirim (tombol memuat), sukses (toast atau layar sukses), draf tersimpan.
- **Setiap unggahan:** kosong, dipilih, mengunggah, berhasil, gagal, ukuran/format tidak sesuai.
- **Dialog konfirmasi:** keluar dari formulir belum tersimpan, hapus kegiatan/guru/FAQ, tolak bukti, terima/tolak pendaftaran, ubah biaya/rekening.
- **Orang tua:** Tahap terkunci; bukti ditolak (formulir dan uang pangkal); perlu perbaikan; kuota menipis; kuota penuh; pendaftaran ditutup; sesi berakhir; jatuh tempo terlambat; tanpa koneksi.
- **Admin:** kuota penuh saat menerima; pembayaran melebihi sisa; centang mutasi belum dicentang (tombol nonaktif); data impor SM belum ada; tidak ada hasil pencarian.
- **Sistem:** 404, gagal memuat, sesi berakhir.

---

## 13. Aturan Responsif

| Jenis layar | Mobile (360) | Tablet (768) | Desktop (1440) |
| --- | --- | --- | --- |
| Halaman publik | Satu kolom; hamburger; tombol Daftar terlihat | 2 kolom pada kisi | Kisi 3–4 kolom, wadah 1200 px |
| Formulir 5 langkah | Satu kolom, tombol Lanjut lebar penuh menempel di bawah | Satu kolom lebar 640 px | Dua kolom (formulir + ringkasan/bantuan) di wadah 960 px |
| Pendaftaran (stepper makro) | Stepper vertikal ringkas di atas | Horizontal | Horizontal dengan konten di bawah |
| Beranda Saya, Status, Pembayaran | Kartu bertumpuk; bilah bawah | Dua kolom | Kartu status besar + kolom samping (langkah, bantuan) |
| Tabel admin | Menjadi daftar kartu (khusus layar mobile yang diperlukan) | Tabel dengan kolom penting | Tabel penuh |
| Sidebar admin | Panel geser | Ikon saja | Penuh 260 px |
| Catat Pembayaran Tunai | Wajib versi mobile | Opsional | Opsional |

Tombol minimal 48 px; area sentuh 44 px; teks isi 16 px di semua ukuran.

---

## 14. Data Contoh (Fiktif) dan Aturan Placeholder

- Nama contoh: Ahmad Munajja (KB), Najwa Latifah (RA A), Nusa Rasya Fariq (RA A), M. Hasan Kamil (RA B), Khairunnisa (KB). Orang tua: `Bapak/Ibu [Nama]`.
- Nomor registrasi contoh: `REG-2026-0001`. Nomor WhatsApp contoh: `08xx-xxxx-xxxx`.
- Nominal contoh: Biaya Formulir **Rp20.000** (fakta). Uang pangkal `Rp[nominal]`; sisa `Rp[sisa]`. Rekening: `Bank [nama bank]`, `[nomor rekening]`, `a.n. [nama rekening]`.
- Kuota contoh: `terisi n dari n` atau `[n]`. Tanggal: `[tanggal]`.
- **Fakta yang tidak boleh dikarang:** sejarah yayasan, akreditasi, kurikulum, jadwal harian, kegiatan khusus, nama guru, nama kepala sekolah, harga. Tulis `[...]`.
- Tahun ajaran contoh: `2026/2027`.

---

## 15. Rencana 2 Hari

Target: desain UI/UX selesai dan siap direvisi dalam 2 hari. **Jujur: lingkupnya padat** (±70–80 bingkai bila semua keadaan dihitung). Strategi: kerjakan per prioritas, jadikan keadaan sebagai varian, dan tunda P2.

### 15.1 Prioritas

| Prioritas | Isi |
| --- | --- |
| **P0** (wajib hari 1–2) | Sistem desain dan komponen · Beranda · Masuk/Daftar · Beranda Saya (varian) · Pendaftaran Tahap 1 · Tahap 2 Langkah 1–5 + Terkirim · Tahap 3 (4 kondisi) · Tahap 4 (keadaan) · Info Pendaftaran · Admin: kerangka, Dashboard, Verifikasi Pembayaran Formulir, Verifikasi Data, Daftar Pendaftaran, Pembayaran Uang Pangkal, Catat Tunai (mobile), Pengaturan |
| **P1** | Profil dan Tim Guru · Program · Galeri + Detail · Kontak · Akun dan Bantuan · Lupa Kata Sandi · Halaman sistem · Kegiatan dan Galeri (admin) · Konten Website/CMS · Data Siswa · Belum Melengkapi Formulir · Daftar Ulang (orang tua) |
| **P2** | FAQ publik · Detail Program · Daftar Ulang (admin) · Analisis Data · Rekapitulasi · Akun Admin · Profil Admin |

### 15.2 Jadwal usulan

**Hari 1 — publik dan orang tua**
- Jam 1: Sistem desain (warna, huruf, tombol, kolom, badge, stepper, kartu, banner, dialog) dalam satu halaman komponen.
- Jam 2–3: Beranda dan Masuk/Daftar (mobile + desktop).
- Jam 4–6: Pendaftaran Tahap 1, Tahap 2 Langkah 1–5 (mobile dulu, desktop menyusul), Pendaftaran Terkirim.
- Jam 7–8: Tahap 3 (4 kondisi), Tahap 4 (keadaan A–E), Beranda Saya (varian).
- Sisa waktu: Info Pendaftaran, lalu P1 publik (Profil, Program, Galeri, Kontak).

**Hari 2 — admin, keadaan, sambungan, revisi**
- Jam 1–4: Kerangka admin, Dashboard, Verifikasi Pembayaran Formulir, Verifikasi Data, Daftar Pendaftaran, Pembayaran Uang Pangkal, Catat Tunai (mobile), Pengaturan.
- Jam 5–6: Kegiatan dan Galeri, Konten Website (CMS), Data Siswa, Belum Melengkapi Formulir, Akun dan Bantuan, Lupa Kata Sandi, halaman sistem.
- Jam 7: Keadaan penting (kosong/galat/dialog), versi desktop layar yang baru ada di mobile.
- Jam 8: **Sambungkan alur** memakai tabel 11.2 dan 11.3, uji 8 jalur (15.4), perbaiki istilah/status, siapkan bahan revisi ke PAUD.

### 15.3 Cara memakai Gemini (atau alat desain AI lain)
Fitur tiap alat berbeda, jadi sesuaikan:
1. **Satu layar per prompt.** Jangan meminta seluruh website sekaligus.
2. **Selalu sertakan konteks:** bagian 0, 3, dan 4 dari dokumen ini (aturan, desain token, status), ditambah bagian spesifik layar. Bila alat tidak dapat membaca berkas, tempel teksnya.
3. **Bangun sistem desain lebih dulu**, lalu rujuk "gaya yang sama dengan layar sebelumnya".
4. **Gunakan layar sebelumnya sebagai acuan** bila alat mendukung memilih layar atau melampirkan tangkapan layar.
5. **Perbaiki dengan perintah pendek**, jangan menulis ulang prompt (contoh di 16.3).
6. **Periksa tiap hasil** dengan daftar di 15.5; AI sering mengganti istilah, menambah data nyata, atau menerjemahkan teks.
7. **Simpan prompt yang berhasil** agar mudah mengulang bila ada masalah lagi (cadangkan hasil desain secara berkala, mis. ekspor/unduh).

### 15.4 Jalur uji alur (setelah tersambung)
1. Utama: Beranda → Daftar → Tahap 1 → (admin verifikasi) → Tahap 2 (5 langkah) → terkirim → (admin menerima) → Tahap 4 Cicilan → unggah bukti → Lunas.
2. Bukti formulir ditolak → unggah ulang.
3. Perlu Perbaikan → perbaiki di langkah yang dicatat → kirim ulang.
4. Kuota penuh → Tidak Diterima (Kuota Penuh) → Hubungi Sekolah.
5. Sesi berakhir saat mengisi formulir → draf tetap ada.
6. Lupa kata sandi (4 layar).
7. Admin: Dashboard → verifikasi formulir → verifikasi data (peringatan kuota) → konfirmasi pembayaran → catat tunai.
8. Pendaftaran ditutup → tombol Daftar nonaktif.

### 15.5 Daftar periksa tiap layar
- Tidak ada kata *santri, wali murid, PPDB, Lulus, Belum Lolos, QRIS*.
- Hanya status baku; Tidak Diterima (Kuota Penuh) berwarna abu.
- Satu tombol utama; status ikon + teks.
- Stepper makro "Tahap 1–4" dan sub-stepper "Langkah n dari 5".
- Teks isi ≥16 px; tombol ≥48 px; kontras cukup.
- Ada tombol bantuan WhatsApp di alur pendaftaran dan pembayaran.
- Tidak ada data nyata atau fakta sekolah karangan.
- Rapi di 360 px dan 1440 px.

---

## 16. Prompt Siap Pakai

### 16.1 Prompt Dasar (tempel di awal setiap sesi atau setiap prompt)

```text
You are designing the UI/UX of a Indonesian kindergarten (PAUD) registration website: "Yayasan Qorina KB/RA Al-Jihad". Three audiences: public visitors, parents/guardians (primary, mostly on smartphones), and school admins (desktop).
Design rules:
- Mobile-first 360px, then desktop 1440px. Parents also use tablets/computers, so be fully responsive.
- Style: warm, clean, friendly but not childish; lots of white space; rounded corners 12-16px; soft shadows; one primary button per screen.
- Colors: primary green #2E7D32 (hover #1B5E20), light green #EAF6EC, page background #FAFAF7, surface white, border #E7E5E0, text #1F2937, muted text #6B7280, warning orange text #B45309 on #FEF3E2, error #B3261E on #FDECEA, neutral gray status #4B5563 on #F3F4F6.
- Fonts: Poppins (600) for headings, Nunito Sans or Inter for body; body text at least 16px; buttons 48px tall.
- Every status badge has an icon and text. Never rely on color alone.
- ALL UI text in Indonesian, polite, addressing users as "Bapak/Ibu". Use "Calon Murid" and "Murid", never "santri". Never use "PPDB", "Lulus", "Belum Lolos", or QRIS.
- Allowed statuses only: Menunggu Verifikasi, Terverifikasi, Ditolak, Perlu Perbaikan, Diterima, Tidak Diterima (Kuota Penuh) [neutral gray, not red], Belum Bayar, Menunggu Konfirmasi Admin, Cicilan Berjalan, Lunas.
- Payment methods: only Transfer and Tunai.
- Use fictional sample data only. Facts the school must provide are shown as [placeholder in brackets]. Do not invent school history, curriculum, achievements or prices (only the form fee Rp20.000 is a real number).
- Include a "Butuh bantuan? Chat WhatsApp" button on registration and payment screens.
- Keep the same design system, navigation and components on every screen.
```

### 16.2 Prompt Per Layar (template)

```text
Screen: [nama layar]  | Audience: [tamu / orang tua / admin] | Device: [mobile 360 / desktop 1440]
Goal: [satu kalimat]
Primary action: [satu tombol utama]
Spec: [tempel bagian layar dari design.md, mis. 7.2.1 atau 8.3]
States to show: [normal, memuat, kosong, galat, sukses, dialog sesuai kebutuhan]
Navigation: [tempel pola navigasi dari bagian 5]
Keep exactly the same design system as the previous screens.
```

### 16.3 Prompt Revisi Pendek (contoh)
- *Ganti semua kata "santri" menjadi "Calon Murid"/"Murid" dan pastikan tidak ada kata "PPDB", "Lulus", "Belum Lolos".*
- *Jadikan badge status Tidak Diterima (Kuota Penuh) berwarna abu netral dengan ikon info, bukan merah.*
- *Tombol utama tingginya 48 px, radius 12, hijau #2E7D32; samakan dengan layar lain.*
- *Hapus QRIS; metode pembayaran hanya Transfer dan Tunai.*
- *Buat versi mobile 360 px dari layar ini dengan gaya yang sama.*
- *Tambahkan keadaan kosong, memuat, dan galat untuk layar ini.*
- *Ganti semua data nyata dan fakta karangan dengan teks pengganti bertanda kurung siku.*

---

## 17. Pertanyaan Terbuka yang Memengaruhi Desain `[TERBUKA]`

Selama belum dijawab, pakai teks pengganti atau asumsi yang ditandai.

1. Data ayah dan ibu wajib atau tidak bila yang mendaftar wali.
2. Kolom penghasilan orang tua wajib atau tidak.
3. Batas kuota yang dianggap "menipis".
4. Warna identitas resmi, logo, dan foto resmi yayasan.
5. Persetujuan guru untuk menampilkan nama dan foto di Tim Guru.
6. Mekanisme atur ulang kata sandi (email atau oleh admin) dan siapa yang membuat akun admin.
7. Apakah FAQ publik dan Detail Program per kelompok dipakai.
8. Perkiraan waktu verifikasi yang dapat dijanjikan, nomor WhatsApp, dan jam layanan.
9. Jadwal cicilan bulanan tetap atau bebas; kebijakan siswa yang belum lunas tetapi tetap bersekolah.
10. Biaya atau dokumen tambahan untuk daftar ulang.
11. Isi persis 10 pertanyaan angket dan daftar jumlah berkas fisik.
12. Kategori galeri (Belajar/Bermain/Seni) dipakai atau tidak.
13. Apakah hasil analisis absensi guru tampil di dashboard.

---

## 18. Catatan Sinkronisasi

Dokumen lain (PRD, Rencana UI/UX, AGENTS.md, Resume, UAT) **belum** disinkronkan dengan struktur terbaru (navigasi menurut status pengguna, menu Pendaftaran 4 tahap, formulir 5 langkah, dan sebagainya). Daftar perubahan tertunda ada di `SINKRONISASI_TERTUNDA.md` dan hanya dijalankan setelah ada perintah.

*Akhir design.md.*
