# Deployment, Backup, dan Rollback

Panduan operasional untuk rilis paket L. Acuan: PRD §10.1, §14. Akses Hostinger
belum tersedia, sehingga langkah produksi di bawah belum dijalankan.

## 1. Prasyarat

| Butir | Kebutuhan |
|---|---|
| Paket hosting | Hostinger Web/Cloud dengan PHP 8.3+, MySQL, HTTPS |
| Akses | SSH (opsional), hPanel, Composer 2, cron |
| Domain | Domain utama dan SSL aktif |
| Repositori | Akses deploy (Git atau unggah arsip rilis) |
| Lokal/CI | Node 20+ untuk `npm ci && npm run build` |

## 2. Persiapan rilis

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
vendor/bin/pint --test
php artisan test
```

Sertakan `public/build` pada arsip rilis. Jangan mengandalkan build di server.

## 3. Tata letak direktori

```text
/home/<user>/terraqua/            # aplikasi (di luar web root)
  app/ bootstrap/ config/ database/ resources/ routes/ storage/ vendor/
  .env
/home/<user>/public_html/         # hanya isi public/
  index.php  .htaccess  build/  storage/ (symlink)
```

1. Unggah aplikasi ke luar `public_html`.
2. Salin isi `public/` ke `public_html`.
3. Sesuaikan `public_html/index.php` agar menunjuk
   `require __DIR__.'/../terraqua/vendor/autoload.php';` dan
   `$app = require_once __DIR__.'/../terraqua/bootstrap/app.php';`.
4. Jika memakai subdirektori, sesuaikan `ASSET_URL` dan path build.
5. Buat symlink storage:
   `ln -s /home/<user>/terraqua/storage/app/public /home/<user>/public_html/storage`
6. Beri izin tulis pada `storage/` dan `bootstrap/cache/`.

## 4. Environment

Salin `.env.example` menjadi `.env`, lalu isi:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.example
APP_KEY=            # php artisan key:generate
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
SESSION_DRIVER=database
QUEUE_CONNECTION=database
MAIL_*=
```

Jangan menaruh kredensial seed CMS di `.env` produksi. Buat akun melalui
`php artisan tinker` atau panel. Pengguna dapat mengaktifkan MFA dari profil akun.

## 5. Migrasi dan cache

```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Uji ulang setelah cache dibuat. Jika ada perubahan `.env`, jalankan
`php artisan config:clear` lalu cache lagi.

## 6. Backup sebelum rilis

```bash
mysqldump -u USER -p --single-transaction --no-tablespaces DB > backup-$(date +%F-%H%M).sql
tar -czf media-$(date +%F-%H%M).tar.gz storage/app/public
```

Simpan di luar web root. Uji restore ke database sementara sebelum rilis besar:

```bash
mysql -u USER -p -e "CREATE DATABASE terraqua_restore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u USER -p terraqua_restore < backup.sql
mysql -u USER -p -e "SELECT COUNT(*) FROM terraqua_restore.pages;"
```

Hasil uji lokal (7 Desember 2026): dump 36 KB, restore menghasilkan
`pages=7`, `translations=7`, `users=2`.

## 7. Rollback

1. Aktifkan maintenance: `php artisan down`.
2. Kembalikan kode ke rilis sebelumnya.
3. Restore database dan media dari backup terakhir bila migrasi tidak kompatibel.
4. `php artisan optimize:clear`, lalu cache ulang.
5. `php artisan up`, lalu smoke test.

## 8. Smoke test setelah deploy

- `/`, `/about`, `/operations`, `/technology`, `/sustainability`, `/gallery`,
  `/contact`, `/privacy` merespons 200.
- `/admin` menolak pengunjung. Admin dan Publikasi dapat login dengan sandi. Akun yang mengaktifkan MFA juga harus memasukkan kode verifikasi.
- Publikasi tidak dapat membuka Akun CMS dan Pengaturan Situs.
- Publish/unpublish halaman langsung terlihat di situs dan `/sitemap.xml`.
- Pratinjau bertanda tangan kedaluwarsa setelah 30 menit.
- Unggah media valid berhasil; file >5 MB atau tipe lain ditolak.
- `/robots.txt` menunjuk sitemap dan memblokir `/admin` serta `/preview`.

## 9. Pekerjaan yang menunggu perusahaan

| Butir | Status |
|---|---|
| Akses hPanel/SSH, domain, SSL | Belum tersedia |
| Kredensial database produksi | Belum tersedia |
| Logo dan foto asli | Belum tersedia |
| Kontak resmi dan koordinat | Belum disahkan |
| UAT produksi dan tanda tangan PIC | Menunggu jadwal |

Sampai butir di atas tersedia, rilis hanya dapat diverifikasi di lokal/staging.
