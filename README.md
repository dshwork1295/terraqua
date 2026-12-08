# Terraqua — Website Company Profile

Aplikasi Laravel 13 + Filament 5 untuk website publik PT Terraqua Alam Nusantara
dan panel CMS di `/admin`.

Acuan produk: [`PRD_Terraqua_Alam_Nusantara.md`](./PRD_Terraqua_Alam_Nusantara.md).
Rencana kerja: [`BACKLOG.md`](./BACKLOG.md). Lingkup rilis awal: **paket L (T01–T10)**.

## Stack

| Komponen | Versi |
|---|---|
| PHP | 8.4 (minimum 8.3) |
| Laravel | 13 |
| Filament | 5 |
| Database | MySQL 8+ |
| Frontend | Blade, Tailwind CSS 4, Vite 8 |

## Prasyarat lokal

- PHP 8.3+ dengan ekstensi `pdo_mysql`, `intl`, `mbstring`, `gd`, `zip`, `bcmath`
- Composer 2
- MySQL yang berjalan
- Node.js 20+ dan npm

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu buat database:

```bash
mysql -uroot -e "CREATE DATABASE terraqua CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -uroot -e "CREATE DATABASE terraqua_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Jalankan migrasi dan seed:

```bash
php artisan migrate --seed
```

Seed membuat akun CMS **hanya jika** variabel berikut terisi di `.env`:

```dotenv
TERRAQUA_ADMIN_EMAIL=
TERRAQUA_ADMIN_PASSWORD=
TERRAQUA_PUBLIKASI_EMAIL=
TERRAQUA_PUBLIKASI_PASSWORD=
```

Jangan memakai kredensial contoh di produksi. Untuk lokal, isi nilainya sendiri di
`.env` (berkas ini tidak ikut ter-commit).

Build aset dan jalankan server:

```bash
npm install
npm run build
php artisan serve
```

- Website: <http://localhost:8000>
- CMS: <http://localhost:8000/admin>

## Login CMS dan MFA

MFA (aplikasi authenticator/TOTP) opsional untuk Admin dan Publikasi. Pengguna
dapat mengaktifkannya dari profil akun di panel. Setelah aktif, Filament meminta
kode verifikasi saat login dan menyediakan kode pemulihan saat pengaturan MFA.

Peran akun:

| Peran | Hak |
|---|---|
| **Admin** | Semua modul aktif, pengaturan situs, kontak resmi, akun, layanan privat, audit |
| **Publikasi** | Konten dan media editorial; menerbitkan/menarik konten pada L dan P1 |

Setiap akun memiliki tepat satu peran. Akun nonaktif tidak dapat mengakses panel.

## Perintah pengembangan

```bash
php artisan test              # seluruh test
php artisan test --compact    # ringkas
vendor/bin/pint              # format PHP
vendor/bin/pint --test       # cek format
npm run build                # aset produksi
npm run dev                  # Vite dev server
php artisan migrate:fresh --seed
```

Test memakai database MySQL `terraqua_test` (lihat `phpunit.xml`).

## Struktur penting

```text
app/
  Models/                    # Model Eloquent
  Providers/Filament/        # Panel admin, warna, MFA
  UserRole.php               # Enum peran Admin/Publikasi
database/
  migrations/                # Skema (UUID, UTC)
  seeders/                   # Akun CMS + konten contoh
docs/
  01-scope-inventaris.md     # T01: lingkup, konten, aset, keputusan
  02-desain.md               # T02: token, tipografi, wireframe
resources/
  css/app.css                # Tailwind 4 + design token Terraqua
  views/                     # Blade halaman publik
```

## Status backlog

| Tiket | Status |
|---|---|
| T01 Lingkup & inventaris konten | Selesai — `docs/01-scope-inventaris.md` |
| T02 Desain desktop/seluler | Selesai — `docs/02-desain.md` |
| T03 Aplikasi, basis data, login CMS | Selesai — scaffold, MySQL, Filament, MFA, CI |
| T04 Model konten, media, hak akses | Selesai — resource, policy, dashboard |
| T05 Kerangka situs | Selesai — layout, header/footer, menu seluler |
| T06 Beranda | Selesai |
| T07 Empat halaman profil dan tambak | Selesai |
| T08 Galeri, kontak, utilitas | Selesai |
| T09 Pratinjau, SEO, mutu teknis | Selesai — sitemap, robots, header keamanan, Lighthouse 100 |
| T10 Konten final, UAT, deploy | Sebagian — UAT lokal lulus; deploy menunggu akses Hostinger |
| T11 Konten ID/EN | Selesai — rute /id–/en, switcher, hreflang, sitemap |
| T12 Produk, berita, album, tahapan | Selesai — katalog, berita + filter, album, farming steps |
| T13 Inquiry/kemitraan | Selesai — form, referensi, idempotency, CMS Admin |
| T14 Peta & verifikasi P1 | Selesai — peta + fallback, regresi ID/EN, alur produk→inquiry |
| T15 Revisi, persetujuan, audit | Selesai — revisi versi live, approval Admin, audit log |
| T16 Private storage & retensi | Selesai — disk privat, unduhan ber-policy, prune terjadwal |
| T17 Kemitraan lanjutan & unduhan | Selesai — event, ekspor, proposal privat, pusat dokumen |
| T18 Pengaduan & tracking | Selesai — tiket/kode, SLA, tanggapan disetujui |
| T19 Karier & rekrutmen | Selesai — lowongan, lamaran, CV privat, status |
| T20 Analytics & verifikasi P2 | Selesai — dashboard agregat, audit, uji akses |
| T21 Kajian P3 | Selesai — `docs/05-p3-assessment.md` (belum ada opsi dipilih) |

T10 (produksi) dan verifikasi pemindai T16 menunggu akses hosting.

## Konten yang ditahan

Angka panen tahunan, spesies, klaim BIOS/kelulusan hidup, alamat kantor, koordinat,
kontak resmi, harga, dan sertifikasi **belum ditampilkan** sampai ada materi yang
disahkan. Foto/logo asli belum tersedia; placeholder berlabel hanya boleh muncul di
lokal/staging. Rincian ada di `docs/01-scope-inventaris.md`.

## Deployment (ringkas)

Lihat PRD §10.1. Ringkasnya: arahkan web root hanya ke `public/`, simpan `.env`,
`vendor`, log, dan unggahan privat di luar web root, jalankan `npm ci && npm run build`
di CI, lalu `php artisan migrate --force` setelah backup. Set `APP_DEBUG=false` dan
pastikan HTTPS aktif.
