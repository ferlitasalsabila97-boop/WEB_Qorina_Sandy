# AGENTS.md — Sistem Informasi PAUD Berbasis Web

**Yayasan Qorina KB/RA Al-Jihad** · Capstone Project (Engineering Product Development) · Politeknik Negeri Samarinda

Dokumen ini adalah satu-satunya rujukan lengkap untuk agen (AI coding agent) maupun developer manusia yang akan membangun aplikasi ini. Isinya merangkum seluruh keputusan, kebutuhan, rancangan data, alur, UI/UX, wireframe, pengujian, serta hal-hal yang belum pasti, berdasarkan dokumen proyek: Resume Capstone EPD, Dokumen UAT, PRD revisi, Perencanaan Front-End UI/UX, dan hasil konsultasi dengan mitra.

---

## 0. Cara Memakai Dokumen Ini (Aturan untuk Agen)

1. **Jangan mengarang kebutuhan.** Jika sesuatu tidak tertulis di sini, tandai sebagai pertanyaan, jangan diputuskan diam-diam. Butir yang belum pasti diberi label `[TERBUKA]`; butir yang diambil sebagai asumsi kerja diberi label `[ASUMSI]`; usulan teknis yang belum disepakati diberi label `[SARAN]`.
2. **Teks antarmuka seluruhnya berbahasa Indonesia**, sopan, menyapa pengguna dengan *Bapak/Ibu*. Identitas kode (nama tabel, kolom, variabel) mengikuti ERD di bagian 11.
3. **Pakai istilah status baku** di bagian 9.4. Jangan membuat istilah status baru.
4. **Hanya ada 2 role:** `admin` dan `ortu`. Jangan menambah role (guru, staf, kepala sekolah terpisah).
5. **Prioritaskan pengalaman orang tua** (mobile-first). Antarmuka admin dikerjakan setelahnya.
6. **Jangan membuat payment gateway, notifikasi WhatsApp otomatis, tanda tangan, atau form observasi.** Semuanya di luar lingkup (bagian 6).
7. **Data anak bersifat sensitif.** Dokumen identitas wajib disimpan privat (bagian 16).
8. Jika dokumen ini bertentangan dengan hal lain, urutan prioritasnya: hasil konfirmasi mitra (bagian 7) > PRD (bagian 8–9) > rancangan UI/UX (bagian 13–14) > Resume/UAT.
9. Kerjakan dalam urutan bagian 20 (UI orang tua dahulu, lalu admin minimal, baru CMS konten).

---

## 1. Ringkasan Proyek

Yayasan Qorina KB/RA Al-Jihad adalah lembaga pendidikan anak usia dini di Samarinda yang menyelenggarakan Kelompok Bermain (KB, di bawah Dinas Pendidikan) dan Raudhatul Athfal (RA, di bawah Kementerian Agama). Sebagian besar administrasinya masih manual: informasi sekolah lewat brosur dan mulut ke mulut, pendaftaran memakai formulir kertas (dan sebagian Google Form yang terpisah), data direkap ke buku Calon Murid lalu buku Murid Baru. Akibatnya data tidak konsisten, rawan hilang, dan rekapitulasi tahunan (termasuk untuk akreditasi) memakan waktu.

**Produk yang dibangun:** platform web yang menyatukan informasi profil dan galeri kegiatan, pendaftaran online berbasis **hybrid** (unggah online, berkas fisik tetap diserahkan), pengelolaan data siswa, pencatatan pembayaran (biaya formulir dan uang pangkal), serta dashboard dan rekapitulasi (ekspor Excel).

**Kelompok usia (kelompok pendaftaran):**

| Kelompok | Usia | Naungan |
| --- | --- | --- |
| KB (Kelompok Bermain) | 2–4 tahun | Dinas Pendidikan |
| RA A | 4–5 tahun | Kementerian Agama |
| RA B | 5–6 tahun | Kementerian Agama |

---

## 2. Konteks Akademik dan Tim

- **Jenis proyek:** Capstone Project, skema *Scientific Method / Engineering Process Design*, program studi D3 Teknik Informatika, Jurusan Teknologi Informasi, Politeknik Negeri Samarinda, tahun 2026.
- **Judul induk (tim):** *Pengembangan Sistem Informasi dan Analisis Data dalam Mendukung Digitalisasi Administrasi pada Yayasan Qorina KB/RA Al-Jihad.*
- **Sub judul bagian ini (EPD):** *Pengembangan Sistem Informasi PAUD Berbasis Web untuk Mendukung Penyajian Informasi dan Pendaftaran Online pada Yayasan Qorina KB/RA Al-Jihad.*
- **Pembagian kerja:**
  - **EPD (dokumen ini):** M. Sandy Bayu Utomo (NIM 246151029) — website profil, pendaftaran online, pembayaran, dashboard admin.
  - **SM (Science and Mathematics):** Ferlita Salsabila (NIM 246151027) — analisis dan pengelompokan **murid baru** (K-Prototypes) dari arsip pendaftaran 2015–2026; Muh Risky Ramadan (NIM 246152014) — analisis dan pengelompokan **absensi guru** (K-Means dibandingkan Agglomerative Clustering, evaluasi Silhouette Score).
- **Metode pengembangan:** Prototyping (analisis kebutuhan → prototipe → evaluasi bersama mitra → perbaikan → implementasi → pengujian).
- **Perancangan:** UML (use case, activity, ERD; class dan sequence diagram opsional).
- **Pengujian:** Black Box Testing dan User Acceptance Testing (UAT) dengan kuesioner ISO/IEC 9126 (target minimal 80%) serta sign-off mitra.
- **Dosen pembimbing:** belum ditetapkan. **Template UAT dari dosen:** belum diterima `[TERBUKA]`.

---

## 3. Tujuan Produk dan Ukuran Keberhasilan

**Tujuan:** menggantikan proses pendaftaran manual dengan alur online yang terstruktur, mengurangi data hilang/tidak konsisten, mempermudah rekap dan laporan akreditasi, serta mempermudah calon orang tua mendapat informasi dan mendaftar.

**Ukuran keberhasilan:**
1. Seluruh alur utama (bagian 9.1) dapat dijalankan tanpa formulir kertas untuk tahap pendaftaran awal.
2. Hasil UAT mencapai minimal 80% pada kuesioner ISO/IEC 9126 dan disetujui mitra (sign-off).
3. Admin dapat mengekspor rekap pendaftaran dan pembayaran ke Excel tanpa input ulang.
4. UX: orang tua dapat menyelesaikan pendaftaran tanpa bantuan; sedikit galat pada formulir; skor kegunaan baik pada UAT (opsional skala SUS). Target angka ditetapkan bersama dosen/mitra `[TERBUKA]`.

---

## 4. Pengguna dan Role

Sistem hanya memiliki **2 role**.

| Role (`users.role`) | Siapa sebenarnya | Hak utama |
| --- | --- | --- |
| `admin` | Kepala sekolah, staf tata usaha, dan guru yang bertugas jaga. Masing-masing punya **akun sendiri** dengan hak akses yang **sama**. | Mengelola konten (profil, galeri), pengaturan (kuota, biaya), verifikasi pembayaran dan pendaftaran, data siswa, pencatatan pembayaran transfer/tunai, dashboard, ekspor |
| `ortu` | Calon orang tua dan orang tua siswa | Melihat informasi, registrasi, membayar biaya formulir, mengisi formulir dan unggah dokumen, memantau status, membayar uang pangkal, daftar ulang |

Catatan:
- Karena guru jaga memakai akun `admin`, hak akses admin dipegang beberapa orang. Setiap aksi penting (verifikasi, pencatatan pembayaran) **wajib menyimpan pelaku dan waktu** (jejak audit).
- Orang tua hanya boleh melihat dan mengubah data miliknya sendiri.
- Apakah pengaturan penting (kuota, biaya, rekening) hanya boleh oleh kepala sekolah, atau boleh semua admin `[TERBUKA]`.
- Role-based access: orang tua tidak boleh mengakses URL menu admin (harus ditolak dan diarahkan kembali).

---

## 5. Konteks Proses Lama (Sebelum Sistem)

Alur manual yang digantikan: orang tua datang ke sekolah → mengambil formulir (membayar Rp20.000) → data dicatat di buku **Calon Murid** → formulir dan dokumen dikembalikan → pembayaran awal → data dipindah ke buku **Murid Baru** (semua kelompok dalam satu buku) → akhirnya dipindah ke **Buku Induk** saat akreditasi. Masalah: data tidak konsisten, hilang, pencarian sulit, rekap lama. Orang tua yang belum mengembalikan formulir diberi tahu kuota bila segera penuh, secara manual via WhatsApp pribadi.

Absensi guru sudah memakai mesin fingerprint, tetapi data diambil manual lewat flashdisk dan belum dimanfaatkan (ini wilayah bagian SM).

---

## 6. Ruang Lingkup

### 6.1 Dalam lingkup
- Website profil publik, informasi pendaftaran, dan galeri kegiatan.
- Pendaftaran online hybrid dengan gerbang biaya formulir Rp20.000.
- Verifikasi pembayaran dan data oleh admin, termasuk pemeriksaan kuota.
- Pengelolaan data siswa, pengelompokan usia, dan daftar ulang.
- Pencatatan pembayaran uang pangkal (lunas/cicilan; transfer/tunai).
- Pengaturan admin (tahun ajaran, kuota, nominal biaya, rekening, skema cicilan).
- Dashboard, integrasi hasil analisis data bagian SM, dan ekspor Excel/CSV.

### 6.2 Di luar lingkup
- Payment gateway atau pembayaran otomatis.
- Notifikasi WhatsApp otomatis. Tindak lanjut calon pendaftar tetap **manual oleh admin lewat WhatsApp pribadi**; sistem hanya menyediakan tautan tombol bantuan (`wa.me`).
- Tanda tangan basah/digital dan PDF formulir untuk diunduh.
- Form observasi/psikologi (diganti label kebutuhan khusus).
- Role selain `admin` dan `ortu`; akun guru sebagai pengguna terpisah.
- Digitalisasi data murid lama 2015–2026 dari buku (pekerjaan bagian SM).
- Aplikasi mobile native (cukup web responsif).
- Menjalankan analisis/clustering di dalam aplikasi (aplikasi hanya menampilkan hasilnya).

---

## 7. Keputusan yang Sudah Dikonfirmasi Mitra

| # | Topik | Keputusan mitra | Dampak pada sistem |
| --- | --- | --- | --- |
| 1 | Biaya formulir | Rp20.000 **tetap dipertahankan** sebagai biaya administrasi pendaftaran online | Pembayaran terpisah dari uang pangkal; dibayar di awal sebelum formulir lengkap terbuka |
| 2 | Tindak lanjut calon pendaftar | Admin menghubungi manual lewat WhatsApp pribadi | Tidak ada fitur notifikasi WA otomatis; cukup nomor WA orang tua yang bisa disalin/diklik admin |
| 3 | Verifikasi | Admin memvalidasi data dulu dan memberi tahu jika ada kesalahan | Status Perlu Perbaikan dengan catatan |
| 4 | Kriteria penerimaan | Semua anak diterima sampai kuota terpenuhi; mungkin tidak diterima jika kuota penuh | Tidak ada seleksi/skor; hanya pemeriksaan kuota |
| 5 | Berkas fisik | Tetap dibutuhkan meski unggah online | Proses hybrid; ada field `status_berkas_fisik` |
| 6 | Form observasi (form 8) | **Tidak dipakai.** Fungsinya hanya mengenali anak berkebutuhan khusus, diganti pilihan **Ya/Tidak** di langkah 1 formulir (Data Siswa) | Field `siswa.kebutuhan_khusus` |
| 7 | Tanda tangan | **Tidak diperlukan** karena formulir online; PDF formulir tidak perlu | Persetujuan cukup berupa centang |
| 8 | Alur pembayaran (lunas dan cicilan) | **Disetujui** sebagaimana diusulkan | Lihat 9.3 |
| 9 | Pembayaran tunai | Dicatat oleh guru yang bertugas jaga atau kepala sekolah | Akun `admin`; simpan `metode` dan `dicatat_oleh` |
| 10 | Pencocokan transfer | Admin mencocokkan mutasi rekening dengan bukti pembayaran untuk mencegah kesalahan/penipuan | Tahap verifikasi/konfirmasi wajib |
| 11 | Fitur kegiatan | Admin dapat menambah/menghapus kegiatan berupa foto/video (mengajar, menggambar, bermain) | Modul Kegiatan dan Galeri |
| 12 | Izin publikasi foto/video anak | Diurus pihak PAUD | Tanggung jawab admin/PAUD, bukan sistem |
| 13 | Perkiraan waktu verifikasi | Diurus admin; perkiraan sampai 24 jam pada hari guru bekerja (belum final) | Tampil sebagai teks perkiraan `[ASUMSI]` |
| 14 | Nomor WhatsApp dan jam layanan | Tersedia, akan dimasukkan kemudian | Nilai disimpan di pengaturan, bukan di kode |
| 15 | Logo | Tersedia; foto resmi akan diminta ke PAUD | Warna resmi belum ditanyakan |
| 16 | Perangkat orang tua | Kemungkinan ada yang memakai komputer/tablet | Web harus responsif penuh |
| 17 | Follow-up kuota | Admin memberi informasi kuota ke orang tua via WA pribadi | Kuota juga ditampilkan di halaman publik |

---

## 8. Fitur Fungsional

### Modul A — Website Profil dan Informasi Publik (tanpa login)
1. **Beranda dan Profil:** profil sekolah, visi-misi, program (KB 2–4 th, RA A 4–5 th, RA B 5–6 th).
2. **Informasi Pendaftaran:** persyaratan (termasuk berkas fisik yang diserahkan), biaya formulir dan uang pangkal, serta **status kuota per kelompok usia** yang tampil *sebelum* orang tua membayar biaya formulir.
3. **Galeri Kegiatan:** foto dan video kegiatan anak yang dikelola admin.
4. **Kontak:** alamat, telepon, lokasi (peta), nomor WhatsApp.

### Modul B — Pendaftaran Online dan Verifikasi (hybrid)
1. **Registrasi dan login** orang tua (nama, email, kata sandi).
2. **Gerbang biaya formulir (Rp20.000):** orang tua membayar dan mengunggah bukti. Admin mencocokkan bukti dengan mutasi rekening, lalu memverifikasi atau menolak (dengan catatan; orang tua mengunggah ulang). Formulir lengkap **terkunci** sampai pembayaran terverifikasi.
3. **Formulir pendaftaran online** (adaptasi formulir manual 8 halaman; rincian field di bagian 10) dengan wizard 4 langkah.
4. **Label kebutuhan khusus** Ya/Tidak pada langkah 1 (pengganti form observasi).
5. **Angket orang tua:** opsional; admin dapat mengaktifkan/menonaktifkan.
6. **Persetujuan:** centang kesanggupan mematuhi tata tertib dan ketentuan pembayaran (tanpa tanda tangan).
7. **Unggah dokumen** dengan jenis tetap: Akta Kelahiran, Kartu Keluarga, KTP Orang Tua/Wali, Pas Foto Siswa 3x4. Tampilkan pengingat bahwa berkas fisik tetap diserahkan ke sekolah.
8. **Verifikasi data oleh admin:** jika belum valid → **Perlu Perbaikan** dengan catatan; orang tua memperbaiki dan mengirim ulang.
9. **Pemeriksaan kuota:** jika data valid dan kuota kelompok tersedia → admin menetapkan **Diterima**. Jika kuota penuh → sistem **menampilkan peringatan** dan admin memutuskan (**Tidak Diterima (Kuota Penuh)** atau keputusan lain sesuai kebijakan yayasan) `[ASUMSI]`.
10. **Status berkas fisik:** admin mencatat Belum/Sudah Diserahkan.

### Modul C — Data Siswa dan Daftar Ulang
1. **Manajemen data siswa:** cari (nama/NIS), lihat, perbarui; menyimpan `nis` dan `kebutuhan_khusus`.
2. **Pengelompokan usia fleksibel:** riwayat kelompok per tahun ajaran tersimpan, tidak ditimpa (kelompok bukan identitas permanen siswa).
3. **Daftar ulang:** siswa lama mendaftar kembali pada tahun ajaran baru; dicatat sebagai riwayat pendaftaran baru (`pendaftaran.jenis = daftar_ulang`) yang terhubung ke data siswa. Data terisi otomatis dari tahun sebelumnya. Biaya/dokumen tambahan untuk daftar ulang `[TERBUKA]`.

### Modul D — Pembayaran
1. **Dua jenis pembayaran terpisah:** *Biaya Formulir* (Rp20.000, sekali, di awal) dan *Uang Pangkal* (setelah Diterima).
2. **Skema uang pangkal:** lunas atau cicilan (maksimal 6 bulan). Besaran dan jadwal cicilan mengikuti kesepakatan orang tua dan PAUD. Jadwal bulanan tetap atau bebas `[TERBUKA]`.
3. **Transfer:** orang tua mengunggah bukti; admin mencocokkan dengan mutasi rekening sebelum konfirmasi. Bukti tidak cocok → ditolak dengan catatan.
4. **Tunai:** diterima dan dicatat langsung di sistem oleh guru jaga/kepala sekolah (akun admin); simpan metode dan pencatat.
5. **Pemantauan:** sistem menghitung sisa pembayaran, menandai tagihan cicilan belum dibayar sesuai `periode_tagihan` dan `jatuh_tempo`, menyimpan riwayat per siswa. Penanda tampil di akun orang tua dan dashboard admin. Pengingat tetap disampaikan admin secara manual.
6. Kebijakan siswa yang tetap bersekolah padahal uang pangkal belum lunas `[TERBUKA]`.

### Modul E — Pengaturan dan Konten Admin
1. **Pengaturan pendaftaran:** tahun ajaran aktif, tombol buka/tutup pendaftaran, kuota per kelompok usia, nominal biaya formulir dan uang pangkal, jumlah maksimal cicilan, rekening tujuan transfer, aktif/nonaktif angket.
2. **Pembuatan tagihan** uang pangkal untuk siswa yang diterima.
3. **Pengelolaan konten profil:** teks profil, informasi pendaftaran, kontak, nomor WhatsApp dan jam layanan (lihat bagian 15).
4. **Pengelolaan kegiatan dan galeri:** admin menambah/menghapus (dan sebaiknya mengubah) kegiatan (judul, tanggal, deskripsi) beserta foto dan/atau video.

### Modul F — Dashboard, Integrasi Analisis, dan Ekspor
1. **Dashboard ringkasan:** jumlah pendaftar, status penerimaan, siswa per kelompok, status pembayaran, kuota tersisa, jumlah berkas fisik belum diserahkan.
2. **Integrasi bagian SM (hanya baca):** tabel ringkasan dan grafik sebaran hasil clustering **murid baru** dan (mengikuti proposal) hasil clustering **absensi guru** `[ASUMSI]`. Data diimpor dari CSV/JSON; aplikasi tidak menjalankan analisis. Data absensi guru bersifat sensitif, hanya terlihat oleh Admin.
3. **Rekapitulasi dan ekspor Excel/CSV:** rekap pendaftaran, siswa, dan pembayaran untuk laporan dan akreditasi.

### Ringkasan 10 fitur (Tabel 1.3.1 di Resume)
1 Website Profil · 2 Informasi Pendaftaran · 3 Pendaftaran Online · 4 Verifikasi Pendaftaran · 5 Pengelolaan Data Siswa · 6 Daftar Ulang · 7 Pembayaran · 8 Dashboard Admin · 9 Rekapitulasi dan Ekspor Excel · 10 Pengelolaan Kegiatan dan Galeri.

---

## 9. Alur dan Aturan Bisnis

### 9.1 Alur orang tua
1. Membuka website, melihat profil, galeri, informasi pendaftaran, dan kuota.
2. Registrasi dan login.
3. Membayar biaya formulir Rp20.000 dan mengunggah bukti. Jika **Ditolak** → unggah ulang.
4. Setelah **Terverifikasi**, mengisi formulir lengkap dan mengunggah dokumen.
5. Menunggu verifikasi data.
   - **Perlu Perbaikan** → memperbaiki dan mengirim ulang.
   - **Tidak Diterima (Kuota Penuh)** → alur selesai (tampilkan pesan empatik dan tombol hubungi sekolah).
6. **Diterima** → menyerahkan berkas fisik susulan ke sekolah.
7. Memilih skema uang pangkal (lunas/cicilan), membayar, dan mengunggah bukti (atau membayar tunai ke guru jaga/kepala sekolah).
8. Memantau status hingga **Lunas**.

### 9.2 Alur admin
1. Mengatur tahun ajaran, kuota, biaya, rekening.
2. Memverifikasi pembayaran biaya formulir (cocokkan mutasi rekening).
3. Memverifikasi data pendaftaran dan memeriksa kuota; menetapkan status.
4. Mencatat penyerahan berkas fisik.
5. Membuat tagihan uang pangkal; mengonfirmasi pembayaran transfer (cocokkan mutasi) atau mencatat pembayaran tunai.
6. Mengelola data siswa, pengelompokan usia, dan daftar ulang.
7. Mengelola kegiatan dan galeri.
8. Memantau dashboard dan mengekspor laporan.

### 9.3 Aturan bisnis (wajib dipatuhi implementasi)
1. Formulir pendaftaran lengkap **terkunci** sampai pembayaran biaya formulir berstatus *Terverifikasi*.
2. Biaya formulir dan uang pangkal adalah dua jenis pembayaran berbeda (`pembayaran.jenis`), jangan digabung.
3. Verifikasi pembayaran (formulir maupun uang pangkal) oleh admin **wajib** menyertakan pencocokan mutasi rekening untuk metode transfer.
4. Pembayaran tunai hanya dicatat oleh admin (bukan orang tua), dengan menyimpan `metode = tunai` dan `dicatat_oleh`.
5. Uang pangkal: orang tua memilih Lunas atau Cicilan. Cicilan maksimal 6 bulan. Setiap transaksi dicatat dan dikonfirmasi admin; sistem menghitung sisa. Status **Lunas** hanya jika seluruh uang pangkal terkonfirmasi.
6. Tagihan uang pangkal dibuat setelah pendaftaran berstatus **Diterima**.
7. Penerimaan hanya berdasar kuota. Jika kuota kelompok penuh, tampilkan peringatan kepada admin; keputusan akhir pada admin `[ASUMSI]`.
8. Pendaftaran bukan identitas permanen kelompok: perubahan kelompok pada tahun ajaran berikutnya membuat catatan baru tanpa menghapus riwayat.
9. Berkas fisik tetap wajib diserahkan; sistem hanya mencatat status penyerahannya.
10. Pembayaran yang sudah dikonfirmasi **tidak boleh dihapus**; koreksi dilakukan dengan catatan (jejak audit).
11. Orang tua hanya mengakses data miliknya. Dokumen identitas hanya bisa dilihat admin dan pemilik berkas.
12. Angket orang tua opsional; muncul hanya bila diaktifkan admin.
13. Bukti pembayaran yang ditolak harus disertai catatan alasan agar orang tua dapat memperbaiki.

### 9.4 Status baku (gunakan persis istilah ini)

| Objek | Nilai status |
| --- | --- |
| Pembayaran biaya formulir | Menunggu Verifikasi → Terverifikasi / Ditolak |
| Pendaftaran | Menunggu Pembayaran Formulir → Menunggu Verifikasi → Perlu Perbaikan → Diterima / Tidak Diterima (Kuota Penuh) |
| Pembayaran uang pangkal | Belum Bayar → Menunggu Konfirmasi Admin → Cicilan Berjalan → Lunas; atau Ditolak |
| Berkas fisik | Belum Diserahkan / Sudah Diserahkan |
| Metode pembayaran | Transfer / Tunai |

`[SARAN]` representasi di kode (enum string): `menunggu_pembayaran_formulir`, `menunggu_verifikasi`, `perlu_perbaikan`, `diterima`, `tidak_diterima_kuota_penuh`; formulir: `menunggu_verifikasi`, `terverifikasi`, `ditolak`; uang pangkal: `belum_bayar`, `menunggu_konfirmasi`, `cicilan_berjalan`, `lunas`, `ditolak`.

> Catatan konsistensi: ERD di Resume saat ini masih menulis `status (pending/verified)` pada tabel pembayaran. Selaraskan ke status baku di atas.

### 9.5 Diagram alur (Mermaid)

**Alur orang tua**

```mermaid
flowchart TD
    A[Buka website] --> B[Lihat profil, galeri, info dan kuota]
    B --> C[Registrasi atau Login]
    C --> D[Bayar biaya formulir Rp20.000 dan unggah bukti]
    D --> E{Admin cocokkan mutasi rekening}
    E -->|Tidak cocok| D
    E -->|Cocok| F[Isi formulir 4 langkah]
    F --> G[Unggah akta, KK, KTP, pas foto]
    G --> H[Tinjau dan kirim pendaftaran]
    H --> I{Admin verifikasi data}
    I -->|Perlu perbaikan| F
    I -->|Valid| J{Kuota kelompok tersedia}
    J -->|Penuh| K[Tidak Diterima Kuota Penuh, hubungi sekolah]
    J -->|Tersedia| L[Diterima]
    L --> M[Serahkan berkas fisik ke sekolah]
    L --> N[Pilih skema uang pangkal]
    N --> O[Bayar transfer atau tunai]
    O --> P{Admin cocokkan dan konfirmasi}
    P -->|Ditolak| O
    P -->|Cicilan berjalan| O
    P -->|Lunas| Q[Selesai, status Lunas]
```

**Alur admin**

```mermaid
flowchart TD
    A[Login Admin] --> B[Dashboard]
    B --> C[Pengaturan tahun ajaran, kuota, biaya]
    B --> D[Verifikasi pembayaran formulir]
    B --> E[Verifikasi data pendaftaran]
    B --> F[Pembayaran uang pangkal]
    B --> G[Data siswa dan daftar ulang]
    B --> H[Kegiatan dan galeri]
    B --> I[Analisis data dan ekspor]
    D --> D1{Sesuai mutasi rekening}
    D1 -->|Ya| D2[Verifikasi, formulir terbuka]
    D1 -->|Tidak| D3[Tolak dengan catatan]
    E --> E1{Data lengkap dan valid}
    E1 -->|Tidak| E2[Perlu Perbaikan dengan catatan]
    E1 -->|Ya| E3{Kuota tersedia}
    E3 -->|Ya| E4[Terima dan catat berkas fisik]
    E3 -->|Penuh| E5[Peringatan, admin memutuskan]
    F --> F1[Buat tagihan]
    F1 --> F2{Metode pembayaran}
    F2 -->|Transfer| F3[Cocokkan mutasi lalu konfirmasi]
    F2 -->|Tunai| F4[Catat tunai oleh guru jaga atau kepala sekolah]
    H --> H1[Tambah atau hapus foto dan video]
```

**Peta navigasi**

```mermaid
flowchart LR
    P[Publik] --> P1[Beranda]
    P --> P2[Profil]
    P --> P3[Program]
    P --> P4[Galeri Kegiatan]
    P --> P5[Info Pendaftaran]
    P --> P6[Kontak]
    P --> L[Masuk atau Daftar Akun]
    L --> O[Area Orang Tua]
    O --> O1[Beranda Saya]
    O --> O2[Pendaftaran]
    O2 --> O21[Bayar Biaya Formulir]
    O2 --> O22[Formulir 4 langkah]
    O2 --> O23[Status Pendaftaran]
    O --> O3[Pembayaran]
    O --> O4[Daftar Ulang]
    O --> O5[Akun dan Bantuan]
```

---

## 10. Formulir Pendaftaran Online (Rincian Field)

Sumber: formulir manual 8 halaman milik PAUD TAAM (KB/RA) Al-Jihad: (1) Formulir Pendaftaran, (2) Data Siswa – Identitas Siswa, (3–4) Data Siswa – Identitas Keluarga, (5) Angket, (6) Pernyataan Kesanggupan, (7) Tanda Terima Pendaftaran Siswa Baru, (8) Tanda Peserta (jadwal observasi; **tidak dipakai**).

| Bagian | Field | Tipe/Pilihan | Sumber (halaman formulir manual) |
| --- | --- | --- | --- |
| Data Orang Tua/Wali Pendaftar | Nama, alamat rumah, telepon, pekerjaan, alamat dan telepon kantor | Teks | 1 |
| Data Siswa – Identitas | Nama lengkap, nama panggilan, jenis kelamin, tempat dan tanggal lahir, alamat | Teks/Pilihan | 2 |
| Data Siswa – lanjutan | Anak ke-berapa dari berapa bersaudara, keadaan siswa (yatim/piatu/yatim piatu), warga negara, agama, bahasa sehari-hari, golongan darah, riwayat penyakit, imunisasi, tinggal bersama, asal sekolah dan alamat sekolah asal | Teks/Pilihan | 2 |
| **Label kebutuhan khusus** | Apakah anak berkebutuhan khusus: Ya/Tidak (di **langkah 1**, permintaan PAUD) | Pilihan | Keputusan mitra |
| Data Ayah Kandung | Nama, tempat tanggal lahir, alamat, telepon, hubungan siswa, warga negara, agama, pendidikan terakhir, jurusan, pekerjaan, status pekerjaan, jabatan, pangkat/golongan, nama dan alamat instansi, penghasilan per bulan (rentang), jumlah tanggungan | Teks/Pilihan/Dropdown | 2–3 |
| Data Ibu Kandung | (field sama seperti Ayah) | sama | 3 |
| Data Wali (kondisional) | Tampil hanya jika siswa tidak tinggal serumah dengan ayah/ibu; field sama | sama | 4 |
| Kelompok pendaftaran | KB / RA A / RA B | Dropdown | 1 dan 7 |
| Checklist dokumen | Unggah dengan jenis tetap: (1) Akta Kelahiran, (2) Kartu Keluarga, (3) KTP Orang Tua/Wali, (4) Pas Foto Siswa 3x4 | Upload (JPG/PNG/PDF) per jenis | 7 |
| Pernyataan kesanggupan | Centang mematuhi tata tertib, ketentuan pembayaran SPP, dan risiko pelanggaran (tanpa tanda tangan) | Checkbox | 6 |
| Angket orang tua (opsional, admin dapat aktif/nonaktif) | Sumber informasi sekolah, kesan terhadap sekolah, alasan memilih sekolah, harapan terhadap anak, pendapat soal biaya, kebutuhan antar-jemput, saran | Teks/Pilihan | 5 |

**Struktur wizard (UI):**
1. **Data Siswa** (termasuk pilihan kebutuhan khusus dan kelompok yang dipilih).
2. **Data Orang Tua/Wali** (ayah, ibu, wali kondisional; tombol *Samakan alamat dengan siswa*).
3. **Dokumen** (4 berkas).
4. **Tinjau dan Kirim** (ringkasan, angket opsional bila aktif, centang persetujuan).

Apakah kolom penghasilan orang tua dan angket wajib diisi `[TERBUKA]`. Pertanyaan sensitif (kebutuhan khusus, penghasilan) disertai satu kalimat alasan penggunaannya. Wording kebutuhan khusus yang disarankan: *Apakah anak memerlukan pendampingan khusus?* (Ya/Tidak) `[SARAN]`.

---

## 11. Model Data (ERD)

Tabel dan kolom berikut berasal dari Gambar 1.3.3 (ERD) di Resume. Nama kolom tetap seperti ini agar konsisten dengan dokumen.

| Tabel | Kolom |
| --- | --- |
| `users` | id_user (PK), nama, email, password, role (admin/ortu) |
| `orang_tua` | id_ortu (PK), id_user (FK), nama_ayah/ibu, pekerjaan, alamat, telp |
| `siswa` | id_siswa (PK), **nis**, id_ortu (FK), nama, ttl, jenis_kelamin, alamat, **kebutuhan_khusus** (Y/T) |
| `kelompok_usia` | id_kelompok (PK), nama (KB/RA A/RA B), rentang_usia, **kuota** |
| `pendaftaran` | id_pendaftaran (PK), id_siswa (FK), id_kelompok (FK), tahun_ajaran, status, jenis (baru/daftar_ulang), **status_berkas_fisik** (Y/T) |
| `dokumen_persyaratan` | id_dokumen (PK), id_pendaftaran (FK), jenis_dokumen, file_path |
| `pembayaran` | id_bayar (PK), id_pendaftaran (FK), **jenis** (formulir/uang_pangkal), nominal, cicilan_ke, **periode_tagihan**, **jatuh_tempo**, **metode** (transfer/tunai), bukti_bayar, **dicatat_oleh** (FK users), status |
| `kegiatan` | id_kegiatan (PK), id_admin (FK users), judul, tanggal, deskripsi |
| `kegiatan_media` | id_media (PK), id_kegiatan (FK), tipe (foto/video), file_url, urutan |

**Relasi:** `users` 1–1 `orang_tua`; `orang_tua` 1–N `siswa`; `siswa` 1–N `pendaftaran`; `kelompok_usia` 1–N `pendaftaran`; `pendaftaran` 1–N `dokumen_persyaratan`; `pendaftaran` 1–N `pembayaran`; `users` (admin) 1–N `kegiatan`; `kegiatan` 1–N `kegiatan_media`.

**Hal yang belum ada di ERD dan perlu ditambahkan saat implementasi `[SARAN]`:**
- Tabel **pengaturan** (key–value atau satu baris): tahun_ajaran_aktif, pendaftaran_dibuka, biaya_formulir, biaya_uang_pangkal, maks_cicilan, rekening (bank, nomor, nama), nomor_whatsapp, jam_layanan, angket_aktif.
- Penyimpanan data orang tua/wali yang lebih rinci (ayah, ibu, wali) sesuai field di bagian 10 (kolom tambahan atau tabel relasi terpisah).
- Penyimpanan catatan admin pada penolakan/perbaikan (kolom catatan pada pendaftaran dan pembayaran).
- Penyimpanan jawaban angket (bila diaktifkan).
- Kolom pencatat/waktu verifikasi (`diverifikasi_oleh`, `diverifikasi_pada`) untuk jejak audit.
- Penyimpanan hasil impor analisis bagian SM (atau pembacaan langsung dari file CSV/JSON).

**Catatan desain:**
- `pendaftaran` mencatat setiap pendaftaran baru maupun daftar ulang per tahun ajaran, sehingga riwayat kelompok tidak tertimpa.
- `pembayaran` dipakai untuk dua jenis (`formulir` dan `uang_pangkal`). Untuk `formulir`, `cicilan_ke` dan `periode_tagihan` boleh kosong.
- NIS: siapa yang menerbitkan dan kapan `[TERBUKA]` (field ditambahkan oleh pengembang, belum dikonfirmasi mitra).

---

## 12. Tech Stack dan Arsitektur

- **Backend:** Laravel (PHP) dan MySQL (diputuskan oleh pengembang dengan alasan sudah dipelajari dasar HTML/CSS/JavaScript/MySQL dan fitur saling terkait; pengembang sambil belajar Laravel).
- **Frontend:** Blade + Tailwind CSS. `[SARAN]` Alpine.js untuk interaksi ringan (menu, modal, stepper); Livewire opsional untuk wizard agar draf tersimpan tanpa muat ulang.
- **Autentikasi:** `[SARAN]` Laravel Breeze (atau setara). Dua role dengan middleware pembatas akses (`admin`, `ortu`).
- **Panel admin:** dibangun manual dengan Blade, atau `[SARAN]` paket panel admin (mis. Filament) untuk mempercepat CRUD; keputusan mempertimbangkan kurva belajar.
- **Ekspor Excel:** `[SARAN]` paket Maatwebsite/Excel.
- **Penyimpanan berkas:** disk privat Laravel untuk dokumen identitas dan bukti bayar; disk publik hanya untuk foto/video galeri.
- **Validasi:** dua lapis (peramban untuk umpan balik cepat, server untuk keamanan). Gunakan prepared statement/Eloquent (hindari SQL injection).
- **Hosting dan domain:** belum ditentukan `[TERBUKA]`; pencadangan data juga belum dibahas.
- **Pendekatan komponen UI:** komponen Blade yang dapat dipakai ulang (tombol, kartu, badge status, stepper, kolom isian, kotak unggah); **token desain** (warna, ukuran huruf, jarak) diatur terpusat di konfigurasi Tailwind.

---

## 13. Rancangan UI/UX

Fokus utama: **orang tua/wali**. Tujuan UX: orang tua dapat mendaftarkan anak dari awal sampai pembayaran tanpa bantuan, dari smartphone, dan selalu tahu *apa statusnya* serta *apa langkah berikutnya*.

**Asumsi pengguna orang tua** (belum divalidasi): sebagian besar membuka lewat smartphone, sering sambil mengurus anak, kemahiran teknologi beragam, koneksi tidak selalu stabil, terbiasa dengan WhatsApp; sebagian mungkin memakai komputer/tablet.

### 13.1 Prinsip desain
1. **Mobile-first** (mulai dari lebar 360 px, lalu tablet dan desktop).
2. **Satu tugas per layar**, satu tombol utama yang jelas.
3. **Status selalu terlihat.** Karena notifikasi hanya di dalam website, layar pertama setelah login harus menjawab: sudah sampai mana dan apa langkah berikutnya.
4. **Bahasa sehari-hari yang sopan** (*Bapak/Ibu*), tanpa istilah teknis (*Unggah bukti pembayaran*, bukan *Upload attachment*).
5. **Mudah dimaafkan:** simpan draf otomatis, galat dijelaskan cara memperbaikinya, konfirmasi sebelum tindakan penting.
6. **Hangat tapi bersih:** ramah anak lewat warna dan foto kegiatan asli, bukan ornamen berlebihan.
7. **Ringan** pada HP menengah dan koneksi biasa.

### 13.2 Navigasi

| Konteks | Desktop | Mobile |
| --- | --- | --- |
| Publik | Menu atas: Beranda, Profil, Program, Galeri, Pendaftaran, Kontak; tombol **Daftar Sekarang** dan **Masuk** di kanan | Logo, tombol **Daftar** terlihat, menu hamburger berisi 6 item yang sama |
| Orang tua | Menu atas: Beranda Saya, Pendaftaran, Pembayaran, Akun | **Bilah menu bawah** 4 ikon + label: Beranda, Daftar, Bayar, Akun |
| Formulir | Stepper di atas, tombol Kembali/Lanjut | Indikator *Langkah n dari 4*, tombol Lanjut lebar penuh di bawah |

Aturan navigasi:
- Maksimal 5 item menu utama; label berupa kata biasa, bukan singkatan; ikon selalu disertai teks.
- Menu aktif jelas (warna dan penebalan).
- Tombol **Kembali** selalu ada pada alur bertahap; *Simpan dan lanjutkan nanti* tersedia pada formulir.
- Tombol **Butuh bantuan? Chat WhatsApp** (tautan `wa.me` ke nomor sekolah, bukan otomatis) ada di Beranda Saya, Formulir, dan Pembayaran.
- Pengguna belum login yang menekan **Daftar Sekarang** diarahkan ke Registrasi, lalu dikembalikan ke langkah tujuan setelah login.

### 13.3 Peta situs

- **Publik (tanpa login):** Beranda · Profil · Program (KB, RA A, RA B) · Galeri Kegiatan (daftar → detail) · Info Pendaftaran · Kontak · Masuk/Daftar Akun
- **Orang tua (login):** Beranda Saya · Pendaftaran (Bayar Biaya Formulir → Formulir 4 langkah → Tinjau dan Kirim → Status Pendaftaran) · Pembayaran (uang pangkal, tagihan, unggah bukti, riwayat) · Daftar Ulang · Akun dan Bantuan (profil, ganti kata sandi, FAQ, hubungi sekolah)
- **Admin:** lihat 13.9 dan bagian 15.

### 13.4 Daftar layar dan spesifikasi

**Area publik**

| Layar | Tujuan | Isi utama | Catatan UX |
| --- | --- | --- | --- |
| Beranda | Kesan pertama dan dorongan mendaftar | Judul dan tombol Daftar, 3 kelompok usia, ringkasan kuota dan biaya, cuplikan galeri, kontak | Tombol Daftar terlihat tanpa menggulir; foto kegiatan asli |
| Profil | Membangun kepercayaan | Tentang sekolah, visi-misi, akreditasi | Paragraf pendek, subjudul jelas |
| Program | Menjelaskan KB, RA A, RA B | Kartu per kelompok: usia, naungan Dinas Pendidikan/Kemenag | Bahasa non-teknis |
| Galeri Kegiatan | Menunjukkan aktivitas anak | Grid kartu kegiatan, lalu detail foto/video | Muat bertahap, thumbnail ringan, video dimuat saat diklik |
| Info Pendaftaran | Menjawab pertanyaan sebelum mendaftar | Syarat dan berkas, biaya, kuota, alur 5 langkah, daftar berkas fisik | Alur visual bernomor; kuota berlabel jelas |
| Kontak | Memudahkan menghubungi | Alamat, peta, tombol WhatsApp dan telepon | Tombol sentuh besar |

**Area orang tua**

| Layar | Tujuan | Isi utama | Catatan UX |
| --- | --- | --- | --- |
| Daftar Akun / Masuk | Masuk dengan mudah | Nama, email, kata sandi; tampilkan kata sandi; lupa kata sandi | Hanya field yang perlu; galat di dekat field |
| **Beranda Saya** | Menjawab *sudah sampai mana* | Kartu status besar, daftar langkah bercentang, **satu** tombol Langkah Berikutnya, tombol bantuan | Layar terpenting; harus dipahami dalam 5 detik |
| Bayar Biaya Formulir | Membayar Rp20.000 | Nominal, rekening tujuan dengan tombol Salin, unggah bukti | Bukti dapat langsung dari kamera |
| Formulir (wizard) | Mengisi data | 4 langkah (bagian 10) | Draf otomatis, validasi di tempat |
| Unggah Dokumen | Mengumpulkan 4 dokumen | Kartu per dokumen: Akta, KK, KTP, Pas Foto | Pratinjau, status per dokumen, contoh foto benar |
| Tinjau dan Kirim | Memeriksa sebelum kirim | Ringkasan data, tombol Ubah per bagian, centang persetujuan | Tanpa tanda tangan |
| Status Pendaftaran | Memantau hasil | Stepper proses, status, catatan admin, langkah berikutnya | Bahasa empatik saat tidak diterima |
| Pembayaran Uang Pangkal | Memilih skema dan membayar | Lunas/Cicilan, total, sisa, jadwal, unggah bukti, riwayat | Sisa pembayaran paling menonjol |
| Daftar Ulang | Mendaftar kembali | Data terisi otomatis dari tahun sebelumnya, konfirmasi | Hanya minta data yang berubah |
| Akun dan Bantuan | Mengelola akun | Profil, ganti kata sandi, FAQ singkat, WhatsApp sekolah | FAQ memuat berkas fisik dan cara bayar |

**Alur utama orang tua (ringkas):** 1 Mencari informasi → 2 Membuat akun → 3 Bayar biaya formulir → 4 Menunggu verifikasi → 5 Isi formulir → 6 Unggah dokumen → 7 Tinjau dan kirim → 8 Hasil verifikasi → 9 Berkas fisik dan uang pangkal → 10 Memantau pembayaran.

**Kondisi khusus yang wajib punya layar sendiri:** bukti bayar formulir ditolak, formulir perlu perbaikan, kuota penuh, pembayaran ditolak, dan sesi login habis saat mengisi formulir (draf tetap aman).

### 13.5 Panduan formulir (paling kritis)
- Label selalu di atas kolom (bukan hanya placeholder), satu kolom di mobile, tinggi kolom sekitar 48 px.
- Jenis papan ketik sesuai isi (angka untuk telepon, pemilih tanggal untuk tanggal lahir); pilihan ringkas memakai tombol pilihan/dropdown, bukan mengetik.
- Validasi saat meninggalkan kolom dengan pesan membantu, contoh: *Tanggal lahir belum terisi. Pilih tanggal lahir anak.*
- **Simpan draf otomatis** dan tombol *Simpan dan lanjutkan nanti*; saat kembali, langsung ke langkah terakhir.
- Kolom opsional diberi tanda *(boleh dikosongkan)*.
- **Unggah dokumen:** tombol *Ambil Foto* langsung dari kamera, pratinjau, kompresi otomatis agar tidak melebihi batas ukuran, indikator kemajuan, tombol *Coba lagi*, dan contoh foto dokumen yang jelas.
- Layar sukses berisi: *Pendaftaran terkirim*, apa yang terjadi berikutnya, dan pengingat menyiapkan berkas fisik.

### 13.6 Sistem desain visual

**Warna** (palet final menyesuaikan warna resmi yayasan yang belum ditanyakan `[TERBUKA]`; kontras teks dan latar diuji minimal 4,5:1):

| Peran | Warna usulan | Pemakaian |
| --- | --- | --- |
| Utama | Hijau `#2E7D32` | Tombol utama, tautan, menu aktif |
| Hijau muda | `#EAF6EC` | Latar kartu, badge sukses |
| Latar | Putih krem `#FAFAF7` | Latar halaman |
| Aksen hangat | Oranye `#B45309` | Status menunggu, penanda perhatian |
| Teks | `#1F2937` (utama), `#6B7280` (sekunder) | Teks |
| Galat | Merah lembut (hanya galat nyata) | Bukti ditolak, galat validasi |
| Netral | Abu | Status "Tidak Diterima (Kuota Penuh)" (jangan merah) |

**Tipografi dan tata letak:**
- Huruf sans-serif bulat dan ramah: judul Poppins atau Nunito; isi Nunito Sans atau Inter; cadangan font sistem.
- Isi **minimal 16 px** (16–18 px di mobile); judul 24–32 px; tinggi baris 1,5–1,6.
- Kisi 8 px, sudut membulat 12–16 px, bayangan tipis, ruang lega.
- Lebar bacaan maksimal sekitar 70 karakter; satu kolom di mobile.

**Komponen:** tombol utama (tinggi minimal 48 px, lebar penuh di mobile), tombol sekunder/teks, kolom isian, pilihan, pemilih tanggal, kartu, **badge status** (ikon + teks), **stepper**, banner informasi/peringatan, kotak unggah, keadaan kosong dengan penjelasan, pemuat (loading/skeleton), notifikasi singkat (toast), dialog konfirmasi. Ikon dari satu pustaka konsisten (mis. Lucide atau Heroicons) dan selalu disertai teks.

**Gambar dan konten:** foto kegiatan asli sekolah; kompres dan format ringan; video dimuat hanya saat diklik. **Izin foto anak** diurus pihak PAUD sebelum publikasi.

### 13.7 Status dan teks antarmuka (microcopy untuk orang tua)

| Status | Teks untuk orang tua | Warna dan ikon | Tombol berikutnya |
| --- | --- | --- | --- |
| Menunggu Pembayaran Formulir | Silakan bayar biaya formulir Rp20.000 untuk mulai mengisi pendaftaran. | Oranye, dompet | Bayar Biaya Formulir |
| Biaya formulir: Menunggu Verifikasi | Pembayaran Anda sedang kami periksa. [perkiraan sampai 24 jam di hari kerja, belum final] | Oranye, jam | Lihat Bukti Saya |
| Biaya formulir: Terverifikasi | Pembayaran diterima. Silakan isi formulir pendaftaran. | Hijau, centang | Isi Formulir |
| Biaya formulir: Ditolak | Bukti pembayaran belum sesuai. Mohon unggah ulang bukti yang jelas. (disertai catatan admin) | Merah lembut, tanda seru | Unggah Ulang Bukti |
| Pendaftaran: Menunggu Verifikasi | Data pendaftaran sedang diperiksa oleh sekolah. | Oranye, jam | (tidak ada) |
| Pendaftaran: Perlu Perbaikan | Ada data yang perlu diperbaiki. Lihat catatan dari sekolah. | Kuning, pensil | Perbaiki Data |
| Pendaftaran: Diterima | Selamat, putra/putri Bapak/Ibu diterima. Langkah berikutnya: serahkan berkas fisik dan pilih pembayaran uang pangkal. | Hijau, centang | Pilih Pembayaran |
| Pendaftaran: Tidak Diterima (Kuota Penuh) | Mohon maaf, kuota kelompok ini sudah penuh. Silakan hubungi sekolah untuk informasi lebih lanjut. | Abu netral | Hubungi Sekolah |
| Uang pangkal: Menunggu Konfirmasi Admin | Bukti pembayaran Anda sedang kami cocokkan. | Oranye | (tidak ada) |
| Uang pangkal: Cicilan Berjalan | Pembayaran berjalan. Sisa: Rp[nominal]. | Hijau muda | Unggah Bukti Berikutnya |
| Uang pangkal: Lunas | Pembayaran lunas. Terima kasih. | Hijau, centang | Lihat Riwayat |
| Uang pangkal: Ditolak | Bukti pembayaran belum cocok. Mohon hubungi sekolah atau unggah ulang. | Merah lembut | Unggah Ulang |

Gaya bahasa: sopan dan hangat, kalimat pendek, sebutkan *apa yang terjadi* dan *apa yang perlu dilakukan*; galat tidak menyalahkan pengguna (mis. *Ukuran foto terlalu besar. Kami kecilkan otomatis, silakan coba lagi*). Warna tidak boleh menjadi satu-satunya penanda status.

### 13.8 Responsif, performa, aksesibilitas
- Titik patah: 360 px (target minimum), 768 px, 1024 px ke atas.
- Gambar ringan dengan ukuran berbeda per perangkat, *lazy loading*, thumbnail galeri; video tidak diputar otomatis.
- Tailwind dibangun dengan pembersihan kelas tak terpakai; minimalkan JavaScript.
- Koneksi tidak stabil: indikator kemajuan unggah, tombol coba lagi, draf tersimpan.
- Target kinerja ditetapkan dan diukur (mis. Lighthouse) saat pengujian.
- Kontras minimal 4,5:1; status tidak hanya dengan warna; area sentuh 44–48 px; semua kolom berlabel; fokus papan ketik terlihat dan urutan tab logis; teks alternatif pada foto galeri; tampilan rapi hingga zoom 200%; bahasa Indonesia sederhana tanpa singkatan yang tidak dijelaskan.

### 13.9 Antarmuka admin (ringkas)
Admin dirancang efisien, bukan indah, dan harus nyaman dipakai guru jaga dari HP/tablet.
- **Desktop:** sidebar kiri (Dashboard, Pendaftaran, Data Siswa, Pembayaran, Kegiatan, Analisis Data, Rekapitulasi, Pengaturan).
- **Mobile/tablet:** menu ringkas dan tombol cepat **Catat Pembayaran Tunai** (3 langkah: pilih siswa, isi nominal, simpan).
- **Daftar pendaftaran/pembayaran:** tabel dengan filter status, pencarian nama/NIS, aksi cepat (Verifikasi, Tolak dengan catatan).
- **Pencocokan mutasi:** layar verifikasi menampilkan bukti bayar dan nominal berdampingan.
- **Peringatan kuota** jelas saat admin menerima pendaftar pada kelompok yang penuh.
- **Dashboard:** kartu ringkasan (pendaftar, menunggu verifikasi, kuota, status pembayaran), daftar tugas hari ini, area hasil analisis SM (hanya baca).
- **Galeri:** unggah banyak foto sekaligus, pratinjau, hapus dengan konfirmasi.

Spesifikasi layar admin yang lebih lengkap (Dashboard, Verifikasi Data, Konfirmasi Pembayaran Uang Pangkal, Data Siswa, Pengaturan, Konten Profil, Analisis SM, Rekapitulasi) belum dibuat `[TERBUKA]`.

### 13.10 Mockup yang sudah ada
Mockup awal berupa 4 layar di satu canvas (bukan desain final): (1) Beranda/Website Profil, (2) Pendaftaran Online (stepper 4 langkah, ditampilkan langkah Data Siswa), (3) Status Pendaftaran (sisi orang tua, termasuk kartu tagihan cicilan), (4) Dashboard Admin (sidebar, kartu ringkasan, tabel pendaftaran terbaru, grafik cluster SM). Memakai hijau `#2E7D32` dan aksen oranye. Semua angka di mockup hanya contoh ilustratif. Perlu diperbarui: langkah bayar biaya formulir, label kebutuhan khusus, dan layar galeri.

---

## 14. Wireframe ASCII

Acuan tata letak, bukan desain visual. Ukuran mobile dianggap 360 px; layar admin dan Beranda Saya versi desktop ditandai. Teks dalam `[ ]` adalah tombol/komponen, `( )` catatan, dan `[n]`/`[nama]`/`[tgl]` isian contoh. Semua angka dinamis (kuota, biaya, rekening, nomor WhatsApp, jam layanan) berasal dari pengaturan, bukan tetap; layout harus tetap rapi bila angkanya panjang atau kosong. Wireframe dipakai sebagai referensi untuk membuat desain (mis. di Google Stitch), lihat 14.17.

### 14.1 Beranda publik (mobile)

```text
+------------------------------------------+
| [LOGO] Al-Jihad        [Daftar] [=]      |
+------------------------------------------+
| KB & RA Terakreditasi                    |
| Tumbuh Kembang Ceria                     |
| Bersama Qorina KB/RA Al-Jihad            |
|                                          |
| [         Daftar Sekarang          ]     |
| [          Lihat Program           ]     |
|                                          |
| +--------------------------------------+ |
| | [ FOTO KEGIATAN ANAK ]               | |
| |                                      | |
| |                                      | |
| +--------------------------------------+ |
+------------------------------------------+
| Kelompok Usia                            |
| +--------------------------------------+ |
| | KB   | 2-4 th | Sisa kuota: n        | |
| | RA A | 4-5 th | Sisa kuota: n        | |
| | RA B | 5-6 th | Sisa kuota: n        | |
| +--------------------------------------+ |
+------------------------------------------+
| Alur Pendaftaran                         |
| 1 Akun > 2 Bayar > 3 Isi > 4 Cek         |
|  > 5 Uang pangkal  [Lihat detail]        |
+------------------------------------------+
| Galeri Kegiatan     [Lihat semua]        |
| +--------------------------------------+ |
| | [foto]    [foto]    [foto]           | |
| +--------------------------------------+ |
+------------------------------------------+
| Alamat | WhatsApp | Peta                 |
+------------------------------------------+
```

### 14.2 Info Pendaftaran (mobile)

```text
+------------------------------------------+
| [<] Info Pendaftaran     [Daftar]        |
+------------------------------------------+
| Sisa Kuota                               |
| +--------------------------------------+ |
| | KB   2-4 th    sisa n dari n         | |
| | RA A 4-5 th    sisa n dari n         | |
| | RA B 5-6 th    sisa n dari n         | |
| +--------------------------------------+ |
| Biaya                                    |
| +--------------------------------------+ |
| | Biaya formulir     Rp20.000          | |
| | Uang pangkal    Rp [nominal]         | |
| | Cicilan maks. 6 bulan                | |
| +--------------------------------------+ |
| Syarat Dokumen                           |
| [v] Akta Kelahiran  [v] Kartu Keluarga   |
| [v] KTP Orang Tua  [v] Pas Foto 3x4      |
| (berkas fisik tetap diserahkan)          |
+------------------------------------------+
| Alur: Akun > Bayar > Isi > Cek > Bayar   |
|                                          |
| [         Daftar Sekarang          ]     |
| [          Chat WhatsApp           ]     |
+------------------------------------------+
```

### 14.3 Daftar Akun / Masuk (mobile)

```text
+------------------------------------------+
| [<] Masuk atau Daftar                    |
+------------------------------------------+
| [ Masuk ]  [ Daftar Akun ]  (tab)        |
|                                          |
| Nama lengkap                             |
| [__________________________]             |
| Email                                    |
| [__________________________]             |
| Kata sandi              [Tampilkan]      |
| [__________________________]             |
| (min. 8 karakter)                        |
|                                          |
| [            Buat Akun             ]     |
| Sudah punya akun? Masuk                  |
| Lupa kata sandi?                         |
+------------------------------------------+
```

### 14.4 Beranda Saya (mobile)

```text
+------------------------------------------+
| [LOGO] Beranda Saya          [Bantuan]   |
+------------------------------------------+
| Halo, Bapak/Ibu [Nama]                   |
| +--------------------------------------+ |
| | STATUS PENDAFTARAN                   | |
| | (!) Menunggu verifikasi bayar        | |
| | Sedang kami periksa. Perkiraan       | |
| | sampai 24 jam di hari kerja.         | |
| +--------------------------------------+ |
| Langkah Pendaftaran                      |
| [v] 1 Buat akun                          |
| [v] 2 Bayar biaya formulir               |
| [ ] 3 Isi formulir                       |
| [ ] 4 Unggah dokumen                     |
| [ ] 5 Tinjau & kirim                     |
| [ ] 6 Pembayaran uang pangkal            |
|                                          |
| [        Langkah Berikutnya        ]     |
| Butuh bantuan? [Chat WhatsApp]           |
+------------------------------------------+
| Beranda | Daftar | Bayar | Akun          |
+------------------------------------------+
```

### 14.5 Bayar Biaya Formulir (mobile)

```text
+------------------------------------------+
| [<] Bayar Biaya Formulir                 |
+------------------------------------------+
| Langkah 1 dari 2                         |
|                                          |
| +--------------------------------------+ |
| | Biaya formulir                       | |
| | Rp20.000                             | |
| +--------------------------------------+ |
| Transfer ke:                             |
| +--------------------------------------+ |
| | Bank [nama]                          | |
| | No. rek [nomor]    [Salin]           | |
| | a.n. [nama rekening]                 | |
| +--------------------------------------+ |
| Unggah bukti pembayaran                  |
| +--------------------------------------+ |
| | [ Ambil Foto ]  [ Pilih File ]       | |
| | (JPG/PNG/PDF, maks. 2 MB)            | |
| +--------------------------------------+ |
|                                          |
| [        Kirim Bukti Bayar         ]     |
| Butuh bantuan? [Chat WhatsApp]           |
+------------------------------------------+
```

### 14.6 Formulir langkah 1: Data Siswa (mobile)

Pertanyaan kebutuhan khusus ada di langkah 1, sesuai permintaan PAUD.

```text
+------------------------------------------+
| [<] Formulir Pendaftaran                 |
+------------------------------------------+
| Langkah 1 dari 4: Data Siswa             |
| [##--------]  25%                        |
|                                          |
| Nama lengkap                             |
| [__________________________]             |
| Nama panggilan (boleh kosong)            |
| [__________________________]             |
| Jenis kelamin                            |
| ( ) Laki-laki   ( ) Perempuan            |
| Tanggal lahir                            |
| [ dd / mm / yyyy        ]                |
| Kelompok yang dipilih                    |
| [ KB / RA A / RA B     v ]               |
| Apakah anak memerlukan                   |
| pendampingan khusus?                     |
| ( ) Ya   ( ) Tidak                       |
| (i) Hanya untuk persiapan sekolah        |
|                                          |
| [Simpan & lanjut nanti]                  |
| [              Lanjut              ]     |
+------------------------------------------+
```

### 14.7 Formulir langkah 3: Unggah Dokumen (mobile)

```text
+------------------------------------------+
| [<] Formulir Pendaftaran                 |
+------------------------------------------+
| Langkah 3 dari 4: Dokumen                |
| [######----]  75%                        |
|                                          |
| +--------------------------------------+ |
| | Akta Kelahiran           [v]         | |
| | [foto kecil]  [Ganti] [Hapus]        | |
| +--------------------------------------+ |
| +--------------------------------------+ |
| | Kartu Keluarga           [v]         | |
| | [foto kecil]  [Ganti] [Hapus]        | |
| +--------------------------------------+ |
| +--------------------------------------+ |
| | KTP Orang Tua/Wali       [ ]         | |
| | [Ambil Foto]  [Pilih File]           | |
| | Lihat contoh foto yang benar         | |
| +--------------------------------------+ |
| +--------------------------------------+ |
| | Pas Foto Siswa 3x4       [ ]         | |
| | [Ambil Foto]  [Pilih File]           | |
| +--------------------------------------+ |
| (i) Berkas fisik tetap diserahkan        |
|                                          |
| [Kembali]                                |
| [              Lanjut              ]     |
+------------------------------------------+
```

### 14.8 Tinjau dan Kirim (mobile)

```text
+------------------------------------------+
| [<] Tinjau dan Kirim                     |
+------------------------------------------+
| Langkah 4 dari 4                         |
| [##########] 100%                        |
| +--------------------------------------+ |
| | Data Siswa                [Ubah]     | |
| | Nama, tgl lahir, kelompok            | |
| +--------------------------------------+ |
| +--------------------------------------+ |
| | Data Orang Tua            [Ubah]     | |
| | Ayah, Ibu, Wali                      | |
| +--------------------------------------+ |
| +--------------------------------------+ |
| | Dokumen                   [Ubah]     | |
| | 4 dari 4 terunggah                   | |
| +--------------------------------------+ |
| [ ] Saya menyetujui tata tertib dan      |
|     ketentuan pembayaran sekolah         |
|                                          |
| [        Kirim Pendaftaran         ]     |
| (tanpa tanda tangan)                     |
+------------------------------------------+
```

### 14.9 Status Pendaftaran: Diterima (mobile)

```text
+------------------------------------------+
| [<] Status Pendaftaran                   |
+------------------------------------------+
| +--------------------------------------+ |
| | (v) DITERIMA                         | |
| | Selamat, [Nama Anak] diterima        | |
| | di kelompok [KB].                    | |
| +--------------------------------------+ |
| Langkah berikutnya                       |
| 1 Serahkan berkas fisik ke sekolah       |
|  (akta, KK, KTP ortu, pas foto)          |
| 2 Pilih pembayaran uang pangkal          |
|                                          |
| [         Pilih Pembayaran         ]     |
+------------------------------------------+
| Riwayat Status                           |
| * [tgl] Pendaftaran dikirim              |
| * [tgl] Data diverifikasi                |
| * [tgl] Diterima                         |
+------------------------------------------+
```

### 14.10 Pembayaran Uang Pangkal (mobile)

```text
+------------------------------------------+
| [<] Pembayaran Uang Pangkal              |
+------------------------------------------+
| Pilih skema                              |
| ( ) Lunas      (o) Cicilan               |
| Cicilan: [ 3 ] bulan  (maks. 6)          |
|                                          |
| +--------------------------------------+ |
| | Total uang pangkal  Rp [total]       | |
| | Sudah dibayar       Rp [nominal]     | |
| | SISA                Rp [sisa]        | |
| +--------------------------------------+ |
| Jadwal / Riwayat                         |
| +--------------------------------------+ |
| | Cicilan 1  [tgl]  Rp [n]  Lunas (v)  | |
| | Cicilan 2  [tgl]  Rp [n]  Menunggu   | |
| | Cicilan 3  [tgl]  Rp [n]  Belum      | |
| +--------------------------------------+ |
|                                          |
| [     Unggah Bukti Pembayaran      ]     |
| Bayar tunai? Hubungi guru jaga           |
+------------------------------------------+
```

### 14.11 Galeri Kegiatan (mobile)

```text
+------------------------------------------+
| [LOGO] Galeri Kegiatan        [=]        |
+------------------------------------------+
| [Semua] [Belajar] [Bermain] [Seni]       |
| +--------------------------------------+ |
| | [ foto utama kegiatan ]              | |
| | Menggambar Bersama   [tgl]           | |
| +--------------------------------------+ |
| +--------------------------------------+ |
| | [ foto kegiatan ]  [ video ]         | |
| | Bermain di Halaman    [tgl]          | |
| +--------------------------------------+ |
| +--------------------------------------+ |
| | [ foto kegiatan ]                    | |
| | Belajar Mengenal Huruf [tgl]         | |
| +--------------------------------------+ |
| [        Muat lebih banyak         ]     |
+------------------------------------------+
```

### 14.12 Beranda Saya (desktop)

Pada desktop, konten dipusatkan dengan lebar maksimal sekitar 960 px dan menu berpindah dari bilah bawah ke menu atas.

```text
+--------------------------------------------------------------------------------------+
| [LOGO] Al-Jihad      Beranda | Pendaftaran | Pembayaran | Akun        [Nama v]       |
+--------------------------------------------------------------------------------------+
| Halo, Bapak/Ibu [Nama]                                                               |
| +----------------------------------------------------------------------------------+ |
| | STATUS: (v) Diterima. Serahkan berkas fisik dan pilih pembayaran uang pangkal    | |
| | Langkah berikutnya:   [ Pilih Pembayaran ]                                       | |
| +----------------------------------------------------------------------------------+ |
|                                                                                      |
| +------ Langkah Pendaftaran ------+   +------ Bantuan ------------------+            |
| | [v] 1 Buat akun                 |   | Butuh bantuan?                  |            |
| | [v] 2 Bayar biaya formulir      |   | [ Chat WhatsApp ]               |            |
| | [v] 3 Isi formulir              |   | Jam layanan: [jam]              |            |
| | [v] 4 Unggah dokumen            |   +---------------------------------+            |
| | [v] 5 Tinjau & kirim            |                                                  |
| | [ ] 6 Pembayaran uang pangkal   |                                                  |
| +---------------------------------+                                                  |
+--------------------------------------------------------------------------------------+
```

### 14.13 Admin: Verifikasi Pembayaran Formulir (desktop)

Bukti bayar dan data pembanding berdampingan agar admin mudah mencocokkan dengan mutasi rekening.

```text
+--------------------------------------------------------------------------------------+
| SIDEBAR            | Verifikasi Pembayaran Formulir                                  |
| Dashboard          | Filter: [Menunggu v]  [Cari nama...]                            |
| Pendaftaran        |                                                                 |
| Data Siswa         | Nama      | Tgl   | Nominal | Status     | Aksi                 |
| Pembayaran  <      | Ahmad M.  | [tgl] | 20.000  | Menunggu   | [Buka]               |
| Kegiatan           | Najwa L.  | [tgl] | 20.000  | Menunggu   | [Buka]               |
| Analisis Data      | Nusa R.   | [tgl] | 20.000  | Terverif.  | [Buka]               |
| Rekapitulasi       |                                                                 |
| Pengaturan         | ----------- Detail pembayaran dipilih -----------               |
|                    | Bukti bayar          | Data pembanding                          |
|                    | +----------------+   | Nominal tercatat: Rp20.000               |
|                    | | [ foto bukti ] |   | Nama pengirim: [nama]                    |
|                    | |                |   | Cocokkan dengan mutasi rekening          |
|                    | +----------------+   | [ ] Sesuai mutasi rekening               |
|                    | Catatan (jika ditolak): [______________________]                |
|                    | [ Verifikasi ]    [ Tolak dengan catatan ]                      |
+--------------------------------------------------------------------------------------+
```

### 14.14 Admin: Catat Pembayaran Tunai (mobile)

Dipakai guru jaga atau kepala sekolah dari HP atau tablet.

```text
+------------------------------------------+
| [<] Catat Pembayaran Tunai               |
+------------------------------------------+
| Cari siswa                               |
| [ ketik nama atau NIS...      ]          |
| +--------------------------------------+ |
| | Ahmad Munajja   KB  [Pilih]          | |
| | Najwa Latifah   RA A [Pilih]         | |
| +--------------------------------------+ |
| Jenis pembayaran                         |
| ( ) Biaya formulir  (o) Uang pangkal     |
| Nominal diterima                         |
| [ Rp ________________ ]                  |
| Metode: Tunai (tetap)                    |
| Dicatat oleh: [nama akun]                |
|                                          |
| [        Simpan Pembayaran         ]     |
| Sisa pembayaran diperbarui otomatis      |
+------------------------------------------+
```

### 14.15 Admin: Kelola Kegiatan (desktop)

```text
+--------------------------------------------------------------------------------------+
| SIDEBAR            | Kelola Kegiatan                     [ + Tambah Kegiatan ]       |
| Dashboard          | -----------------------------------------------------------     |
| Pendaftaran        | Judul                 | Tanggal | Media    | Aksi               |
| Data Siswa         | Menggambar Bersama    | [tgl]   | 5 foto   | [Ubah] [Hapus]     |
| Pembayaran         | Bermain di Halaman    | [tgl]   | 2 video  | [Ubah] [Hapus]     |
| Kegiatan  <        |                                                                 |
| Analisis Data      | Form Tambah Kegiatan                                            |
| Rekapitulasi       | Judul    [______________________________]                       |
| Pengaturan         | Tanggal  [ dd / mm / yyyy ]   Deskripsi [____________]          |
|                    | Media    [ Pilih Foto/Video (boleh banyak file) ]               |
|                    | +--------+ +--------+ +--------+                                |
|                    | | foto 1 | | foto 2 | | video1 |   ([x] hapus per file)         |
|                    | +--------+ +--------+ +--------+                                |
|                    | [ Batal ]                        [ Simpan Kegiatan ]            |
+--------------------------------------------------------------------------------------+
```

### 14.16 Daftar periksa tiap layar
- Hanya ada satu tombol utama dan jelas.
- Teks minimal 16 px, kontras cukup, tombol minimal 48 px.
- Status memakai ikon dan teks, bukan warna saja.
- Ada tombol kembali dan tombol bantuan WhatsApp pada alur pendaftaran dan pembayaran.
- Keadaan galat, ditolak, dan kosong sudah didesain, bukan hanya kondisi normal.
- Bahasa sopan dan sederhana; sapaan Bapak/Ibu.
- Tampilan tetap rapi pada layar 360 px dan pada desktop.

### 14.17 Prompt untuk alat desain (mis. Google Stitch)

Urutan kerja disarankan: mulai dari mobile; tempel Prompt Dasar; buat layar satu per satu dengan Prompt Per Layar + wireframe; prioritas: Beranda Saya, Formulir langkah 1, Unggah Dokumen, Status Pendaftaran, Bayar Biaya Formulir, Pembayaran Uang Pangkal, lalu halaman publik dan admin; setelah mobile disetujui, minta versi tablet dan desktop; ganti warna dengan warna resmi yayasan bila sudah ada; pasang logo yang tersedia. Fitur alat desain dapat berubah, sesuaikan dengan versi terbaru.

**Prompt Dasar** (berbahasa Inggris; teks antarmuka tetap berbahasa Indonesia):

```text
Design a mobile-first, responsive web app for a kindergarten (PAUD) registration system in Indonesia: Yayasan Qorina KB/RA Al-Jihad.
Primary users: parents (age 20-45, mostly on smartphones, mixed tech skill; some will use a tablet or computer, so it must be fully responsive). Secondary users: school admins.
Style: warm, clean, friendly but not childish. Plenty of white space, rounded corners (12-16px), soft shadows, one primary action per screen.
Colors (replace with official brand colors later): primary green #2E7D32, light green #EAF6EC, warm white background #FAFAF7, orange #B45309 for pending states, text #1F2937.
Typography: rounded friendly sans-serif (Poppins or Nunito) for headings, Nunito Sans or Inter for body. Body text at least 16px.
Components: buttons at least 48px tall and full width on mobile; form fields with labels above; status badges always with icon and text (never color alone); stepper for multi-step forms; bottom navigation with 4 labeled items for logged-in parents on mobile (Beranda, Daftar, Bayar, Akun); a WhatsApp help button.
Language: all UI text in Indonesian, polite, addressing users as Bapak/Ibu.
Accessibility: text contrast at least 4.5:1, touch targets at least 44px.
```

**Prompt Per Layar** (template):

```text
Screen: [nama layar]
User: [orang tua / admin], device: [mobile / desktop]
Goal: [tujuan layar dalam satu kalimat]
Primary action: [satu tombol utama]
Layout reference (ASCII wireframe):
[tempel wireframe dari bagian 14]
States to show: [normal, loading, kosong, galat, sukses, ditolak sesuai kebutuhan]
Keep the same design system as the previous screens.
```

---

## 15. Pengelolaan Konten dan Pengaturan oleh Admin (CMS)

Prinsip: konten dan pengaturan yang sering berubah harus bisa diubah admin tanpa developer. Tahap pembangunan: **UI orang tua dikerjakan lebih dulu; CMS konten menyusul** (selama itu, konten boleh diisi lewat database/seeder).

### 15.1 Konten halaman publik yang bisa diubah admin

| Yang diubah admin | Keterangan | Status |
| --- | --- | --- |
| Teks profil, visi-misi, sejarah singkat | Editor teks sederhana | Ada di PRD |
| Deskripsi program KB, RA A, RA B | Usia, deskripsi, jam belajar bila ada | Usulan (belum dikonfirmasi) |
| Foto utama beranda dan foto fasilitas | Ganti tanpa developer | Usulan |
| Kegiatan dan galeri (foto/video) | Tambah, hapus, dan sebaiknya ubah judul/keterangan | Ada di PRD |
| Informasi pendaftaran: syarat, daftar berkas, alur | Teks dan daftar | Ada di PRD |
| Kontak: alamat, telepon, peta, nomor WhatsApp, jam layanan admin | Nomor WA dipakai tombol bantuan di seluruh alur | Alamat/telepon ada; WA dan jam layanan usulan |
| Pengumuman singkat di beranda | Mis. *Pendaftaran dibuka*, *Kuota RA A hampir penuh* | Usulan |
| Pertanyaan umum (FAQ) | Berkas fisik, cara bayar, jadwal | Usulan |

### 15.2 Pengaturan yang harus bisa diubah admin
Tahun ajaran aktif dan tombol buka/tutup pendaftaran; kuota per kelompok usia; nominal biaya formulir (sekarang Rp20.000) dan uang pangkal; jumlah maksimal cicilan (sekarang 6 bulan); rekening tujuan transfer (bank, nomor, nama pemilik); aktif/nonaktif angket orang tua. Apakah PAUD memang ingin mengubah rekening, kuota, dan biaya sendiri belum dikonfirmasi `[TERBUKA]`.

### 15.3 Yang sebaiknya **tidak** bisa diubah admin
- Isi dan susunan kolom formulir pendaftaran (diubah developer agar konsisten dengan basis data dan ekspor).
- Daftar status baku dan role pengguna.
- Data pembayaran yang sudah dikonfirmasi (tidak boleh dihapus; hanya koreksi dengan catatan).
- Desain/tata letak halaman (admin hanya mengganti isi).

### 15.4 Prioritas
- **Wajib:** profil, program, informasi pendaftaran, kontak dan WhatsApp, galeri kegiatan, serta semua pengaturan pendaftaran dan pembayaran.
- **Menyusul bila waktu cukup:** pengumuman beranda, FAQ, pengelolaan foto beranda.

---

## 16. Kebutuhan Non-Fungsional, Keamanan, dan Privasi

- **Kompatibilitas:** responsif; lancar di Chrome dan Firefox, desktop dan smartphone.
- **Keamanan akses:** pembatasan hak akses role-based antara Admin dan Orang Tua; orang tua hanya melihat data miliknya; kata sandi disimpan terenkripsi (hash).
- **Privasi dokumen:** akta, KK, dan KTP disimpan di penyimpanan **privat** (tidak dapat diakses lewat URL publik), hanya dapat dilihat admin dan pemilik berkas. Karena menyangkut data anak, akses admin dicatat.
- **Batas unggahan** `[SARAN]` (belum dibahas dengan mitra): dokumen dan bukti bayar JPG/PNG/PDF maksimal sekitar 2 MB per berkas; foto kegiatan JPG/PNG maksimal sekitar 5 MB; video kegiatan berupa unggahan MP4 dengan batas ukuran, **atau** tautan video eksternal (mis. YouTube) agar hosting tidak terbebani. Kompresi otomatis di sisi klien untuk foto dokumen.
- **Validasi:** input wajib, format tanggal, ukuran dan jenis berkas ditolak dengan pesan galat yang jelas (validasi peramban dan server).
- **Jejak audit:** verifikasi dan pencatatan pembayaran menyimpan pelaku dan waktu.
- **Hosting, domain, pencadangan data:** belum ditentukan `[TERBUKA]`.
- **Pengujian dengan data tiruan:** akun demo admin dan orang tua serta data siswa tiruan; jangan memakai data pribadi murid sebenarnya.

---

## 17. Integrasi dengan Bagian SM (Science and Mathematics)

Aplikasi **hanya menampilkan** hasil analisis (hanya baca). Analisis dijalankan tim SM (Python: pandas, scikit-learn, kmodes, matplotlib) di luar aplikasi, lalu hasilnya diekspor ke CSV/JSON dan diimpor/ditampilkan di dashboard admin.

- **Murid baru (Ferlita Salsabila):** K-Prototypes pada data arsip pendaftaran 2015–2026 (variabel utama: usia saat pendaftaran, waktu pendaftaran siklikal, area alamat; pendukung: status pembayaran, kelompok pendidikan, tahun ajaran). Ekspor memuat label cluster dan profil karakteristik tiap kelompok; tampil sebagai tabel ringkasan dan grafik sebaran per cluster.
- **Absensi guru (Muh Risky Ramadan)** `[ASUMSI]` ikut tampil: K-Means (utama) dan Agglomerative Clustering (pembanding), evaluasi Silhouette Score, data laporan absensi bulanan (Jan 2024–Sep 2026). Ekspor memuat ID guru, nama guru, jabatan, karakteristik absensi, label cluster, dan profil cluster. Tampilan dashboard: tabel data guru, jumlah guru per cluster, rata-rata keterlambatan/pulang awal/hari absen/persentase kehadiran, grafik perbandingan K-Means vs Agglomerative, grafik karakteristik cluster, grafik perkembangan absensi per periode. Data ini sensitif, hanya untuk Admin.
- **Format kolom CSV/JSON** belum disepakati; sepakati bersama tim SM sebelum membangun halaman Analisis Data `[TERBUKA]`.

---

## 18. Pengujian

### 18.1 Metode
- **Black Box Testing** pada seluruh fitur (tombol, form, unggah, validasi, verifikasi admin). Skenario utama: pendaftaran online, verifikasi data pendaftaran, pengelolaan data siswa, daftar ulang, pengelolaan pembayaran, dashboard admin, rekapitulasi dan ekspor Excel.
- **UAT dan ISO/IEC 9126:** melibatkan mitra (kepala sekolah, staf, guru jaga) dan perwakilan orang tua; tabel eksekusi **dipisah per role** (Admin, Orang Tua/Wali, Non-Fungsional lintas role); target minimal **80%** dan sign-off mitra. Status eksekusi: Pass/Fail.
- **Kuesioner ISO/IEC 9126** (skala 1–5: Sangat Tidak Setuju … Sangat Setuju):
  - Functionality: Suitability, Accuracy, Security, Interoperability, Compliance
  - Reliability: Maturity, Fault Tolerance, Recoverability, Compliance
  - Usability: Understandability, Learnability, Operability, Attractiveness, Compliance
  - Efficiency: Time Behavior, Resource Behavior, Compliance
  - Maintainability: Analyzability, Changeability, Stability, Testability, Compliance
  - Portability: Adaptability, Installability, Coexistence, Replaceability, Compliance
- **Alur UAT:** perencanaan → penyusunan skenario → penyiapan lingkungan dan data uji (server staging/localhost, akun demo, data tiruan) → pelaksanaan → dokumentasi dan evaluasi (modul Fail dikembalikan ke developer, diuji ulang sampai Pass) → persetujuan dan pengesahan (sign-off oleh kepala sekolah/pimpinan yayasan).
- **Penguji:** internal (Admin: kepala sekolah, staf tata usaha, guru yang bertugas jaga) dan eksternal (orang tua/wali, dapat disimulasikan perwakilan tim/mitra). Developer sebagai fasilitator/pencatat, bukan role sistem.

### 18.2 Daftar skenario UAT (sinkron dengan Dokumen UAT)

**Role Admin (UAT-ADM)**

| ID | Skenario |
| --- | --- |
| ADM-01 | Verifikasi Pembayaran Biaya Formulir (valid; cocokkan mutasi rekening) |
| ADM-02 | Verifikasi Pembayaran Biaya Formulir (tidak valid / tidak ada pada mutasi) |
| ADM-03 | Verifikasi Data Pendaftaran (lengkap, kuota tersedia) → Diterima |
| ADM-04 | Penolakan karena Kuota Penuh |
| ADM-05 | Verifikasi Data Pendaftaran (tidak lengkap) → Perlu Perbaikan |
| ADM-06 | Pencarian dan Pembaruan Data Siswa (nama/NIS) |
| ADM-07 | Pengelompokan Siswa Berdasarkan Usia (riwayat tetap ada) |
| ADM-08 | Pencatatan Status Berkas Fisik |
| ADM-09 | Pembuatan Tagihan Uang Pangkal (lunas/cicilan maks. 6 bulan) |
| ADM-10 | Konfirmasi Pembayaran (sesuai mutasi rekening) |
| ADM-11 | Penolakan Bukti Tidak Sesuai Mutasi |
| ADM-12 | Pencatatan Pembayaran Tunai (guru jaga/kepala sekolah) |
| ADM-13 | Riwayat Pembayaran per Siswa (jenis, metode, pencatat) |
| ADM-14 | Tambah Kegiatan (Foto) |
| ADM-15 | Tambah Kegiatan (Video) |
| ADM-16 | Hapus Kegiatan |
| ADM-17 | Dashboard Ringkasan Data |
| ADM-18 | Integrasi Hasil Analisis Data (SM) |
| ADM-19 | Rekapitulasi dan Ekspor Excel |

**Role Orang Tua/Wali (UAT-OT)**

| ID | Skenario |
| --- | --- |
| OT-01 | Halaman Beranda dan Profil PAUD |
| OT-02 | Galeri Kegiatan PAUD |
| OT-03 | Halaman Informasi Pendaftaran (kuota, biaya termasuk Rp20.000, persyaratan, berkas fisik) |
| OT-04 | Halaman Kontak |
| OT-05 | Registrasi Akun dan Login |
| OT-06 | Pembayaran Biaya Formulir |
| OT-07 | Formulir Terkunci Sebelum Pembayaran Terverifikasi |
| OT-08 | Pengisian Formulir Pendaftaran (termasuk label kebutuhan khusus) |
| OT-09 | Unggah Dokumen Persyaratan (dengan pengingat berkas fisik) |
| OT-10 | Validasi Input Formulir |
| OT-11 | Melihat Status Pendaftaran (termasuk Tidak Diterima karena Kuota Penuh) |
| OT-12 | Proses Daftar Ulang Siswa Lama |
| OT-13 | Memilih Skema Pembayaran Uang Pangkal |
| OT-14 | Notifikasi Tagihan Belum Dibayar (periode dan jatuh tempo) |
| OT-15 | Unggah Bukti Pembayaran |
| OT-16 | Keamanan Akses Berdasarkan Peran (orang tua tidak bisa membuka menu admin) |

**Non-Fungsional (UAT-NF):** NF-01 Kompatibilitas Perangkat dan Browser.

---

## 19. Dokumen Proyek yang Sudah Ada

| Dokumen | Isi | Catatan |
| --- | --- | --- |
| Proposal Capstone (tim) | Latar belakang, rumusan masalah, usulan solusi EPD dan SM, lampiran | Sumber awal |
| **Resume Capstone EPD** (Word, ±34 halaman) | Cover, abstrak, daftar isi/gambar/tabel/simbol, Bab Usulan (latar belakang, rumusan masalah, A–I usulan solusi), 3 diagram UML, Tabel 1.3.1–1.3.3, lampiran (surat, transkrip wawancara, foto mitra, formulir 8 halaman), biodata | Mengikuti template dosen (versi SM); sudah diperbarui sesuai hasil konsultasi mitra |
| **Dokumen UAT** (Word, ±13 halaman) | 4 bagian: tahapan UAT, tabel eksekusi uji (dipisah per role), kuesioner ISO/IEC 9126, berita acara; lampiran jadwal dan sumber daya | Belum disesuaikan ke template UAT dosen (template belum diterima) |
| **PRD revisi** (Claude Doc) | Kebutuhan, ruang lingkup, status baku, alur, risiko, pertanyaan terbuka | Dasar bagian 4–9 |
| **Perencanaan Front-End UI/UX** (Claude Doc) | Prinsip, navigasi, layar, formulir, desain visual, status, admin, wireframe, Mermaid, panduan alat desain | Dasar bagian 13–14 |
| Review UAT (Claude Doc) | Temuan ketidaksesuaian UAT vs Resume | Sudah diterapkan |
| Mockup website (canvas 4 layar) | Beranda, Pendaftaran, Status, Dashboard Admin | Awal, perlu diperbarui |

Catatan sinkronisasi dokumen: (a) ERD pada Resume masih memakai status `pending/verified` (selaraskan ke status baku); (b) Resume dan UAT saat ini baru memuat integrasi dashboard untuk murid baru, belum absensi guru; (c) bila CMS konten tidak selesai, tuliskan sebagai batasan/pengembangan lanjutan di dokumen.

---

## 20. Urutan Pengerjaan

Mengikuti metode Prototyping. Tanggal belum ditetapkan (menunggu jadwal capstone dan dosen pembimbing).

1. **Desain UI orang tua** (wireframe low-fi mobile → uji cepat ke 3–5 orang tua/perwakilan mitra → desain hi-fi dan sistem desain → evaluasi bersama dosen/mitra).
2. **Bangun UI orang tua** dengan data contoh.
3. **Layar admin minimal:** pengaturan (kuota, biaya, rekening, buka/tutup pendaftaran), verifikasi pembayaran formulir, verifikasi data pendaftaran (tanpa ini alur orang tua tidak bisa diuji dari awal sampai akhir).
4. Basis data dan autentikasi dua role; modul pendaftaran dan gerbang biaya formulir; modul verifikasi, kuota, dan data siswa; modul pembayaran.
5. **CMS konten, galeri kegiatan, dan website profil.**
6. Dashboard, integrasi data SM, dan ekspor Excel.
7. Black Box Testing, UAT, perbaikan, sign-off.

**Prioritas layar (MVP):** Beranda publik, Info Pendaftaran, Daftar/Masuk, Beranda Saya, Bayar Biaya Formulir, Formulir, Unggah Dokumen, Status, Pembayaran. Galeri, Daftar Ulang, dan FAQ menyusul.

---

## 21. Asumsi Kerja

1. Kuota penuh: sistem hanya memperingatkan, keputusan akhir pada admin (mitra hanya menyebut kemungkinan tidak diterima).
2. Hasil clustering absensi guru ikut tampil di dashboard sesuai proposal.
3. Batas ukuran berkas (bagian 16) adalah usulan teknis, belum dibahas dengan mitra.
4. NIS ditambahkan oleh pengembang; mekanisme penerbitannya belum dikonfirmasi.
5. Notifikasi cukup berupa status dan penanda di dalam website; admin menindaklanjuti manual lewat WhatsApp.
6. Mayoritas orang tua memakai smartphone, tetapi sebagian mungkin komputer/tablet (web responsif penuh).
7. Palet dan font masih usulan; logo tersedia, warna resmi belum ditanyakan.
8. Perkiraan waktu verifikasi sampai 24 jam di hari guru bekerja (belum final).

---

## 22. Pertanyaan Terbuka `[TERBUKA]`

**Untuk mitra (PAUD):**
1. Siswa yang tetap bersekolah tetapi uang pangkal belum lunas: apa kebijakannya, perlu penanda khusus di sistem?
2. Cicilan: jadwal bulanan tetap atau bebas sesuai kesepakatan (menentukan apakah `jatuh_tempo` bulanan berlaku)?
3. Biaya formulir Rp20.000 jika kuota ternyata penuh: dikembalikan atau tidak?
4. Apakah biaya formulir boleh dibayar tunai, atau hanya transfer?
5. Daftar ulang: ada biaya atau dokumen tambahan?
6. NIS: siapa yang menerbitkan dan kapan?
7. Apakah hak akses Admin boleh diberikan kepada guru jaga, dan apakah pengaturan penting (kuota, biaya, rekening) hanya untuk kepala sekolah?
8. Apakah hasil absensi guru boleh tampil di dashboard yang diakses guru jaga?
9. Hosting, domain, dan kebiasaan pencadangan data.
10. Warna identitas resmi dan foto resmi yayasan.
11. Apakah kolom penghasilan orang tua dan angket wajib diisi?
12. Perkiraan waktu verifikasi yang dapat dijanjikan kepada orang tua (final).
13. Apakah PAUD ingin mengubah rekening, kuota, dan biaya sendiri lewat sistem?

**Untuk dosen/tim:**
14. Template UAT dari dosen dan nama dosen pembimbing.
15. Format kolom CSV/JSON hasil analisis bagian SM.
16. Target angka ukuran keberhasilan UX.
17. Jadwal/tenggat pengerjaan.

---

## 23. Risiko dan Mitigasi

| Risiko | Mitigasi |
| --- | --- |
| Kebijakan belum final (siswa belum lunas, cicilan) | Desain status fleksibel; konfirmasi mitra sebelum implementasi modul pembayaran |
| Kebocoran dokumen pribadi anak | Penyimpanan privat, hak akses ketat, jejak audit |
| Hosting terbebani video | Batas ukuran atau tautan video eksternal |
| Satu akun Admin dipakai banyak orang / hak akses luas | Akun per orang dan pencatatan pelaku |
| Orang tua tidak tahu status berubah (tanpa notifikasi otomatis) | Kartu status besar saat login, keterangan kapan sebaiknya cek lagi, tindak lanjut WhatsApp manual oleh admin |
| Kendala waktu dan kurva belajar Laravel | Kerjakan modul inti dahulu (pendaftaran dan pembayaran); galeri, CMS, dan dashboard menyusul |
| Inkonsistensi antar dokumen (status, ERD, UAT) | Gunakan status baku bagian 9.4 dan sinkronkan dokumen setelah perubahan |

---

## 24. Glosarium

| Istilah | Arti |
| --- | --- |
| PAUD | Pendidikan Anak Usia Dini |
| KB | Kelompok Bermain (usia 2–4 tahun, Dinas Pendidikan) |
| RA A / RA B | Raudhatul Athfal (usia 4–5 / 5–6 tahun, Kementerian Agama) |
| Uang pangkal | Biaya masuk sekolah yang dibayar setelah diterima (lunas atau cicilan) |
| Biaya formulir | Biaya administrasi pendaftaran Rp20.000, dibayar di awal |
| Guru jaga | Guru yang sedang bertugas menjaga di PAUD; memakai akun admin |
| Berkas fisik | Dokumen cetak (akta, KK, KTP orang tua, pas foto) yang tetap diserahkan ke sekolah |
| Hybrid | Pendaftaran online dengan penyerahan berkas fisik susulan |
| Kebutuhan khusus | Label Ya/Tidak pada formulir untuk mengenali anak berkebutuhan khusus (pengganti form observasi) |
| Mutasi rekening | Catatan transaksi masuk pada rekening sekolah, dipakai mencocokkan bukti transfer |
| EPD | Engineering Product Development |
| SM | Science and Mathematics |
| UAT | User Acceptance Testing |
| Sign-off | Persetujuan resmi mitra atas hasil UAT |
| NIS | Nomor Induk Siswa |

---

## 25. Konvensi Pengembangan `[SARAN]`

- **Penamaan data:** pertahankan nama tabel dan kolom dari ERD (bahasa Indonesia, `snake_case`). Keputusan konvensi primary/foreign key (`id` dan `*_id` ala Laravel atau `id_*` seperti ERD) harus ditetapkan sekali di awal dan didokumentasikan.
- **Seeder awal:** `kelompok_usia` (KB, RA A, RA B beserta rentang usia dan kuota contoh), akun admin demo dan orang tua demo, pengaturan awal (biaya formulir 20000, maksimal cicilan 6), data siswa tiruan untuk uji.
- **Perintah umum Laravel** (sesuaikan dengan versi yang dipakai): `composer install`, salin `.env.example` ke `.env`, `php artisan key:generate`, `php artisan migrate --seed`, `npm install`, `npm run dev`, `php artisan serve`, `php artisan test`.
- **Struktur komponen UI:** komponen Blade reusable untuk tombol, kartu, badge status, stepper, input, kotak unggah; token warna/huruf/jarak di konfigurasi Tailwind.
- **Middleware akses:** satu untuk `admin`, satu untuk `ortu`; semua route area login diproteksi; orang tua dibatasi ke data miliknya (policy).
- **Teks antarmuka:** simpan di berkas bahasa (lang) berbahasa Indonesia agar mudah disunting.
- **Jejak audit:** setiap aksi verifikasi/konfirmasi/pencatatan pembayaran menyimpan pelaku dan waktu.
- **Uji:** tulis uji otomatis untuk aturan bisnis bagian 9.3 (terutama gerbang formulir terkunci, pencocokan status, kuota, perhitungan sisa pembayaran, pembatasan akses role).
- **Setiap perubahan aturan bisnis atau status** harus diikuti pembaruan bagian 7–9 dokumen ini, ERD, dan skenario UAT agar tetap sinkron.

---

*Akhir AGENTS.md.*
