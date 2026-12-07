# T01 — Lingkup dan Inventaris Konten (Paket L)

Status: selesai untuk lingkup paket L (T01–T10). Dokumen ini menjadi acuan konten, aset, rute, dan keputusan terbuka sebelum implementasi.

Acuan: PRD v1.3 §1.3, §2, §4, §5, §6, §15.2–15.3; BACKLOG T01.

## 1. Keputusan lingkup

| Butir | Keputusan | Catatan |
|---|---|---|
| Paket | **L (Lean)** — 7 halaman konten + utilitas | Bukan penawaran yang telah diterima; keputusan komersial tetap di manajemen |
| Bahasa | Indonesia saja | Tanpa language switcher; struktur rute disiapkan untuk P1 |
| Rute publik | `/` tanpa prefix locale | P1 dapat pindah ke `/id`–`/en` tanpa mengubah ID konten |
| CMS | Filament 5 di `/admin` | Dua peran: Admin dan Publikasi |
| Data contoh | Boleh, **wajib berlabel** di lokal/staging | Dihapus sebelum produksi |
| Hosting target | Hostinger non-VPS (PHP 8.3+, MySQL) | Akses belum tersedia; lihat §7 |

Di luar lingkup L: produk/katalog, berita, multilingual, inquiry, peta interaktif,
pengaduan, karier, pusat unduhan, analytics, dan seluruh P2–P3.

## 2. Peta tujuh halaman

Kolom **Status** memakai istilah: **Siap** (fakta jelas di PRD), **Tahan** (menunggu
konfirmasi/izin), **Placeholder** (diisi contoh berlabel saat pengembangan).

### 2.1 Beranda — `/`

| Bagian | Isi | Sumber | Status |
|---|---|---|---|
| Hero | Judul “Budidaya udang di Membalong, Belitung” + foto tambak | §1.3 hlm. 4, §5.1 | Judul siap; foto **Placeholder** |
| Ringkasan | Berdiri 2022, Membalong, 42 ha | §1.3 hlm. 4 | Siap |
| Kolam | 65 kolam operasi “menurut company profile 2026” (A=5, B–F=12) | §1.3 hlm. 4, 6 | Siap dengan keterangan edisi |
| Target 2026 | 100 kolam — hanya sebagai target | §1.3 hlm. 4 | Siap sebagai target |
| Who we are | Profil singkat + CTA About | §1.3 | Placeholder redaksi |
| Our business | Ringkasan Operasional, Teknologi, Keberlanjutan | §1.3 | Siap |
| Statistik panen tahunan | **Tidak ditampilkan** | §1.3 hlm. 4 (angka berbeda) | Tahan |
| CTA | Kontak/WhatsApp bila kanal resmi tersedia | §6.1 | Tahan (kanal) |

### 2.2 Tentang Kami — `/about`

| Isi | Sumber | Status |
|---|---|---|
| Sejarah sejak 2022, budidaya di Membalong | §1.3 hlm. 4 | Siap |
| Visi, misi, nilai | Belum ada redaksi resmi | Placeholder berlabel |
| Manajemen/direksi | Belum ada materi | Tahan |
| Milestone | Belum ada materi | Tahan |
| Rencana ekspansi (akuisisi, hatchery, cold storage) | §1.3 hlm. 18 | Tahan (persetujuan manajemen) |
| Unduh profil perusahaan | PDF publik belum disetujui | Tahan |

### 2.3 Operasional — `/operations`

| Isi | Sumber | Status |
|---|---|---|
| Lokasi Membalong, Pulau Belitung | §1.3 hlm. 4 | Siap |
| Blok A–F: A=5 kolam, B–F=12 kolam (total 65) | §1.3 hlm. 4, 6 | Siap dengan konteks profil 2026 |
| Tandon, reservoir, IPAL, laboratorium kesehatan udang, mes 60 orang | §1.3 hlm. 6, 9 | Siap |
| Ringkasan siklus: persiapan minggu 1–2, tebar minggu 3, pemeliharaan 11–22, panen minggu 14/18/22, 2,5 siklus/tahun | §1.3 hlm. 8 | Siap; minggu 4–10 dan satuan size **Tahan** |
| Alur penjualan Terraqua → trader → pengolah | §1.3 hlm. 11 | Siap; jumlah kontrak aktif **Tahan** |
| Denah/foto blok dan fasilitas | Belum ada foto asli | Placeholder |

### 2.4 Teknologi & Kualitas — `/technology`

| Isi | Sumber | Status |
|---|---|---|
| Reservoir terpusat menampung dan menyaring air laut sebelum ke kolam | §1.3 hlm. 6, 9 | Siap |
| Pemantauan kualitas air, pakan, biosekuriti, laboratorium | §1.3 hlm. 6, 9 | Siap (deskripsi umum) |
| Klaim tingkat kelangsungan hidup >90%, padat tebar, bebas bahan kimia | §1.3 hlm. 9 | **Tahan** (butuh dasar pengukuran) |
| Spesies vannamei, teknologi BIOS | Materi awal saja | **Tahan** |

### 2.5 Keberlanjutan — `/sustainability`

| Isi | Sumber | Status |
|---|---|---|
| Fungsi IPAL dalam pengelolaan air limbah tambak | §1.3 hlm. 6, 9 | Siap |
| Pengelolaan air dan reservoir | §1.3 | Siap |
| Bukti pemantauan, CSR, sertifikasi | Belum ada dokumen | **Tahan** |

### 2.6 Galeri — `/gallery`

| Isi | Sumber | Status |
|---|---|---|
| Foto tambak, fasilitas, panen dengan alt text dan keterangan | Aset perusahaan belum tersedia | **Placeholder** berlabel |
| Video embed opsional | Belum ada | Tidak dibuat |

### 2.7 Kontak — `/contact`

| Isi | Sumber | Status |
|---|---|---|
| Wilayah tambak: Membalong, Belitung | §1.3 hlm. 4 | Siap |
| Alamat kantor, jam layanan | Belum ada | **Tahan** |
| Email, telepon, WhatsApp | Belum ada | **Tahan** — tombol disembunyikan bila kosong |
| Peta/koordinat | Belum ada | **Tahan** — tautan cadangan bila tersedia |

### 2.8 Utilitas

| Halaman | Rute | Status |
|---|---|---|
| Kebijakan privasi | `/privacy` | Placeholder redaksi (wajib ada di semua paket) |
| 404 / 500 | ditangani aplikasi | Siap |
| CMS | `/admin` | Siap (T03–T04) |

## 3. Inventaris aset yang dibutuhkan dari Terraqua

| Aset | Kegunaan | Pemilik usulan | Status |
|---|---|---|---|
| Logotype asli (SVG/PNG resolusi tinggi) | Header, footer, favicon | Corporate Communication | Belum |
| Foto tambak, kolam, panen, fasilitas, tim | Hero, halaman, galeri | Operasional + izin foto | Belum |
| PDF profil perusahaan versi publik | Tautan unduh (bila disetujui) | Manajemen | Belum |
| Alamat kantor, jam layanan | Kontak, footer | Manajemen | Belum |
| Email, telepon, WhatsApp resmi | Kontak, CTA | Manajemen | Belum |
| Koordinat tambak/kantor | Peta | Operasional | Belum |
| Akun sosial media aktif | Footer | Corporate Communication | Belum |
| Domain & akses hosting | Deployment | IT | Belum |
| Penerima pertanyaan bisnis | Notifikasi (P1) | Manajemen | Belum |

Sampai aset tersedia: gunakan placeholder netral berlabel “Foto asli belum tersedia”,
**bukan foto stok**. Placeholder tidak boleh muncul di produksi.

## 4. Data contoh berlabel (lokal/staging)

Seed T04–T08 memakai:

- Fakta yang sudah jelas di §1.3: 2022, Membalong, 42 ha, 65 kolam (A=5, B–F=12),
  100 sebagai target 2026, fasilitas, ringkasan siklus, alur trader.
- Redaksi contoh untuk visi/misi dan profil singkat, ditandai `[Contoh — menunggu
  persetujuan]` pada isi CMS.
- Placeholder gambar SVG dengan label yang sama.

Angka yang ditahan **tidak** dimasukkan sebagai statistik operasional.

## 5. Pemetaan requirement L

| Requirement | Halaman/implementasi | Tiket |
|---|---|---|
| WEB-01 | Beranda | T06 |
| WEB-02 | Tentang Kami | T07 |
| WEB-03 | Operasional | T07 |
| WEB-04 | Teknologi & Kualitas | T07 |
| WEB-05 | Keberlanjutan | T07 |
| WEB-06 | Galeri | T08 |
| WEB-07 | Kontak | T08 |
| WEB-15 | 404/500, empty state | T08 |
| CMS-01–06 | Panel, media, settings, blok beranda | T03–T04 |
| NFR-01–09 | Responsif, performa, SEO, aksesibilitas, keamanan | T09 |

## 6. Rute teknis (usulan, belum aktif)

```text
GET  /                 Beranda
GET  /about            Tentang Kami
GET  /operations       Operasional
GET  /technology       Teknologi & Kualitas
GET  /sustainability   Keberlanjutan
GET  /gallery          Galeri
GET  /contact          Kontak
GET  /privacy          Kebijakan privasi
GET  /admin            Panel Filament (auth + MFA)
```

## 7. Keputusan terbuka (mengacu §15.3)

| ID | Keputusan | Pemilik | Dampak ke L |
|---|---|---|---|
| DEC-01 | Paket L vs Fase 01 penuh | Manajemen | Lingkup dokumen ini memakai L |
| DEC-02 | Approve logo, tagline, palet, desain, sitemap | Corp. Communication | T02/T05; palet dipakai sementara |
| DEC-03 | Realisasi kolam, angka panen, spesifikasi, klaim | Farm Operations | Konten T06–T07 |
| DEC-04 | Paket Hostinger, akses deploy, domain, repo | IT | T10 |
| DEC-06 | PIC dan proses approval konten | Manajemen | Alur publish L |
| DEC-07 | Kebijakan privasi/retensi | Manajemen | T08 (halaman privasi) |

## 8. Kriteria selesai T01

- [x] Tujuh halaman dipetakan ke data §1.3 dan rute.
- [x] Aset yang belum tersedia dan pemiliknya tercatat.
- [x] Keputusan terbuka dan bagian yang ditahan tercatat.
- [x] Fitur yang termasuk/tidak termasuk rilis L jelas.
- [x] Tiket berikutnya (T02–T10) dapat dikerjakan tanpa menebak konten.
