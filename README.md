# CV & Portofolio — Laravel CMS

Website CV (Curriculum Vitae) dan portofolio pribadi yang modern dan responsif, lengkap dengan **panel admin** untuk mengelola semua isinya: profil, pengalaman kerja, pendidikan, keahlian, proyek portofolio, sertifikasi, dan pesan masuk.

Aplikasi ini **tidak membutuhkan Node.js atau proses build**. Tailwind CSS dan Alpine.js dimuat dari CDN, dan ikon berupa file gambar lokal, sehingga cukup PHP + Composer untuk menjalankannya di VPS.

## Fitur

### Halaman depan
- **Hero premium**: gambar latar penuh dengan overlay gradien yang mengikuti tema terang/gelap, foto profil, status ketersediaan (*Open to Work* / *Available for Freelance*), kontak, dan tautan media sosial berlogo asli.
- **Animasi pembuka**: layar intro berisi logo, nama, dan garis progres (sekali per sesi browser). Di akhir intro, foto dan nama terbang mulus ke posisinya di hero sehingga perpindahan ke landing page tidak mendadak, tanpa kedipan atau pergeseran halaman saat mendarat (termasuk di desktop yang memakai scrollbar). Elemen hero lain muncul bertahap, dilengkapi efek Ken Burns pada gambar latar, kilau headline setiap 5 detik, dan *scroll reveal* di setiap section. Nama di layar intro otomatis menyesuaikan ukuran agar tetap satu baris walaupun panjang.
- **Bar keahlian beranimasi**: bar tumbuh dari 0%, angka persentase menghitung naik, dan ada efek kilau.
- **Timeline pengalaman kerja** dengan badge tipe pekerjaan berwarna (Full-time, Part-time, Freelance, Contract, Internship) yang tetap rapi di HP.
- **Menu HP** yang melayang di atas konten dengan animasi buka/tutup halus. Nama pemilik tampil di navbar HP dan desktop (dipotong rapi bila terlalu panjang); di tablet hanya logo.
- **Filter portofolio** per kategori tanpa reload, plus modal detail proyek.
- **Mode terang/gelap** yang tersimpan di browser.
- **Cetak / Simpan PDF**: dokumen CV khusus cetak berdesain profesional yang muat satu halaman A4, atau unduh file CV PDF yang diunggah admin. Lihat [Cetak CV](#cetak-cv).
- **Form kontak** dengan honeypot anti-spam dan *rate limiting*.
- Section yang belum punya data **otomatis disembunyikan**.
- Animasi otomatis nonaktif untuk pengguna yang mengaktifkan *prefers-reduced-motion*.

### Panel admin (`/admin`)
- Dashboard berisi statistik dan notifikasi pesan yang belum dibaca.
- **Profil & Akun**: biodata, logo website, foto profil, gambar latar hero, file CV (PDF), media sosial, dan ganti password.
- **Kelola data** pengalaman, pendidikan, keahlian, portofolio, dan sertifikasi.
- **Crop gambar bawaan** (Cropper.js) dengan rasio terkunci sesuai tempatnya: logo 1:1, foto 4:5, hero dan thumbnail 16:9, serta tombol zoom, putar, dan reset. Gambar yang sudah tersimpan juga bisa di-crop ulang.
- File gambar lama **otomatis dihapus** saat diganti atau datanya dihapus.
- **Kotak masuk pesan**: tandai sudah/belum dibaca, dan hapus pesan.
- Login khusus admin, tanpa registrasi publik.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13, PHP ≥ 8.3 |
| Database | SQLite |
| Frontend | Blade, Tailwind CSS 4 (CDN), Alpine.js 3 (CDN) |
| Crop gambar | Cropper.js 1.6 (CDN) |
| Ikon | SVG lokal: Microsoft Fluent Emoji, Simple Icons, Lucide |
| Font | Plus Jakarta Sans (Google Fonts) |
| Tes | PHPUnit 12 |

## Kebutuhan

- PHP **8.3+** dengan ekstensi `pdo_sqlite`, `fileinfo`, `gd`, dan `mbstring`
- Composer 2
- Git
- Web server (Apache/Nginx) dengan *document root* ke folder `public/`

Node.js **tidak** diperlukan.

## Instalasi lokal

```bash
git clone https://github.com/rakabitornetwork/CV.git
cd CV
composer run setup     # composer install, .env, APP_KEY, database + data awal, storage:link
php artisan serve
```

Buka `http://localhost:8000`. Panel admin ada di `http://localhost:8000/login`.

## Deploy ke VPS

Gunakan script `deploy.sh` yang sudah disediakan.

**Instalasi pertama:**

```bash
git clone https://github.com/rakabitornetwork/CV.git
cd CV
./deploy.sh
```

Setelah itu ubah `.env` sesuai server, lalu jalankan `./deploy.sh --skip-pull` agar cache konfigurasi diperbarui:

```dotenv
APP_URL=https://domain-anda.com
APP_ENV=production
APP_DEBUG=false
```

**Setiap ada update:**

```bash
./deploy.sh
```

Urutan yang dijalankan script: mode maintenance aktif → `git pull` → `composer install --no-dev` → migrasi database → `storage:link` → bangun ulang cache → situs aktif kembali.

| Opsi | Fungsi |
|---|---|
| `--skip-pull` | Update tanpa `git pull` |
| `--seed` | Jalankan seeder (hanya untuk database kosong) |
| `--no-maintenance` | Tidak mengaktifkan mode maintenance |
| `--help` | Tampilkan bantuan |

Jika deploy gagal, situs tetap dalam mode maintenance. Perbaiki masalahnya, lalu jalankan ulang `./deploy.sh` (atau `php artisan up`).

Pastikan folder `storage/`, `bootstrap/cache/`, dan `database/` dapat ditulis oleh user web server.

## Akun admin

Seeder membuat satu akun admin dengan email `amon@teslatech.my.id`. Password awalnya diatur di `database/seeders/DatabaseSeeder.php`.

> **Penting:** segera ganti password setelah login pertama melalui **Admin → Profil & Akun → Ganti Password Admin**, terutama jika repository ini publik.

## Mengganti konten & gambar

Semua konten diatur dari panel admin. Untuk gambar, buka **Admin → Profil & Akun → Media**:

| Gambar | Tampil di | Rasio crop |
|---|---|---|
| Logo website | Header, layar intro, panel admin, login, ikon tab browser | 1:1 |
| Foto profil | Section hero | 4:5 (potret) |
| Gambar latar hero | Latar section hero | 16:9 |
| Thumbnail portofolio | Kartu & modal portofolio | 16:9 |
| Logo perusahaan / instansi | Pengalaman & pendidikan | 1:1 |

Gambar awal yang dipakai seeder ada di `database/seeders/assets/`.

## Cetak CV

Tekan tombol **Cetak / Simpan PDF** di halaman depan (atau `Ctrl+P`). Saat dicetak, halaman web diganti dokumen CV khusus, bukan tampilan layar yang diperkecil:

- **Header:** foto, nama, headline, kontak berikon (email, WhatsApp, lokasi, media sosial), dan status ketersediaan.
- **Kolom utama:** Profil, Pengalaman Kerja, dan Proyek Pilihan (3 portofolio teratas sesuai urutan di admin).
- **Panel samping:** Keahlian, Pendidikan, dan Sertifikasi.

Semua isi diambil dari panel admin. Latar selalu putih walau situs sedang mode gelap. Kalau datanya panjang, CV berlanjut ke halaman berikutnya tanpa memotong entri.

Pengaturan yang disarankan di dialog cetak:

| Opsi | Nilai |
|---|---|
| Ukuran kertas | A4 |
| Background graphics | Aktif |
| Headers and footers | Nonaktif |
| Tujuan | *Save as PDF* untuk menyimpan sebagai PDF |

Tampilan cetak diatur di `resources/views/components/print-cv.blade.php`.

## Struktur penting

```
app/Http/Controllers/Admin/     Controller panel admin (CRUD, profil, pesan)
app/Http/Requests/              Validasi form
app/Models/                     Model Eloquent
database/migrations/            Struktur database
database/seeders/               Data awal + gambar awal (assets/)
public/images/icons/            File ikon SVG lokal (color/ = ikon berwarna & logo merek)
resources/views/home.blade.php  Halaman depan (termasuk animasi)
resources/views/admin/          Halaman panel admin
resources/views/components/     Komponen Blade (x-icon, x-brand-logo, x-print-cv, x-admin.image-field, ...)
deploy.sh                       Script deploy/update VPS
BLUEPRINT.md                    Spesifikasi lengkap aplikasi
```

## Menjalankan tes

```bash
php artisan test
```

Tes mencakup:
- halaman publik, menu HP, tampilan cetak CV, dan form kontak,
- login admin,
- CRUD dan upload/hapus gambar,
- logo dan fitur crop,
- tes penjaga agar aplikasi tetap tanpa Vite/npm.

## Kredit

- Ikon berwarna: [Microsoft Fluent Emoji](https://github.com/microsoft/fluentui-emoji) (MIT)
- Logo merek: [Simple Icons](https://simpleicons.org) (CC0)
- Ikon UI: [Lucide](https://lucide.dev) (ISC)
- Gambar latar hero contoh: [Unsplash](https://unsplash.com) (Unsplash License). Lihat `database/seeders/assets/CREDITS.md`.
- Crop gambar: [Cropper.js](https://github.com/fengyuanchen/cropperjs) (MIT)

## Lisensi

[MIT](LICENSE) © 2026 amon
