# Master Prompt: Aplikasi Web CV & Portofolio Dinamis (Laravel CMS)

Buatkan aplikasi web CV & Portofolio pribadi berbasis CMS menggunakan Laravel dengan spesifikasi teknis dan arsitektur berikut. Pastikan aplikasi siap langsung dijalankan di VPS tanpa memerlukan Node.js atau proses build aset.

> **Batasan wajib VPS:** Server produksi **tidak mengizinkan** menjalankan `npm install`, `npm run build`, `npm run dev`, maupun perintah Node.js lainnya. Seluruh aset frontend harus berupa file statis di `public/` atau dimuat via CDN, sehingga deployment cukup dengan PHP + Composer.

## 1. Tujuan & Gambaran Umum
Membangun website CV (Curriculum Vitae) dan Portofolio interaktif yang responsif, modern, dan elegan, dilengkapi dengan panel Admin CMS lengkap agar pemilik CV dapat mengelola seluruh profil, pengalaman kerja, pendidikan, keahlian, proyek portofolio, sertifikasi, dan pengaturan tampilan secara dinamis.

## 2. Tech Stack & Arsitektur (Tanpa Build Node.js di Server)
- **Backend:** Laravel (versi terbaru yang terpasang di project) + SQLite (`database/database.sqlite`).
- **Frontend:** Laravel Blade + Tailwind CSS (via CDN `@tailwindcss/browser@4`) + Alpine.js (via CDN, versi dipin). **Jangan gunakan Vite, React, Vue, Laravel Mix, atau `npm run build`** di dalam kode Blade maupun alur deployment karena VPS tidak mengizinkan proses build Node.js.
  - Dilarang memakai direktif `@vite(...)`, `mix(...)`, atau merujuk `public/build/manifest.json`.
  - CSS kustom ditulis langsung di Blade (`<style>` / `<style type="text/tailwindcss">`), bukan di `resources/css` yang perlu dikompilasi.
  - JavaScript kustom ditulis inline atau sebagai file statis di `public/` (tanpa bundler).
  - Script `composer run setup` tidak boleh memanggil `npm`.
- **Ikon:** Gunakan **file gambar ikon asli berwarna** yang disimpan lokal — bukan script ikon dari CDN (mis. `lucide.createIcons()`) dan bukan paket npm. Jika ikon tidak bisa dibuat sendiri, unduh dari sumber berlisensi bebas:
  - Ikon konten (lokasi, email, cetak, pendidikan, sertifikat, menu admin, dll.): **Microsoft Fluent Emoji – Color** (MIT) di `public/images/icons/color/`.
  - Logo media sosial (GitHub, LinkedIn, Instagram, X, WhatsApp): **Simple Icons** (CC0) dengan warna resmi merek, juga di `public/images/icons/color/`.
  - Glyph UI kecil (menu, tutup, panah, tambah): SVG garis Lucide di `public/images/icons/`, diwarnai mengikuti teks.
  - Tampilkan lewat komponen Blade `<x-icon name="..." />` (otomatis memakai `<img>` untuk ikon berwarna).
- **Font:** Google Fonts (misalnya Inter / Plus Jakarta Sans) via `<link>`.
- **Autentikasi:** Sistem login manual berbasis Blade Session Auth (`Auth::attempt`) khusus akses Admin CMS (tanpa fitur registrasi publik, tanpa Breeze/Jetstream yang bergantung pada Vite).
- **Penyimpanan Media:** Laravel Storage (`public` disk) dengan dukungan upload gambar standar (foto profil, thumbnail portofolio, logo perusahaan/instansi, file PDF CV).

## 3. Kredensial & Seeder Awal
Buatkan `DatabaseSeeder` yang otomatis membuat akun admin default serta data dummy CV yang realistis (agar halaman depan langsung terlihat rapi saat pertama kali dibuka):
- **Email Admin:** `amon@teslatech.my.id`
- **Password Admin:** `gantengmax`
- Pastikan `php artisan storage:link` juga dicatat atau dijalankan agar file di `storage/app/public` dapat diakses publik.

## 4. Struktur Database & Entitas CMS
Rancang migrasi, model, dan relasi database SQLite yang bersih:
1. **`profiles` (Single Record / Pengaturan Profil Utama):**
   - Nama lengkap, gelar/headline profesional, ringkasan singkat (bio), email publik, nomor telepon/WhatsApp, lokasi/domisili, status ketersediaan kerja (misal: *Open to Work* / *Available for Freelance*), logo website (`logo`, persegi — dipakai di header, layar intro, panel admin, login, dan favicon; jika kosong tampil inisial nama), foto profil (`avatar`, potret 4:5), gambar latar section hero (`hero_image`), file CV PDF statis (opsional upload), serta tautan media sosial (GitHub, LinkedIn, Website, Instagram, dll.).
2. **`experiences` (Pengalaman Kerja):**
   - Posisi/jabatan, nama perusahaan, lokasi, tipe pekerjaan (Full-time, Freelance, Contract), tanggal mulai, tanggal selesai, flag `is_current` (Masih bekerja di sini), deskripsi tanggung jawab/pencapaian (mendukung bullet points), dan urutan tampil (`sort_order`).
3. **`educations` (Riwayat Pendidikan):**
   - Nama institusi/universitas, gelar/jurusan, tahun mulai, tahun lulus, deskripsi/IPK (opsional), dan `sort_order`.
4. **`skills` (Keahlian / Tech Stack):**
   - Nama keahlian, kategori (misal: *Networking & Infrastructure*, *Backend & Web Development*, *Tools & DevOps*), tingkat kemahiran (persentase 1–100 atau level label), dan `sort_order`.
5. **`portfolios` (Proyek & Portofolio):**
   - Judul proyek, slug, kategori proyek, ringkasan singkat, deskripsi detail, gambar thumbnail (`image`), daftar teknologi yang digunakan (JSON/tag), URL demo/live, URL repository (opsional), flag `is_featured`, dan `sort_order`.
6. **`certifications` (Sertifikasi & Penghargaan):**
   - Nama sertifikat/lisensi, penerbit, tahun terbit, kredensial ID/URL verifikasi (opsional), dan `sort_order`.
7. **`messages` (Pesan Kontak Masuk):**
   - Nama pengirim, email/WhatsApp pengirim, subjek, isi pesan, status `is_read`, dan waktu kirim.

## 5. Fitur Halaman Publik (Frontend CV)
- **Hero Premium dengan Gambar Latar:** Section hero menampilkan gambar latar penuh (diatur dari panel admin di menu Profil & Akun, bisa diganti/dihapus) dengan overlay gradien yang **mengikuti tema pilihan pengunjung**: tema terang memakai lapisan putih transparan (teks gelap, cahaya dekoratif lembut, tombol & tautan sosial kaca putih), tema gelap memakai lapisan biru gelap (teks putih, tombol kaca transparan). Kedua lapisan bertransisi halus (±0,7 detik) saat tema diganti, tanpa transisi untuk `prefers-reduced-motion`. Jika gambar latar dihapus, hero kembali ke latar gradien polos. Seeder memakai gambar sementara dari `database/seeders/assets/` (foto Unsplash) untuk foto profil dan gambar latar.
- **Animasi Pembuka Khusus:** Saat landing page pertama kali dibuka dalam satu sesi browser, tampil layar intro (logo, nama, headline, garis progres). Setelah splash tampil sempurna (±2,8 detik), splash tidak hilang mendadak melainkan berpindah ke landing page dengan **transisi *shared element*** (FLIP + Web Animations API): latar splash memudar, logo terbang sambil membesar dan berubah bentuk menjadi foto profil di hero (berganti halus ke foto asli di tengah perjalanan), dan nama meluncur serta membesar tepat ke judul nama di hero dengan warna dan jarak huruf yang ikut menyesuaikan (±1,1 detik). Saat mendarat, foto dan nama asli langsung tampil penuh di bawah salinannya yang identik, lalu hanya salinan yang memudar (0,4 detik) sehingga tidak ada kedipan; cahaya di belakang foto profil muncul perlahan (0,8 detik). Selama splash tampil, ruang scrollbar dipesan (`scrollbar-gutter: stable`) agar halaman tidak bergeser ke samping saat scroll dibuka kembali di desktop. Jika foto profil kosong, logo terbang ke logo header; jika target tidak terlihat di layar atau browser tidak mendukung Web Animations API, splash kembali memakai efek tersapu ke atas. Elemen hero lainnya muncul bertahap (header turun, teks naik dengan efek blur, gambar latar efek Ken Burns, teks headline berkilau; foto memakai efek *pop-in* bila splash tidak tampil, misalnya saat halaman dibuka ulang dalam sesi yang sama). Nama di splash muncul tersapu dari kiri dengan efek blur tanpa mengubah jarak huruf (lebarnya tidak berubah selama animasi), dan ukurannya diukur sebelum tampil lalu diperkecil otomatis dari 36 px hingga 16 px agar **selalu satu baris**; hanya bila tetap tidak muat, nama dipecah menjadi 2 baris yang seimbang. Kilau headline menyapu kiri → kanan selama 2,4 detik dan **berulang setiap 5 detik**, lalu berhenti di luar teks tanpa sisa gradasi. Section di bawahnya muncul dengan efek *scroll reveal* (IntersectionObserver). Semua memakai CSS + JS inline tanpa build; otomatis nonaktif untuk pengguna `prefers-reduced-motion`, tidak memengaruhi mode cetak, dan splash punya batas waktu pengaman agar tidak pernah menutupi halaman.
- **Animasi Bar Keahlian:** Saat kartu keahlian masuk layar, bar tumbuh dari 0% ke nilai kemahiran secara bergantian, angka persentase menghitung naik bersamaan, ujung bar memiliki titik bercahaya yang berdenyut, dan kilau cahaya menyapu bar secara berkala. Tanpa JS / `prefers-reduced-motion` / mode cetak, bar dan angka langsung tampil pada nilai akhirnya.
- **Desain Modern & Responsif:** Tata letak bersih, tipografi tajam, mendukung mode terang/gelap (Dark/Light mode toggle menggunakan Alpine.js + `localStorage`).
- **Navigasi Cepat (Sticky Header):** Tautan smooth-scroll ke bagian *Tentang*, *Pengalaman*, *Keahlian*, *Portofolio*, *Pendidikan & Sertifikasi*, dan *Kontak*. Header selalu menampilkan logo; nama pemilik tampil di HP (huruf lebih kecil, dipotong dengan "…" bila terlalu panjang, nama lengkap muncul sebagai *tooltip*) dan di desktop (≥ 1024 px), tetapi disembunyikan di ukuran tablet (768–1023 px) karena ruangnya dipakai menu navigasi lengkap. Di HP, menu hamburger berupa panel yang **melayang di atas konten** (tidak mendorong halaman ke bawah) dengan latar gelap ber-blur, animasi turun/memudar, link muncul berurutan, dan ikon ☰ berubah menjadi ✕. Menu tertutup dengan tombol ✕, ketuk area gelap, tombol Esc, atau memilih link.
- **Timeline Pengalaman Kerja:** Badge tipe pekerjaan berwarna sesuai jenisnya (Full-time indigo, Part-time biru langit, Freelance hijau, Contract kuning, Internship ungu; pekerjaan saat ini diberi titik). Di HP, periode dan badge selalu tampil dalam satu baris rata kiri di bawah judul (dipisah garis tipis) agar setiap kartu konsisten; mulai tablet keduanya rata kanan di samping judul.
- **Tampilan Kondisional (`@if`):** Jika suatu bagian (misalnya Sertifikasi) belum memiliki data di database, sembunyikan bagian tersebut secara otomatis agar tidak ada bagian kosong atau placeholder.
- **Filter Portofolio & Modal Detail:** Filter kategori portofolio secara instan menggunakan Alpine.js tanpa reload halaman, serta modal preview untuk melihat detail proyek dan gambar penuh.
- **Mode Cetak / Print-Friendly (`@media print`):** Tombol **"Cetak / Simpan PDF"** di halaman utama membuka dialog cetak browser, atau pengunjung mengunduh file PDF CV yang diunggah admin. Saat dicetak, landing page diganti dokumen CV khusus (komponen `resources/views/components/print-cv.blade.php`, `<x-print-cv>`), bukan tampilan layar yang diperkecil:
  - **Layout A4 satu halaman** (untuk data contoh), margin `@page` 11/12/10 mm, latar selalu putih walau situs dalam mode gelap, warna dicetak apa adanya (`print-color-adjust: exact`).
  - **Header:** foto potret, nama, headline, satu baris kontak berikon (email, WhatsApp, lokasi, dan tautan media sosial ditulis ringkas tanpa `https://`), badge status ketersediaan, dan garis aksen indigo.
  - **Kolom utama:** Profil (bio), Pengalaman Kerja (jabatan, periode, perusahaan · lokasi · jenis kerja, poin pencapaian), dan **Proyek Pilihan** (maksimal 3 portofolio teratas sesuai urutan admin, berisi kategori, ringkasan, teknologi, dan tautan demo/repo).
  - **Panel samping:** Keahlian per kategori (bar tipis + label level), Pendidikan, dan Sertifikasi.
  - Isi selalu diambil dari data panel admin; section kosong otomatis disembunyikan. Setiap entri tidak terpotong antarhalaman (`break-inside: avoid`), dan panel samping tetap rapi bila CV panjang berlanjut ke halaman berikutnya (`box-decoration-break: clone`).
  - Ikon di dokumen cetak dimuat langsung (`<x-icon loading="eager">`) supaya tidak hilang saat cetak. Animasi tidak berpengaruh pada hasil cetak.
  - Saran di dialog cetak: kertas A4, aktifkan *Background graphics*, matikan *Headers and footers*.
- **Form Kontak Publik:** Pengunjung dapat mengirim pesan langsung yang tersimpan ke tabel `messages` (dilengkapi proteksi honeypot sederhana anti-spam dan rate limiting).

## 6. Fitur Panel Admin CMS (`/admin`)
- **Middleware Proteksi:** Semua rute `/admin/*` dilindungi middleware `auth`.
- **Dashboard Ringkas:** Statistik jumlah portofolio, pengalaman, keahlian, dan notifikasi pesan kontak baru yang belum dibaca.
- **Manajemen Profil & Akun:** Edit seluruh biodata, upload foto profil, unggah file CV PDF, serta fitur ganti password admin.
- **Crop Gambar di Panel Admin:** Semua field upload gambar memakai komponen `<x-admin.image-field>` dengan Cropper.js (via CDN, tanpa build). Setelah memilih file, jendela crop terbuka dengan rasio terkunci (logo 1:1, foto profil 4:5, hero 16:9, thumbnail portofolio 16:9, logo perusahaan/instansi 1:1), dilengkapi zoom, putar, dan reset. Gambar yang sudah tersimpan juga bisa di-crop ulang tanpa upload ulang. Hasil crop dikirim sebagai JPG lewat input file biasa sehingga validasi server dan penghapusan file lama tetap berlaku.
- **CRUD Lengkap:** Kelola Pengalaman Kerja, Pendidikan, Keahlian, Portofolio (dengan preview gambar sebelum/sesudah upload & hapus file lama otomatis saat update/delete), dan Sertifikasi.
- **Kotak Masuk Pesan:** Daftar pesan dari pengunjung dengan penanda sudah dibaca/belum dibaca dan tombol hapus.
- **UX Admin:** Notifikasi flash message (sukses/error) dengan Alpine.js auto-dismiss, serta konfirmasi sebelum menghapus data.

## 7. Aturan Eksekusi & Pelaporan Progres
Kerjakan pengembangan secara bertahap dan terstruktur, serta laporkan progres setelah setiap fase selesai dengan tanda `[SELESAI]`:
1. **Fase 1:** Konfigurasi SQLite, struktur migrasi database, model, dan seeder (termasuk akun admin `amon@teslatech.my.id`).
2. **Fase 2:** Sistem autentikasi Blade (Login/Logout Admin) dan kerangka layout Admin CMS (Tailwind CDN + Alpine.js CDN).
3. **Fase 3:** Implementasi seluruh modul CRUD Admin CMS dan upload gambar ke Laravel Storage (`public`).
4. **Fase 4:** Implementasi halaman depan CV publik, filter Alpine.js, dark mode, form kontak, dan dokumen CV khusus cetak (`<x-print-cv>` + `@media print`).
5. **Fase 5:** Verifikasi rute, pengecekan error, dan pastikan nol ketergantungan pada `vite` atau `npm run build` (tidak ada `@vite` di Blade, tidak ada `npm` di script Composer, semua ikon tersedia sebagai file lokal).

## 8. Alur Deployment ke VPS (Tanpa Node.js)
Deployment cukup dengan PHP (≥ 8.3, ekstensi `pdo_sqlite`, `fileinfo`, `gd`), Composer, dan Git. Gunakan script **`deploy.sh`** di root project:
```bash
# Pertama kali
git clone https://github.com/rakabitornetwork/CV.git && cd CV
./deploy.sh            # membuat .env + APP_KEY, database SQLite + data awal, storage:link, cache

# Setiap update
./deploy.sh            # maintenance on → git pull → composer install --no-dev → migrate → cache → maintenance off
```
Opsi: `--skip-pull` (tanpa git pull), `--seed` (jalankan seeder, hanya untuk database kosong), `--no-maintenance`, `--help`.
- **Jangan** menjalankan `npm install` / `npm run build` di VPS — memang tidak diperlukan, dan `deploy.sh` tidak pernah memanggilnya.
- Jika deploy gagal, situs tetap dalam mode maintenance; perbaiki masalahnya lalu jalankan ulang `./deploy.sh` (atau `php artisan up`).
- Setelah instalasi pertama, ubah `.env`: `APP_URL`, `APP_ENV=production`, `APP_DEBUG=false`, lalu jalankan `./deploy.sh --skip-pull` agar cache config diperbarui.
- File bawaan skeleton Laravel `package.json`, `vite.config.js`, `resources/css/app.css`, dan `resources/js/app.js` tidak dipakai aplikasi dan boleh dihapus.
- Pastikan folder `storage/`, `bootstrap/cache/`, dan `database/` dapat ditulis oleh user web server.
- Setelah login pertama, segera ganti password admin default melalui menu **Profil & Akun**.
