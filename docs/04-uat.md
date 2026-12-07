# UAT dan Verifikasi Rilis L

Tanggal verifikasi: 7 Desember 2026. Lingkungan: lokal (PHP 8.4.26, MySQL 9.3.0,
Node 24, Laravel 13.45, Filament 5.12.5). Produksi belum diuji karena akses
Hostinger belum tersedia.

## 1. Otomatis

| Perintah | Hasil |
|---|---|
| `php artisan test --compact` | **80 tes lulus, 324 assertion** |
| `vendor/bin/pint --test` | Lulus |
| `npm ci && npm run build` | Lulus |
| `php artisan migrate:fresh --seed` | 7 halaman + 2 akun seed |

Cakupan utama: akses CMS dan MFA, peran Admin/Publikasi, publish halaman,
media publik/privat, escaping konten, pratinjau bertanda tangan, sitemap,
robots, header keamanan, dan seluruh halaman publik.

## 2. UAT manual (browser Chromium)

| Uji | Skenario | Hasil |
|---|---|---|
| UAT-01 | Tujuh halaman + privasi dapat dibuka; menu dan CTA benar | Lulus |
| UAT-02 | Login MFA, edit halaman, pratinjau, publish | Lulus (lokal) |
| UAT-03 | Draf/arsip tidak dapat diakses publik | Lulus (tes otomatis) |
| UAT-04 | Lightbox galeri, Escape, 404, privacy, sitemap | Lulus |
| UAT-05 | Pengunjung tidak bisa masuk CMS; input berbahaya di-escape; upload invalid ditolak | Lulus |
| UAT-06 | Responsif 360/768/1024/1440, keyboard, performa, HTTPS/backup | Sebagian (HTTPS & backup produksi menunggu hosting) |
| UAT-Akses | Publikasi ditolak dari Akun CMS, Pengaturan, media privat; Admin penuh | Lulus |
| UAT-Konten | 42 ha, 65 kolam, target 100, fasilitas, angka panen tidak tampil | Lulus |

### Bukti manual

- Tidak ada horizontal overflow pada 8 halaman × 4 lebar (360, 768, 1024, 1440).
- Menu seluler: `aria-expanded` berubah, fokus pindah ke tombol tutup, `Escape`
  menutup, fokus kembali ke tombol menu, scroll body terkunci.
- Lightbox: terbuka dari galeri, `Escape` menutup dialog.
- Lighthouse (Chrome 158, mobile):
  - Performance **100** (FCP 0.8 s, LCP 0.8 s, TBT 10 ms, CLS 0)
  - Accessibility **100**
  - Best Practices **100**
  - SEO **100**
- Backup/restore lokal: dump 36 KB; restore menghasilkan 7 halaman, 7 terjemahan,
  2 akun.

## 3. Konten yang ditahan

Angka panen tahunan, spesies, klaim BIOS/kelulusan hidup, alamat kantor, koordinat,
email/telepon/WhatsApp, harga, dan sertifikasi tidak dimuat. Foto/logo asli belum
ada; placeholder berlabel hanya muncul saat `APP_ENV` bukan `production`.

## 4. Temuan dan tindak lanjut

| Butir | Status |
|---|---|
| Logo asli | Menunggu aset; teks `TERRAQUA` dipakai sementara |
| Foto asli | Menunggu aset dan izin |
| Kontak/koordinat | Menunggu persetujuan; kanal disembunyikan |
| Alur publish + cache | Tanpa cache HTML; publish langsung terlihat. Cache halaman dapat ditambahkan di P1 |
| Pemindaian file | Media editorial L dianggap tepercaya; pemindaian privat masuk T16 |
| Deploy staging/produksi | Menunggu akses Hostinger (T10 terbuka) |
| UAT tanda tangan PIC | Menunggu jadwal perusahaan |


## 5. Verifikasi P2 (lokal)

| Area | Hasil |
|---|---|
| Revisi & persetujuan | Publikasi mengajukan revisi; versi live tidak berubah; Admin menyetujui/menerbitkan; audit tercatat |
| Audit | Login, publish, revisi, inquiry, dokumen, ekspor, retensi tercatat |
| Private storage | Proposal/CV/bukti di disk `local`; unduhan hanya Admin; Publikasi ditolak |
| Retensi | `app:prune-service-data` menghapus record dan berkas lama; terjadwal harian |
| Ekspor | CSV inquiry/lamaran, Admin saja, formula dinetralkan |
| Pengaduan | Tiket + kode akses, tracking privat, tanggapan hanya setelah disetujui, SLA |
| Karier | Lowongan ID/EN, lamaran + CV privat, lowongan tertutup menolak lamaran |
| Analytics | Dashboard agregat tanpa PII; akses Publikasi ditolak |

Catatan: pemindai antivirus produksi belum diverifikasi karena hosting belum tersedia.
