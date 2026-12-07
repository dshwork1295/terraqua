# PRODUCT REQUIREMENTS DOCUMENT (PRD)
## PT Terraqua Alam Nusantara — Corporate Digital Platform

| Atribut | Keterangan |
|---|---|
| Versi | 1.3 — Draft untuk persetujuan |
| Tanggal revisi | 7 Desember 2026 |
| Produk | Website company profile, CMS, dan layanan digital perusahaan |
| Pemilik produk | PT Terraqua Alam Nusantara (PIC belum ditetapkan) |
| Stack aplikasi | Laravel 13, Filament 5, Blade, Tailwind CSS dan MySQL di Hostinger non-VPS |
| Target platform | Responsive web (desktop, tablet, mobile) |
| Sumber konten perusahaan | Terraqua 2026 Compro.pdf, 19 halaman (Terraqua Business Outlook) |
| Sumber kebutuhan produk | PRD v1.0 tanggal 1 Desember 2026 beserta pemetaan proposal website di §15.4 |
| Status | Usulan pengembangan; bukan kontrak atau persetujuan anggaran |
| Bahasa | ID (paket minimum); ID/EN (target proposal) |

> **Dasar revisi.** Materi perusahaan di §1.3 dan §6 mengacu pada Business Outlook. Paket Lean dan fase P1–P3 mengikuti usulan PRD awal. Pemilihan paket, biaya dan jadwal masih menunggu keputusan perusahaan.

## Daftar isi

1. [Latar belakang, tujuan, indikator](#1-latar-belakang-tujuan-dan-indikator)
2. [Scope dan roadmap](#2-scope-dan-roadmap)
3. [Pengguna dan hak akses](#3-pengguna-dan-hak-akses)
4. [Sitemap dan navigasi](#4-sitemap-dan-navigasi)
5. [UI/UX dan identitas visual](#5-uiux-dan-identitas-visual)
6. [Functional requirements website publik](#6-functional-requirements-website-publik)
7. [Layanan digital](#7-layanan-digital)
8. [CMS dan workflow](#8-cms-dan-workflow)
9. [Model data](#9-model-data)
10. [Arsitektur dan API](#10-arsitektur-dan-api)
11. [Non-functional requirements](#11-non-functional-requirements)
12. [Testing dan acceptance](#12-testing-dan-acceptance)
13. [Backlog dan implementasi](#13-backlog-dan-implementasi)
14. [Serah terima dan batasan komersial](#14-serah-terima-dan-batasan-komersial)
15. [Risiko, keputusan, referensi](#15-risiko-keputusan-dan-referensi)

## 1. Latar belakang, tujuan dan indikator

PT Terraqua Alam Nusantara didirikan pada 2022 dan menjalankan budidaya udang di Membalong, Pulau Belitung. Business Outlook mencatat luas lahan 42 hektare dan 65 kolam produksi yang beroperasi saat profil disusun. Situs memperkenalkan perusahaan, fasilitas tambak, siklus budidaya, pengelolaan air, dan jalur penjualan kepada calon pembeli atau mitra.

### 1.1 Tujuan produk

| ID | Tujuan | Hasil yang diharapkan |
|---|---|---|
| OBJ-01 | Corporate identity | Identitas profesional, informasi resmi yang konsisten |
| OBJ-02 | Business development | Memudahkan calon buyer, distributor, supplier dan mitra menghubungi perusahaan |
| OBJ-03 | Transparansi lingkungan | Informasi pengelolaan lingkungan dan program sosial yang telah disetujui, serta kanal komunikasi |
| OBJ-04 | Corporate services | Mendukung publikasi, rekrutmen dan pengelolaan informasi internal |
| OBJ-05 | Maintainability | Tim perusahaan dapat mengubah konten tanpa perubahan source code |

### 1.2 Indikator keberhasilan (usulan, bukan data aktual)

- Semua halaman dalam scope dapat diakses, responsif, bebas broken link kritis, dan berisi konten yang disetujui.
- Admin dapat mengubah teks dan gambar, mempublikasikan perubahan serta melihat hasilnya tanpa bantuan developer.
- Seluruh form yang diaktifkan memiliki validasi, respons sukses/gagal yang jelas, perlindungan spam dan jalur tindak lanjut.
- Setelah analytics diaktifkan dan disetujui, ukur kunjungan, klik kontak, unduhan, dan konversi inquiry; tetapkan target bisnis setelah baseline 30 hari tersedia.
- Untuk layanan Fase 02, ukur tiket terbuka, waktu respons pertama, waktu penyelesaian dan kepatuhan SLA yang ditetapkan perusahaan. Tidak menjanjikan SLA sebelum SOP disepakati.

### 1.3 Data perusahaan dan penggunaannya di situs

Nomor halaman mengacu pada **Terraqua 2026 Compro.pdf**, dihitung dari sampul sebagai halaman 1. Kolom terakhir menjadi acuan pengisian konten dan pemeriksaan sebelum terbit.

| Materi | Yang tercantum dalam company profile | Penempatan atau keputusan editorial |
|---|---|---|
| Identitas dan lokasi (hlm. 4) | Berdiri pada 2022, tambak di Membalong, Pulau Belitung, luas 42 ha. | Beranda, Tentang Kami dan Operasional. Halaman Kontak dapat memakai nama wilayah sambil menunggu alamat dan titik peta. |
| Kolam produksi (hlm. 4, 6) | Saat profil disusun, 65 kolam beroperasi. Blok A berisi 5 kolam dan blok B hingga F masing-masing 12. Target yang disebut untuk 2026 adalah 100 kolam. | Tampilkan 65 dengan konteks edisi profil. Tampilkan 100 hanya sebagai target, atau perbarui status setelah mendapat angka realisasi bertanggal. |
| Panen tahunan (hlm. 4) | Kartu ringkasan berbunyi “2.4 Million” tanpa satuan. Narasi menyebut potensi 2.000.000 kg per tahun. | Kosongkan statistik panen tahunan di situs sampai tim operasional memastikan angka, satuan, periode, dan apakah angka itu potensi atau realisasi. |
| Fasilitas dan air (hlm. 6, 9) | Kolam tandon, reservoir terpusat untuk menampung dan menyaring air laut, instalasi pengolahan air limbah (IPAL), laboratorium kesehatan udang, serta mes berkapasitas 60 orang. | Operasional menampilkan susunan blok dan fasilitas. Teknologi menjelaskan aliran air dan pemantauan kesehatan. Keberlanjutan menjelaskan fungsi IPAL. |
| Siklus budidaya (hlm. 8) | Persiapan kolam minggu 1–2, penebaran benur minggu 3, pemeliharaan minggu 11–22, dan panen pada minggu 14, 18, 22. Profil menyebut 2,5 siklus/tahun, panen parsial pada size 80 hingga 50, lalu panen raya pada size 30 hingga 20. | Gunakan ringkasan pada halaman Operasional. Pada P1, tampilkan tahapan sesuai minggu di sumber. Tim operasional perlu melengkapi minggu 4–10 dan satuan size sebelum menerbitkan jadwal lengkap atau spesifikasi jual. |
| Keunggulan (hlm. 4, 9) | Profil menyebut tingkat kelangsungan hidup udang >90%, padat tebar, metode bebas bahan kimia, klaim terbesar di Belitung dan kesesuaian standar IPAL. | Materi awal cukup menjelaskan fasilitas dan praktik. Klaim hasil, peringkat, keamanan produk atau pemenuhan standar memerlukan dasar pengukuran atau dokumen pendukung. |
| Jalur penjualan (hlm. 11) | Profil menyebut kontrak dengan lima perusahaan trader. Trader menjual ke perusahaan cold storage untuk pengolahan hasil akhir bagi pasar ekspor. | Operasional atau Kemitraan menjelaskan alur Terraqua → trader → pengolah. Konfirmasi jumlah kontrak aktif bila akan dikutip sebagai kondisi terkini. |
| Gambaran pasar (hlm. 12–13) | Data impor udang dunia 2017–2022 dan peringkat importir 2022. Profil mencantumkan KKP dan ITC Trademap sebagai sumber. | Bahan artikel P1 bila diperlukan. Sertakan periode dan atribusi agar pembaca dapat mengenali data industri historis. |
| Finansial (hlm. 15–16) | Profil memberi ilustrasi 7.000 kg per kolam seluas 1.600 m² dan pendapatan Rp450 juta per kolam yang bergantung harga. Harga rata-rata Rp65.000/kg diberi konteks “Des-Jan 2026”. COGS Rp34.900/kg memuat komponen pakan dan benur. | Bahan penelaahan manajemen. Harga, biaya, dan pendapatan ini memerlukan kejelasan periode serta persetujuan publikasi. Katalog mengarahkan pembeli ke kontak atau formulir untuk meminta penawaran. |
| Pengembangan usaha (hlm. 18) | Dalam rencana penggunaan dana IPO, profil menyebut akuisisi, pembukaan tambak, pembangunan hatchery, serta cold storage dan pengolahan jangka panjang. Target produksi setelah ekspansi 4.375.000 kg/tahun. | Jika disetujui manajemen, muat sebagai rencana bertanggal di Tentang Kami. Pisahkan fasilitas rencana dari daftar fasilitas yang sudah beroperasi. Status IPO dan realisasi ekspansi perlu dikonfirmasi. |

## 2. Scope dan roadmap

### 2.1 Definisi scope

- **L (Lean):** opsi budget Rp5 juta, maksimum tujuh halaman konten utama, satu bahasa, dua peran akun (Admin dan Publikasi), CMS sederhana, tanpa backend layanan terpisah. Bukan pengganti definisi MVP proposal.
- **P1 (Fase 01 proposal / Corporate Website):** seluruh website publik utama, product showcase, berita, galeri, basic inquiry, ID/EN, CMS, SEO dan keamanan.
- **P2 (Fase 02 / Corporate Services):** pengaduan, disposisi, SLA, rekrutmen, advanced partnership, download center, persetujuan konten, audit dan analytics.
- **P3 (Fase 03 / Digital Aquaculture Platform):** opsional, tergantung data, SOP, integrasi dan anggaran.

| Kapabilitas | L | P1 | P2 | P3 |
|---|---|---|---|---|
| Home, About, Operations, Technology, Sustainability, Gallery, Contact | Ya, 7 halaman | Ya | Lanjut | Lanjut |
| Product showcase | Tidak, hanya teks singkat jika ada di Operations | Ya | Lanjut | Lanjut |
| Berita, kategori, pencarian, filter | Tidak | Ya | Lanjut | Lanjut |
| Bahasa ID/EN | ID saja | Ya | Lanjut | Lanjut |
| Form basic business inquiry | Tidak; kontak WhatsApp/email resmi | Ya | Advanced | Lanjut |
| Peta | Tautan atau embed sederhana | Peta lokasi | Lanjut | Peta operasional opsional |
| CMS | Konten dasar, media, kontak, SEO dasar | CMS konten terstruktur | Governance lanjutan | Integrasi |
| Download center | Tidak; tautan PDF profil jika disediakan | Tautan profil | Pusat dokumen | Lanjut |
| Complaint center dan tracking | Tidak; kontak resmi | Tidak | Ya | Lanjut |
| Career dan applicant management | Tidak | Tidak | Ya | Lanjut |
| Hak akses dan audit | Admin dan Publikasi, log dasar | Dua peran yang sama | Persetujuan konten dan audit aktivitas | Lanjut |
| Analytics dashboard | Tidak | Pengukuran dasar jika disetujui | Dashboard lanjutan | Lanjut |
| Traceability, virtual tour 360°, IoT | Tidak | Tidak | Tidak | Opsional |

Catatan: kebijakan privasi yang diperlukan tetap tersedia di semua paket (halaman utilitas, bukan satu dari tujuh halaman konten). L bukan penawaran yang telah diterima. Fase-fase kumulatif; tidak ada biaya atau jadwal fase lanjutan yang disepakati.

### 2.2 Di luar scope website publik

- Marketplace, checkout, payment gateway, transaksi penjualan, ERP, akuntansi, payroll, pengadaan, inventori, kontrol perangkat tambak, prediksi produksi, aplikasi mobile native.
- Fotografi/video drone, penulisan laporan audit, legal review, penerjemahan profesional, pengumpulan data lapangan, integrasi pihak ketiga berbayar, dan biaya cloud/domain/maintenance kecuali diperjanjikan.
- Pada P3, sistem manajemen tambak internal adalah proyek terpisah. Tidak mengakses atau mengendalikan perangkat operasional dari CMS publik.

## 3. Pengguna dan hak akses

### 3.1 Persona

| Persona | Kebutuhan | Journey utama |
|---|---|---|
| Pengunjung umum | Mengenal perusahaan | Home → About → Business → Contact |
| Calon buyer / distributor | Produk, asal dan spesifikasi | Business → Products → Inquiry → Konfirmasi |
| Supplier / mitra | Peluang kerja sama | Partnership → Form → Konfirmasi |
| Masyarakat | Informasi lingkungan dan kanal pengaduan | Sustainability → Contact → Complaint → Tracking privat |
| Calon karyawan | Lowongan dan lamaran | Careers → Detail → Apply → Konfirmasi |
Kelima persona di atas menggunakan situs sebagai pengunjung tanpa akun. Tim bisnis, operasional, lingkungan, HR dan manajemen dapat memberikan bahan atau keputusan kepada pengelola situs sesuai tanggung jawab perusahaan.

### 3.2 Dua peran akun CMS

Sejak paket dasar, setiap akun CMS memiliki tepat satu peran, **Admin** atau **Publikasi**. Hak berikut berlaku pada modul yang sudah diaktifkan.

| Akses | Admin | Publikasi |
|---|---|---|
| Konten website | Akses penuh | Membuat, mengedit, meninjau pratinjau, menerbitkan, menarik dan mengarsipkan halaman, berita, produk, galeri, media editorial dan dokumen publik |
| Persetujuan formal (P2) | Menyetujui atau mengembalikan revisi | Mengajukan revisi dan menerbitkannya setelah disetujui Admin |
| Pengaturan situs dan akun | Mengelola konfigurasi, kontak resmi, pengguna dan penetapan peran | — |
| Layanan privat dan operasional | Mengelola seluruh inquiry, tiket, rekrutmen, lampiran privat, ekspor, laporan dan audit | — |

Server memeriksa peran untuk setiap tindakan dan berkas. Pilihan media bagi Publikasi hanya berisi aset editorial. Admin dapat menangani semua catatan layanan, termasuk yang ditugaskan kepada Admin lain. Pengunjung tetap dapat mengirim formulir publik dan menggunakan kode pelacakan tiket sesuai fase.

## 4. Sitemap dan navigasi

Struktur menu target mengikuti pemetaan proposal website pada PRD v1.0 (§15.4). URL berikut adalah usulan teknis, bukan alamat situs aktif.

```text
/[locale]                         Home
  /about                         About Us
  /business                      Our Business
    /operations                  Farm overview
    /technology                  Technology & Quality
    /products                    Product showcase
    /products/[slug]             Product detail (bila dibutuhkan)
  /sustainability                Sustainability
  /media                         Media & Insights
    /news                        News listing
    /news/[slug]                 News detail
    /gallery                     Gallery
    /downloads                   Download Center (P2)
  /partnership                   Partnership / RFQ
  /careers                       Career listing (P2)
    /[slug]                      Job detail & apply
  /contact                       Contact
    /complaints                  Complaint submission (P2)
    /complaints/track            Private tracking (P2)
  /privacy                       Privacy policy
  /legal                         Legal notices (jika disetujui)
/admin                           Protected CMS
```

P1 memakai prefix `/id` dan `/en`, pengalihan root ke bahasa default, slug per locale, dan pasangan terjemahan melalui ID konten. L dapat menggunakan `/` atau `/id` secara konsisten, tanpa language switcher. Sitemap L: Home, About, Operations, Technology, Sustainability, Gallery, Contact; subhalaman lain tidak dibuat dan tidak menampilkan menu mati. Privacy dan halaman 404/500 merupakan utilitas.

Global header: logotype asli, menu desktop/mobile, CTA Contact/Partner With Us sesuai scope, pilihan bahasa hanya jika tersedia. Footer: alamat yang disahkan, kontak, navigasi, sosial media yang aktif, privasi, copyright dinamis. Pencarian P1 terbatas pada berita; pencarian global tidak wajib. Navigasi mobile harus bisa ditutup dengan Escape dan mengembalikan fokus.

## 5. UI/UX dan identitas visual

### 5.1 Design direction (proposal website, hlm. 03–05 menurut PRD v1.0)

Business Outlook menggunakan logotype TERRAQUA dengan warna biru dan aksen sian. Judul awal beranda dapat memakai “Budidaya udang di Membalong, Belitung”. Tagline “Growing with Nature, Powered by Technology” dan token warna berikut merupakan usulan desain dari PRD awal. Pertahankan logotype TERRAQUA dari file perusahaan; jangan menggambar ulang atau mengubah bentuk huruf. Gunakan aset vector/resolusi tinggi bila tersedia. Logo, tagline dan palet final perlu persetujuan.

| Design token | Hex | Penggunaan |
|---|---|---|
| `brand-primary` | `#173394` | CTA utama, link, elemen brand |
| `brand-navy` | `#101F48` | Header/footer, hero overlay, heading |
| `brand-teal` | `#117C85` | Aksen laut, section highlight |
| `surface-mist` | `#F3F6FB` | Latar section, card |
| `surface-white` | `#FFFFFF` | Latar utama |

Tipografi: Plus Jakarta Sans atau Manrope untuk heading (pilih satu; default Plus Jakarta Sans), Inter untuk body. Desain editorial, whitespace luas, minim dekorasi, grid desktop 12 kolom, tablet 8, mobile 4; container maksimal usulan 1280px, padding mobile 20px. Headline desktop 56–72px, mobile 34–44px, body 16–18px; gunakan `clamp()` dan line-height yang nyaman. Spacing token 4/8/12/16/24/32/48/64/96px. Button minimal target 44px, visible focus. Pastikan kontras AA, termasuk teal di atas latar terang.

Foto: dokumentasi asli tambak, udang, tim, fasilitas, panen. Tidak memakai foto stok yang dapat disalahartikan sebagai lokasi asli. Placeholder hanya di staging dan diberi label. Video hero opsional, muted, ada poster, tanpa autoplay audio, tombol pause jika bergerak terus, fallback gambar dan reduced-motion. Animasi ringan; tidak menghalangi pembacaan.

### 5.2 Komponen reusable

Header, footer, breadcrumbs (halaman detail), hero, section heading, statistics strip, content block, cards operasi/produk/berita, responsive image, timeline, stepper budidaya, gallery grid, lightbox, CTA banner, form fields, alert/toast, skeleton, empty state, pagination, document card dan modal konfirmasi. CMS L hanya menyediakan blok tetap; tidak memerlukan drag-and-drop page builder.

### 5.3 Wireframe homepage

```text
┌──────────────────────────────────────────────────────┐
│ TERRAQUA          Menu utama               CTA / ID EN│
├──────────────────────────────────────────────────────┤
│ HERO: Foto/video asli tambak + overlay                │
│ Budidaya udang di Membalong, Belitung                 │
│ Ringkasan singkat   [Explore Our Business] [Contact]  │
├──────────────────────────────────────────────────────┤
│ SEKILAS TERRAQUA: berdiri 2022 | Membalong | 42 ha    │
├──────────────────────────────────────────────────────┤
│ WHO WE ARE: foto + profil singkat + CTA About         │
├──────────────────────────────────────────────────────┤
│ OUR BUSINESS: operations / technology / quality      │
│ Product showcase (P1) + tahapan budidaya             │
├──────────────────────────────────────────────────────┤
│ SUSTAINABILITY: kebijakan, program, dokumentasi        │
├──────────────────────────────────────────────────────┤
│ NEWS & INSIGHTS (P1) / GALLERY (L)                     │
├──────────────────────────────────────────────────────┤
│ LET'S GROW TOGETHER: inquiry (P1) / kontak (L)         │
│ Footer: alamat, kontak, link, legal                   │
└──────────────────────────────────────────────────────┘
```

Beranda dapat menampilkan 42 ha dan 65 kolam dengan keterangan “menurut company profile 2026”. Kartu panen tahunan menunggu penyelesaian perbedaan angka di §1.3. Tombol kontak memakai kanal resmi yang telah diberikan perusahaan.

## 6. Functional requirements website publik

Setiap requirement berlaku sejak fase yang disebut. L juga mencakup fitur dasar yang tercantum; P1 melanjutkan L. Acceptance criteria (AC) merupakan kondisi terukur saat UAT.

| ID / fase | Requirement | Acceptance criteria |
|---|---|---|
| WEB-01 L | Home: hero, ringkasan, about, operations, technology, sustainability, CTA | Semua section yang memiliki konten terpublikasi tampil sesuai urutan; blok kosong tidak muncul; CTA menuju tujuan yang valid |
| WEB-02 L | About: profil, sejarah, visi-misi, nilai, manajemen/milestone dan legalitas publik jika tersedia | Konten dapat diedit admin; item yang tidak disahkan tersembunyi |
| WEB-03 L | Operasional tambak Membalong, blok A–F, fasilitas dan dokumentasi (§1.3) | CMS mengubah judul, isi, foto dan informasi; alamat/peta sesuai data yang disahkan |
| WEB-04 L | Teknologi dan mutu budidaya melalui reservoir, pemantauan kualitas air, pakan, biosekuriti dan laboratorium kesehatan udang | Hanya deskripsi yang disetujui; tidak mengklaim SOP atau teknologi yang belum dikonfirmasi |
| WEB-05 L | Keberlanjutan melalui pengelolaan air dan IPAL, ditambah program lain bila tersedia dokumennya | Kebijakan/dokumentasi terpublikasi tampil; tidak ada klaim lingkungan fiktif |
| WEB-06 L | Gallery: daftar foto dan video embed opsional | Foto lazy-load, alt text; lightbox keyboard-friendly; video tidak autoplay audio |
| WEB-07 L | Contact: kantor, tambak, kontak resmi, peta sederhana | Klik telepon, email, WhatsApp, map menuju tujuan benar; jika belum disediakan, CTA disembunyikan |
| WEB-08 P1 | Katalog udang budidaya Membalong dengan asal dan ukuran panen. Spesies dan satuan ukuran diisi setelah dikonfirmasi | Produk unpublished tidak tampil; CTA inquiry membawa referensi produk; tanpa checkout, harga/stok fiktif |
| WEB-09 P1 | Farming process: persiapan, seleksi benur, penebaran, pembesaran, monitoring, panen | Tahapan dapat disusun admin; isi selaras SOP; bisa dibaca tanpa JS interaktif |
| WEB-10 P1 | News & Insights: list, detail, featured, related, kategori, filter tahun, search, share | Kombinasi filter valid; empty state; hasil hanya artikel published; URL detail dan metadata benar |
| WEB-11 P1 | Gallery terstruktur: album, video, kategori dan lightbox | Album dapat dibuat/disembunyikan; thumbnail dan file valid; navigasi keyboard tersedia |
| WEB-12 P1 | Multilingual: ID/EN | Switcher membawa pengunjung ke terjemahan ekuivalen; jika tidak ada, label jelas dan kembali ke halaman bahasa tujuan; tidak mencampur bahasa diam-diam |
| WEB-13 P1 | Peta lokasi kantor dan tambak | Marker dari koordinat yang disetujui; atribusi provider; fallback tautan lokasi jika gagal memuat |
| WEB-14 P2 | Download center: profil, brosur, spesifikasi, laporan, sertifikat publik | Hanya dokumen approved/published tersedia; judul, tipe, ukuran dan versi tampil; dokumen ditarik tidak dapat diakses publik |
| WEB-15 L | Error dan state global | 404 valid, fallback 500 tanpa detail internal, loading/empty/error state jelas; form tidak kehilangan isi pada error yang dapat dipulihkan |
| WEB-16 P1 | Pengumuman resmi melalui berita | Dapat ditandai pernyataan resmi; persetujuan PIC sebelum publish; tanpa memublikasikan tuduhan yang belum diverifikasi |

### 6.1 Isi setiap halaman

| Halaman | Konten awal dan interaksi |
|---|---|
| Beranda (L) | Foto tambak dengan izin penggunaan, pengantar singkat, lokasi, tahun berdiri, luas lahan dan tautan ke Operasional serta Kontak. Tambahkan berita dan produk pada P1. |
| Tentang Kami (L) | Sejarah sejak 2022 dan kegiatan budidaya di Membalong. Visi-misi, nilai, direksi serta rencana ekspansi dapat ditambahkan setelah redaksi disetujui. Tautan unduh memerlukan versi profil yang disetujui untuk publik, termasuk peninjauan bagian finansial. |
| Operasional (L) | Denah atau foto blok A–F, jumlah kolam, tandon, laboratorium, mes, ringkasan siklus budidaya, dan alur penjualan melalui trader. Pada P1, halaman bisnis menghubungkan operasi, tahapan budidaya, teknologi dan katalog. |
| Teknologi & Kualitas (L) | Jelaskan bagaimana reservoir menyaring air laut sebelum air dialirkan ke kolam, serta peran pemantauan kualitas air, pakan, biosekuriti dan laboratorium. |
| Keberlanjutan (L) | Jelaskan peran IPAL dalam pengelolaan air limbah tambak. Bukti pemantauan, program CSR, atau sertifikasi dapat ditambahkan saat tersedia. |
| Galeri (L) | Foto tambak, fasilitas atau panen dengan keterangan dan teks alternatif. Pada P1, kelompokkan media berdasarkan album atau kategori. |
| Kontak (L) | Cantumkan wilayah tambak. Aktifkan email, telepon, WhatsApp dan peta sesuai kanal serta koordinat yang dikonfirmasi. Alamat kantor dan jam layanan masih perlu dilengkapi. |
| Produk & Kemitraan (P1) | Tampilkan asal hasil budidaya dan spesifikasi yang telah disahkan. Pengunjung memilih produk dan mengirim kebutuhan ukuran atau volume melalui formulir. |
| Berita & Wawasan (P1) | Daftar dan detail artikel, tanggal, kategori, pencarian dan artikel terkait. Data pasar hlm. 12–13 dapat menjadi artikel dengan periode dan sumber yang jelas. |
| Layanan perusahaan (P2) | Pusat unduhan, karier dan lamaran, serta pengaduan dan pelacakan privat. Persyaratan operasional terdapat pada §7–8. |

### 6.2 Copy dan editorial

Untuk setiap angka, simpan rujukan halaman, satuan, periode, dan keterangannya (realisasi, potensi, target atau ilustrasi). Persetujuan redaksi mengikuti alur CMS pada §8. Pada paket L keterangan ini cukup ditulis dalam blok konten dan keterangannya diperiksa saat UAT.

Dalam PRD awal terdapat rujukan ke angka 42,4 ha. Revisi menggunakan 42 ha sesuai hlm. 4 Business Outlook. Kantor Jakarta Selatan, spesies vannamei, teknologi BIOS, dan daya listrik 865 kVA hanya disebut dalam materi awal. Tahan rincian tersebut sampai perusahaan memberikan konfirmasi. Sertifikasi, lowongan aktif, nama mitra, laporan CSR, dan kontak resmi juga menunggu materi perusahaan.

## 7. Layanan digital

### 7.1 Partnership & Product Inquiry (P1 dasar, P2 lanjutan)

**User story:** Sebagai calon mitra, saya ingin mengirim kebutuhan bisnis tanpa membuat akun agar tim Terraqua dapat menghubungi saya.

| Field | Tipe | Validasi |
|---|---|---|
| Nama | String | Wajib, 2–100 karakter |
| Perusahaan | String | Wajib, 2–150 karakter |
| Email bisnis | Email | Wajib, valid, maks. 254 karakter |
| Telepon | String | Opsional, 7–20 digit setelah normalisasi |
| Jenis kerja sama | Enum | Wajib: buyer/distributor, supplier/vendor, investasi, teknologi, lainnya |
| Produk | Relasi / string | Opsional; product ID valid jika dipilih dari katalog |
| Kebutuhan volume / ukuran | String | Opsional, maks. 300 karakter, satuan dijelaskan |
| Pesan | Text | Wajib, 10–3000 karakter |
| Proposal (P2) | File | Opsional, PDF maks. 10 MB, scan sebelum dapat dibuka |
| Persetujuan privasi | Boolean | Wajib, rekam versi pemberitahuan dan waktu |

Flow P1:

```mermaid
flowchart TD
 A[Visitor membuka Partnership atau Product] --> B[Isi form]
 B --> C{Validasi dan anti-spam lulus?}
 C -- Tidak --> D[Tampilkan kesalahan dan pertahankan input]
 D --> B
 C -- Ya --> E[Simpan inquiry]
 E --> F[Tampilkan konfirmasi dan nomor referensi]
 E --> G[Notifikasi Admin penanggung jawab bisnis]
 G --> H[Admin baca dan hubungi pengirim]
 H --> I[Catat tindak lanjut atau tutup]
```

P1: simpan inquiry, daftar admin, detail, status sederhana New/Closed, notifikasi internal, pencatatan hasil ringkas. P2: penugasan, kategori, catatan komunikasi, histori status, attachment, filter dan ekspor terbatas. RFQ adalah permintaan penawaran, bukan penawaran yang mengikat atau transaksi online. Tidak membuat akun atau mengungkap harga otomatis.

| ID | Requirement / AC |
|---|---|
| BIZ-01 P1 | Form valid menghasilkan tepat satu record dan nomor referensi; retry dengan idempotency key tidak menggandakan record |
| BIZ-02 P1 | Email notifikasi kepada PIC tidak memuat lampiran privat atau informasi berlebihan; kegagalan email tidak menghapus data; admin dapat retry |
| BIZ-03 P1 | Admin dapat melihat daftar dan detail inquiry serta menutup inquiry dengan catatan |
| BIZ-04 P2 | Status New → Review → Follow-up → Closed; setiap transisi tercatat dengan actor dan waktu; reopening hanya oleh Admin dengan alasan |
| BIZ-05 P2 | Admin dapat menugaskan inquiry ke akun Admin, mencatat aktivitas, mencari/filter, dan ekspor data minimum dengan audit |
| BIZ-06 P2 | Attachment disimpan private; file invalid, terlalu besar atau belum lulus pemindaian tidak bisa dibuka |

### 7.2 Community Feedback & Complaint (P2)

**User story:** Sebagai masyarakat, saya ingin menyampaikan masukan/pengaduan, termasuk secara anonim, dan mengecek status secara privat tanpa membuka isi laporan kepada orang lain.

| Field | Tipe | Validasi |
|---|---|---|
| Kategori | Enum konfigurasi | Wajib; contoh lingkungan, operasional, sosial, lainnya |
| Lokasi kejadian | String | Wajib, 3–250 karakter; bukan wajib alamat pribadi |
| Tanggal kejadian | Date | Opsional, tidak melebihi tanggal sekarang |
| Kronologi | Text | Wajib, 20–5000 karakter |
| Anonim | Boolean | Default false; jika true, tidak meminta identitas |
| Nama | String | Opsional sesuai SOP; disembunyikan pada mode anonim |
| Email / telepon | String | Opsional, format valid, tidak wajib untuk anonim |
| Bukti | Files | Opsional, maksimal 3 file; JPG/PNG/PDF maks. 10 MB/file; video jika disetujui dan infrastruktur tersedia |
| Persetujuan privasi | Boolean | Wajib, rekam versi dan waktu |

Saat laporan tersimpan, berikan nomor tiket (mis. `TQ-CMP-2026-XXXX`, hanya ilustrasi format) dan kode akses acak minimal 128-bit yang ditampilkan satu kali; simpan hash, bukan token plaintext. Tracking memerlukan kedua nilai melalui POST; tidak menaruh kode pada URL, log, analytics atau email umum. Tracking hanya menampilkan nomor tiket, status publik, tanggal dan respons yang disetujui untuk pelapor. Tidak menampilkan catatan internal, identitas petugas, dokumen bukti atau data pelapor. Email opsional tidak digunakan sebagai satu-satunya bukti kepemilikan tiket. Jika kode hilang, gunakan SOP pemulihan yang disetujui; tanpa verifikasi yang memadai, jangan membuka akses.

```mermaid
flowchart TD
 A[Pengunjung mengirim laporan] --> B{Validasi dan anti-spam}
 B -- Gagal --> A
 B -- Lulus --> C[Generate tiket dan kode akses privat]
 C --> D[Verifikasi oleh Admin bersama PIC lingkungan]
 D --> E{Laporan layak ditindaklanjuti?}
 E -- Perlu informasi --> F[Permintaan informasi melalui kanal privat]
 F --> D
 E -- Tidak --> G[Tutup dengan alasan yang disetujui]
 E -- Ya --> H[Penugasan ke Admin penanggung jawab]
 H --> I[Investigasi dan tindak lanjut]
 I --> J[Review tanggapan publik terbatas]
 J --> K[Sampaikan hasil kepada pelapor]
 K --> L[Selesai]
```

Status internal: New, Verification, Needs Information, Assigned, In Progress, Response Review, Resolved, Closed. Status publik: Diterima, Verifikasi, Diproses, Perlu Informasi, Selesai/Ditutup. Aturan: setiap perubahan harus mengikuti transisi yang diizinkan; penutupan wajib alasan; reopen hanya oleh Admin; tanggapan privat wajib ditinjau sebelum ditampilkan; catatan investigasi tidak pernah masuk respons tracking. Perusahaan menetapkan SLA respons pertama dan penyelesaian per kategori; default belum ditentukan. Deadline dihitung menurut kalender/jam layanan yang disepakati. Reminder hanya bila modul SLA diaktifkan.

| ID | Requirement / AC |
|---|---|
| CMP-01 | Form anonim berhasil tanpa nama/kontak; data yang tidak dibutuhkan tidak dikumpulkan |
| CMP-02 | Tiket/kode unik, hanya kombinasi yang benar dapat melihat status; salah kode dan tiket memberikan respons generik; rate-limit percobaan |
| CMP-03 | Admin memverifikasi, mendisposisikan, mencatat investigasi dan merespons; riwayat immutable secara aplikasi |
| CMP-04 | Admin dapat menangani setiap tiket. Akses Publikasi ke daftar, detail dan bukti privat ditolak, termasuk melalui URL langsung |
| CMP-05 | SLA dapat dikonfigurasi setelah SOP; indikator overdue sesuai deadline; status selesai menghentikan timer yang relevan |
| CMP-06 | Bukti private, validasi MIME dan signature, pemindaian, URL akses singkat; data personal tidak dikirim ke analytics |
| CMP-07 | Tracking/response tidak mengungkap isi catatan internal; penutupan/reopening tercatat; export terbatas dan diaudit |

### 7.3 Careers & Recruitment (P2)

Lowongan: title, slug, department, location, employment type, summary, responsibilities, qualifications, opened_at, closing_at, status draft/published/closed, application instructions, SEO. Hanya lowongan yang disahkan HRD dapat dipublikasikan; setelah tenggat, tombol apply nonaktif dan halaman detail menampilkan status closed.

Form lamaran:

| Field | Validasi |
|---|---|
| Job ID | Wajib; posisi aktif dan masih menerima lamaran |
| Nama | Wajib, 2–100 karakter |
| Email | Wajib, valid |
| Telepon | Wajib, format valid |
| Domisili | Opsional, kota/kabupaten, bukan alamat lengkap |
| Pendidikan / pengalaman | Opsional sesuai kebutuhan posisi, maks. 1000 karakter |
| CV | Wajib, PDF maks. 10 MB, file scan |
| Cover letter | Opsional, maks. 2000 karakter |
| Persetujuan privasi | Wajib; versi pemberitahuan dan waktu dicatat |

Jangan meminta NIK, kartu keluarga, rekening, data kesehatan atau informasi sensitif yang tidak diperlukan pada form awal. Jangan mengumpulkan data pelamar untuk pemasaran. Hanya Admin dapat membuka CV dan menyiapkan laporan agregat bagi manajemen. Pengiriman ulang untuk job dan email yang sama ditangani secara konsisten sesuai SOP (default usulan: cegah duplikasi, sediakan kanal HR untuk pembaruan CV).

```mermaid
flowchart LR
 A[Lowongan published] --> B[Visitor apply]
 B --> C[Validasi posisi, form dan CV]
 C --> D[Application received]
 D --> E[HR screening]
 E --> F[Interview / seleksi]
 F --> G{Keputusan}
 G --> H[Hired]
 G --> I[Rejected]
 E --> I
 D --> J[Withdrawn sesuai permintaan]
```

Status: Received → Screening → Selection → Offered → Hired/Rejected; Withdrawn dari status nonterminal yang relevan. Admin menambahkan catatan, filter, unduh CV setelah scan dan ekspor data minimum. Notifikasi keputusan berdasarkan SOP; tidak otomatis menjanjikan penerimaan kerja. Tidak ada scoring AI atau ranking otomatis kandidat.

| ID | Requirement / AC |
|---|---|
| JOB-01 | Admin mengelola, menerbitkan dan menutup lowongan sesuai materi dari HRD; list dapat difilter lokasi/departemen |
| JOB-02 | Posisi tertutup tidak menerima lamaran, termasuk melalui direct API dan race saat deadline |
| JOB-03 | CV valid tersimpan private; konfirmasi lamaran hanya setelah record berhasil dibuat |
| JOB-04 | Screening/status/catatan hanya dapat diubah Admin; histori tercatat |
| JOB-05 | CV dan export tidak tersedia publik; log export dan kebijakan retensi berjalan |
| JOB-06 | Pesan konfirmasi tidak membocorkan data pelamar lain; duplikasi tertangani tanpa enumerasi publik |

### 7.4 Fitur opsional P3 — batasan dan prasyarat

| ID | Modul | Requirement konseptual / acceptance gate |
|---|---|---|
| ADV-01 | Traceability batch & QR | Batch ID unik, origin, species, harvest date, hasil kualitas yang diizinkan. QR menuju halaman publik read-only; batch draft/revoked tidak menampilkan detail. Prasyarat: data batch valid dan penanggung jawab kualitas |
| ADV-02 | Virtual tour 360° | Media asli, viewer keyboard-friendly, fallback foto; hanya area yang disetujui. Prasyarat: dokumentasi, izin dan hosting media |
| ADV-03 | Supplier/partner portal | Di luar cakupan website dua peran. Mitra memakai formulir publik. Opsi portal berakun dari PRD awal memerlukan proyek tersendiri |
| ADV-04 | Harvest availability | Informasi ketersediaan yang disetujui dan timestamp; data stale diberi label, tanpa janji stok real-time. Prasyarat: sumber data dan interval sinkronisasi |
| ADV-05 | Environmental monitoring / IoT | Integrasi read-only, validasi unit/timestamp, status stale/missing, agregasi publik yang disetujui. Prasyarat: sensor, API, kualitas data dan network isolation |
| ADV-06 | Internal farm management | Sistem terpisah, integrasi terbatas melalui API; discovery dan PRD tersendiri sebelum implementasi |

P3 tidak termasuk dalam deliverable L, P1 atau P2. Detail teknis, skema sensor, kapasitas perangkat, serta SOP produksi belum tersedia dan tidak diasumsikan. Wajib technical discovery, threat model dan persetujuan komersial baru.

## 8. CMS dan workflow

### 8.1 Dashboard dan modul

| ID / fase | Modul | Functional requirements dan AC |
|---|---|---|
| CMS-01 L | Authentication | Login, logout, reset password atau reset admin aman, session expiry, MFA untuk kedua peran CMS; akses tanpa auth ditolak |
| CMS-02 L | Dashboard | Tampilkan status konten dan quick links; tanpa angka dummy; hanya modul aktif |
| CMS-03 L | Page management | Edit heading, rich text, hero, foto, CTA dan SEO. Kontak resmi dikelola di pengaturan oleh Admin; preview; publish/unpublish; konten publik hanya versi published |
| CMS-04 L | Media library | Upload/replace/archive aset, alt text, caption, metadata; cek referensi sebelum hapus; batas file; preview |
| CMS-05 L | Website settings | Logo, alamat, email, telepon, link sosial, footer, default metadata; validasi URL dan format |
| CMS-06 L | Home sections | Edit isi dan visibilitas section tetap; urutan dinamis pada P1 bila dibutuhkan |
| CMS-07 P1 | Structured content | CRUD profil, milestone, fasilitas, teknologi, langkah budidaya, statistik, produk dan sustainability |
| CMS-08 P1 | News | CRUD article, slug unik, category, tag, cover, preview, featured, schedule jika diaktifkan, publish/unpublish |
| CMS-09 P1 | Localization | Kelola konten ID/EN per locale; status publish independen; pasangan bahasa melalui ID yang sama |
| CMS-10 P1 | Basic inquiry | Daftar, detail, status, notifikasi dan catatan ringkas; data privat |
| CMS-11 P2 | Download management | Upload, klasifikasi, versi, approval, publish/revoke dokumen |
| CMS-12 P2 | Advanced partnership | Penugasan, histori, kategori, filter dan export sesuai BIZ-04–06 |
| CMS-13 P2 | Complaint management | Ticketing, disposisi, SLA, respon, tracking dan audit sesuai CMP-01–07 |
| CMS-14 P2 | Recruitment | Kelola lowongan, lamaran, CV, screening, status dan export sesuai JOB-01–06 |
| CMS-15 P2 | Governance | Admin mengundang atau menonaktifkan pengguna, menetapkan salah satu dari dua peran, meninjau revisi dan melihat audit |
| CMS-16 P2 | Analytics dashboard | Dasbor Admin untuk trafik, konten teratas, inquiry dan layanan; agregat, tanpa PII; tampilkan rentang tanggal dan sumber |

Panel Filament menyediakan formulir dan tabel. Tim mengimplementasikan model konten, pratinjau serta tindakan terbit/tarik. Admin dan Publikasi dapat melihat preview draft editorial melalui session/URL berumur pendek; preview tidak terindeks dan tidak dapat dicache publik. Semua rich text disanitasi; HTML/JS arbitrer tidak diizinkan. Penghapusan default arsip/soft-delete, kecuali retensi data privat membutuhkan penghapusan permanen terkontrol.

### 8.2 Workflow publikasi

Pada L dan P1, Admin dan Publikasi dapat membuat draf, melihat pratinjau, menerbitkan dan menarik konten editorial. Persetujuan konten dilakukan melalui PIC sesuai SOP di luar sistem bila approval formal belum ada. Pada P2, Publikasi atau Admin dapat mengajukan revisi. Admin memutuskan persetujuan dan kedua peran dapat menerbitkan versi yang disetujui.

```mermaid
stateDiagram-v2
 [*] --> Draft
 Draft --> Review: Submit
 Review --> Draft: Request changes
 Review --> Approved: Approve
 Approved --> Draft: Edit approved content
 Approved --> Published: Publish / scheduled publish
 Published --> Archived: Unpublish / archive
 Archived --> Draft: Restore as draft
```

Edit konten published membuat draft revisi; versi publik sebelumnya tetap terlihat sampai revisi disetujui dan dipublikasikan. `Approved` tidak otomatis berarti `Published`. Jika materi membutuhkan pemeriksa independen, persetujuan dilakukan oleh akun Admin lain dari pembuat revisi. Perubahan konten yang telah di-approve mereset persetujuan. Schedule memakai waktu Asia/Jakarta untuk tampilan, UTC di database; job publish harus idempotent dan mencatat kegagalan. Scope L tidak perlu scheduler khusus.

### 8.3 Audit dan notifikasi

Audit P2: actor ID, action, entity type/ID, timestamp, request ID, ringkasan field berubah, status sebelum/sesudah. Hindari password, token, CV, isi laporan, dan salinan PII di audit. Catat login gagal, perubahan role, publish, export, download privat, perubahan tiket dan lamaran. L/P1 minimal log autentikasi, perubahan konten dan error operasional sesuai kemampuan CMS.

Notifikasi: inquiry, pengaduan dan lamaran masuk ke Admin penanggung jawab. Permintaan persetujuan konten masuk ke Admin. Keputusan revisi dikirim ke pengaju. Email hanya memuat referensi dan tautan CMS; akses tetap membutuhkan autentikasi. Gunakan job/retry terbatas, delivery status, deduplication; kegagalan notifikasi tidak membatalkan record utama. Template ID/EN sesuai locale jika fitur diaktifkan.

## 9. Model data

### 9.1 Konvensi

Gunakan MySQL Hostinger, model Eloquent dan migrasi Laravel. UUID untuk ID, `created_at`/`updated_at` UTC, `created_by`/`updated_by` jika relevan, `deleted_at` untuk arsip sesuai kebutuhan, `version` untuk optimistic concurrency. Gunakan FK, index, unique constraint dan transaksi untuk perubahan multi-record. Field pribadi hanya disimpan pada tabel layanan yang relevan. Default semua dokumen/media privat kecuali ditandai approved public. Tipe kolom relasi harus sama dengan kunci yang dirujuk, termasuk user_id di tabel sesi. Tabel antrean bawaan Laravel memakai nama jobs. Tabel lowongan aplikasi memakai nama vacancies.

### 9.2 Entitas konten

| Entity | Fase | Field inti dan constraint |
|---|---|---|
| users | L | id, email unique, password (hash Laravel), display_name, role enum(admin, publikasi) wajib, active, konfigurasi MFA Filament dengan secret terenkripsi, last_login_at |
| sessions | L | skema session database Laravel dengan user_id berindeks, payload dan last_activity. Cabut sesi saat akun dinonaktifkan atau diubah perannya |
| site_settings | L | site_name, logo_id, default_locale, contacts, social_links, footer, seo_defaults |
| pages | L | id, page_key unique, template, status, published_at, version |
| page_translations | L/P1 | page_id, locale, title, slug, blocks JSON, meta_title, meta_description, og_media_id, status; unique(page_id,locale), unique(locale,slug) pada namespace page |
| media_assets | L | id, storage_key unique, mime, size_bytes, alt, caption, visibility, scan_status, checksum, uploaded_by |
| gallery_albums | P1 | id, title/slug per locale, cover_id, sort_order, status |
| gallery_items | L | id, album_id nullable, media_id atau video_url, caption, sort_order, status |
| company_milestones | P1 | id, date/year, title, description, sort_order, status, locale |
| management_profiles | P1 | id, name, position, photo_id, biography, sort_order, status |
| farm_locations | P1 | id, name, address, lat/lng, description, status, verified_at |
| farm_facilities | P1 | id, farm_id, title, description, media_id, sort_order, status |
| farming_steps | P1 | id, sort_order, title, description, media_id, status |
| company_statistics | P1 | id, label, value, unit, source_note internal, verified_by, verified_at, status |
| products | P1 | id, species, origin, status, updated_at |
| product_translations | P1 | product_id, locale, name, slug, description, specifications JSON, size_note, SEO, status |
| sustainability_entries | P1 | id, category, title, content, media_id, approved_document_id, status, locale |
| news_articles | P1 | id, author_id, cover_id, category_id, featured, published_at |
| news_translations | P1 | article_id, locale, slug, title, excerpt, content, SEO, status, scheduled_at; unique(locale,slug) |
| news_categories / tags | P1 | id, name/slug per locale, sort_order; article_tags pivot |
| documents | P2 | id, title, category, public_asset_id, version, effective_date, status, approved_by, approved_at |
| content_revisions | P2 | id, entity_type/id, locale, revision_number, content_snapshot, status, reviewer_id, decision_at |

Pada L, profil perusahaan, fasilitas, langkah dasar, statistik, sustainability dan galeri sederhana boleh berupa field/block CMS, tidak perlu membuat seluruh tabel terpisah. P1 menormalisasi entitas yang perlu filter/reuse. Terjemahan ID saja pada L; pada P1 semua konten editorial yang perlu bahasa ganda menggunakan translation table/locale field dengan status independen, termasuk album, profil dan fasilitas.

### 9.3 Entitas layanan dan governance

| Entity | Fase | Field inti dan constraint |
|---|---|---|
| inquiries | P1 | id, reference unique, name, company, email, phone, partnership_type, product_id nullable, requirements, message, status, assigned_to, privacy_version, consent_at |
| inquiry_events | P2 | inquiry_id, actor_id, type, from_status, to_status, note, created_at |
| complaints | P2 | id, ticket_number unique, access_token_hash, category, location, occurred_on, description, anonymous, name/email/phone nullable, status, assignee_id, first_response_due_at, resolution_due_at, closed_at, privacy_version, consent_at |
| complaint_events | P2 | complaint_id, actor_id, from_status, to_status, internal_note, public_response, response_approved_at, timestamp |
| vacancies | P2 | id, department, location, employment_type, open_at, close_at, status, created_by |
| vacancy_translations | P2 | vacancy_id, locale, title, slug, summary, qualifications, responsibilities, instructions, SEO, status |
| applications | P2 | id, vacancy_id, reference unique, full_name, email, phone, domicile, experience, cv_asset_id, cover_letter, status, privacy_version, consent_at, received_at |
| application_events | P2 | application_id, actor_id, from_status, to_status, note, timestamp |
| service_attachments | P2 | id, entity_type, entity_id, media_asset_id; validasi parent dan izin per objek; private |
| audit_logs | P2 | id, actor_id, action, entity_type/id, summary, request_id, timestamp; append-only untuk role aplikasi |
| notification_jobs | P1 | id, event_type, entity_id, template, recipient reference, status, attempts, next_retry_at, dedupe_key unique |
| sla_policies | P2 | id, category, response_duration, resolution_duration, calendar, active, version |
| consent_records | P1 | id, entity_type/id, purpose, notice_version, accepted_at, withdrawn_at nullable |
| idempotency_keys | P1 | scope, key_hash, payload_hash, resource_id, expires_at; unique(scope,key_hash) |

Index: published/status + published_at, slug + locale, gallery sort, inquiry status/created_at/assignee, complaint ticket/status/due_at/assignee, vacancies status/close_at/location/department, applications vacancy/status/created_at, audit timestamp/entity. Index PII hanya jika benar-benar diperlukan untuk filter admin; jangan full-text-index kronologi laporan dan CV publik. Penghapusan parent dengan histori privat mengikuti aturan retensi, bukan cascade tanpa kontrol.

### 9.4 ERD logis

```mermaid
erDiagram
 PAGES ||--o{ PAGE_TRANSLATIONS : localizes
 NEWS_ARTICLES ||--o{ NEWS_TRANSLATIONS : localizes
 NEWS_CATEGORIES ||--o{ NEWS_ARTICLES : groups
 GALLERY_ALBUMS o|--o{ GALLERY_ITEMS : contains
 MEDIA_ASSETS ||--o{ GALLERY_ITEMS : displays
 FARM_LOCATIONS ||--o{ FARM_FACILITIES : includes
 PRODUCTS ||--o{ PRODUCT_TRANSLATIONS : localizes
 PRODUCTS o|--o{ INQUIRIES : referenced_by
 INQUIRIES ||--o{ INQUIRY_EVENTS : tracks
 COMPLAINTS ||--o{ COMPLAINT_EVENTS : tracks
 VACANCIES ||--o{ VACANCY_TRANSLATIONS : localizes
 VACANCIES ||--o{ APPLICATIONS : receives
 MEDIA_ASSETS ||--o{ APPLICATIONS : cv
 APPLICATIONS ||--o{ APPLICATION_EVENTS : tracks
 USERS o|--o{ AUDIT_LOGS : performs
```

P3 entitas awal (belum final): harvest_batches, batch_quality_records, availability_snapshots, environmental_observations. Baru dirancang detail setelah penilaian sumber data, SOP dan isolasi jaringan.

## 10. Arsitektur dan API

### 10.1 Arsitektur aplikasi

Website publik, panel CMS, dan formulir layanan berjalan dalam satu aplikasi Laravel 13. Seluruh fase website memakai MySQL pada paket Hostinger non-VPS. Modul ditambahkan mengikuti scope §2.

| Bagian | Implementasi |
|---|---|
| Publik | Controller Laravel membaca konten terbit dari Eloquent. Blade merender HTML, Tailwind CSS mengatur tampilan dan Vite membangun aset di mesin pengembang atau CI. |
| CMS | Panel Filament 5 pada `/admin` menyediakan Resource, form dan action. Buat aksi eksplisit untuk pratinjau, terbit dan tarik. Validasi transisi status pada server untuk setiap jalur perubahan. |
| Akun dan otorisasi | Gunakan autentikasi sesi Laravel dan wajibkan MFA Filament bagi Admin serta Publikasi. Terapkan Laravel Policies pada resource, aksi khusus dan unduhan. Halaman admin di luar panel memakai perlindungan sesi dan MFA yang setara. |
| Data dan media | Eloquent, migrasi dan transaksi memakai koneksi MySQL. Simpan unggahan di direktori persisten yang dipertahankan saat deploy. Bedakan media editorial publik dari draf, CV dan lampiran privat. Aplikasi memeriksa izin atau status terbit sebelum menyajikan berkas yang aksesnya dibatasi. |
| Layanan P1/P2 | Simpan permintaan sebelum mengantrekan notifikasi setelah transaksi berhasil. Gunakan Laravel Mail dan antrean database. Di shared hosting, jalankan perintah Artisan terjadwal melalui cron hPanel. Batasi durasi worker, cegah proses tumpang tindih, dan uji pengiriman ulang. |

#### Deployment di Hostinger

1. Gunakan paket Web atau Cloud dengan akses yang diperlukan untuk deployment. Untuk alur SSH, periksa ketersediaan SSH dan Composer 2 pada paket tujuan. Samakan PHP web dan CLI pada versi **8.3 atau lebih baru** yang didukung dependensi terkunci. Periksa ekstensi termasuk `pdo_mysql` dan `intl` melalui `composer2 check-platform-reqs --no-dev` pada lingkungan tujuan.
2. Tempatkan hanya isi direktori `public/` Laravel di web root domain. Jika paket menggunakan `public_html` tetap, tempatkan aplikasi di luar direktori tersebut, sesuaikan path bootstrap pada entry point dan public path Laravel dengan tata letak aktual. Simpan `.env`, vendor, log, cadangan dan unggahan privat di luar web root. Berikan akses tulis pada `storage/` dan `bootstrap/cache/`.
3. Instal dependensi dari lockfile, kompilasi aset dengan `npm ci && npm run build` di lokal/CI dan sertakan `public/build` pada rilis. Konfigurasikan HTTPS, kredensial MySQL dari hPanel, serta `APP_KEY` tetap per lingkungan. Gunakan `APP_DEBUG=false` di produksi.
4. Sebelum rilis, cadangkan database dan media. Jalankan migrasi yang telah diuji dengan `php artisan migrate --force` pada target yang benar, lalu perbarui cache konfigurasi dan view. Uji akses publik, login MFA, publish/unpublish, dan media dari rilis sebelumnya. Siapkan pemulihan kode, database dan media bila rilis harus dikembalikan.
5. Untuk fase dengan antrean, jadwalkan worker terbatas, misalnya `queue:work database --stop-when-empty --max-time=50`, melalui Laravel Scheduler dan cron hPanel dengan interval yang tersedia pada paket. Sesuaikan tenggat pengiriman dan retry dengan interval aktual. Saat modul lampiran privat diaktifkan, sediakan pemindaian yang dapat dijalankan pada hosting atau layanan yang disetujui. Berkas yang gagal dipindai tetap di karantina.

Referensi teknis untuk pelaksana. [Deployment Laravel 13](https://laravel.com/docs/13.x/deployment) · [Antrean Laravel](https://laravel.com/docs/13.x/queues) · [MFA Filament 5](https://filamentphp.com/docs/5.x/users/multi-factor-authentication) · [Composer di Hostinger](https://www.hostinger.com/support/5792078-how-to-use-composer-at-hostinger/) · [Cron di hPanel](https://www.hostinger.com/support/1583465-how-to-set-up-a-cron-job-at-hostinger/)

### 10.2 Struktur repository

```text
app/
  Models/                  # Entitas dan relasi Eloquent
  Policies/                # Akses per tindakan dan objek
  Filament/Resources/      # Form, tabel dan aksi panel
  Providers/Filament/      # Pengaturan panel dan MFA
  Http/Controllers/        # Halaman publik, formulir, unduhan
  Http/Requests/           # Validasi permintaan
  Jobs/                    # Pengiriman layanan yang sudah aktif
database/migrations/
resources/views/           # Blade untuk halaman publik
resources/css/
resources/js/
routes/web.php
routes/console.php
storage/app/
public/
tests/Feature/
tests/Unit/
```

Sertakan `composer.lock`, `package-lock.json`, `.env.example` tanpa rahasia, serta petunjuk build, deploy dan restore. P1 dan P2 memperluas aplikasi serta skema migrasi yang sama.

### 10.3 Konvensi rute dan API

Tabel §10.4–10.5 mendeskripsikan operasi dan batas akses. Pada website Blade dan Filament, routes web, controller dan panel actions dapat langsung memenuhi kontrak tersebut. Gunakan validasi server dan policies yang sama pada setiap jalur masuk. Tambahkan endpoint JSON jika ada pemanggil yang membutuhkannya. Untuk endpoint JSON berlaku ketentuan berikut.

Base `/api/v1`, JSON UTF-8, kebab-case routes, UTC ISO 8601, pagination `page`, `limit` (default 20, max 100), `locale=id|en`, filter whitelist. Error format konsisten (`code`, `message`, `fieldErrors`, `requestId`), tanpa stack trace. HTTP 200/201/204, 400 malformed, 401 unauthenticated, 403 forbidden, 404 missing/hidden, 409 conflict, 413 file too large, 422 validation, 429 rate limit, 500 generic. Guest writes gunakan idempotency key untuk retry pada P1/P2. Jangan memasukkan email, kode tiket atau token ke query string/log.

### 10.4 Public endpoints (bila custom API diperlukan)

| Method & route | Fase | Tujuan / constraint |
|---|---|---|
| GET `/public/settings` | L | Hanya settings publik whitelist |
| GET `/public/pages/:key` | L | Published locale content only |
| GET `/public/gallery` | L | Published items, pagination bila dibutuhkan |
| GET `/public/farms` | P1 | Approved location/facilities |
| GET `/public/products` | P1 | Published showcase |
| GET `/public/products/:slug` | P1 | Detail published |
| GET `/public/news` | P1 | Filter q/category/year, pagination, featured |
| GET `/public/news/:slug` | P1 | Published detail dan related |
| GET `/public/news/categories` | P1 | Category list |
| POST `/public/inquiries` | P1 | Validasi form, CAPTCHA, rate limit, idempotency |
| GET `/public/downloads` | P2 | Approved document metadata |
| GET `/public/downloads/:id/file` | P2 | Validasi status; file/short-lived redirect sesuai kebijakan |
| POST `/public/complaints` | P2 | Form dan attachment private, generate ticket + access code |
| POST `/public/complaints/track` | P2 | Ticket + access code, respons minimal, no-store |
| POST `/public/complaints/reply` | P2 | Opsional sesuai SOP, autentikasi kode, data minimal |
| GET `/public/jobs` | P2 | Published/open, filter dept/location |
| GET `/public/jobs/:slug` | P2 | Detail publik, closed indicator |
| POST `/public/jobs/:id/applications` | P2 | Form multipart, validasi deadline dan CV, idempotency |

### 10.5 Admin endpoints (protected)

| Method & route | Fase | Keterangan |
|---|---|---|
| POST `/auth/login`, `/auth/logout`, `/auth/mfa/verify` | L | Login panel Filament, verifikasi MFA dan pencabutan sesi Laravel |
| GET `/auth/me` | L | User + permission minimum |
| GET/PATCH `/admin/settings` | L | Konfigurasi dan kontak resmi, khusus Admin |
| GET/PATCH `/admin/pages/:id` | L | Draft/content update + version check |
| POST `/admin/pages/:id/publish` / `/unpublish` | L | Authorized publish, invalidate public cache |
| GET/POST `/admin/media` | L | List/upload |
| PATCH/DELETE `/admin/media/:id` | L | Edit/archive dengan cek referensi |
| GET/POST `/admin/content/:type` | P1 | CRUD collection type yang di-whitelist |
| GET/PATCH/DELETE `/admin/content/:type/:id` | P1 | Detail/update/archive, permission per type |
| POST `/admin/content/:type/:id/publish` / `/unpublish` | P1 | Publication control |
| GET `/admin/inquiries`, `/admin/inquiries/:id` | P1 | Daftar dan detail privat |
| POST `/admin/inquiries/:id/status` | P1 | Allowed transitions |
| POST `/admin/inquiries/:id/assign` / `/notes` | P2 | Assign, notes, audit |
| GET `/admin/complaints`, `/admin/complaints/:id` | P2 | Scoped access |
| POST `/admin/complaints/:id/assign` / `/status` / `/responses` | P2 | Validated workflow |
| GET/POST `/admin/jobs` | P2 | Khusus Admin, daftar dan buat lowongan |
| PATCH `/admin/jobs/:id` | P2 | Update, publish/close via actions |
| GET `/admin/applications`, `/admin/applications/:id` | P2 | Khusus Admin, daftar dan detail lamaran |
| POST `/admin/applications/:id/status` / `/notes` | P2 | Screening workflow |
| GET `/admin/private-files/:id` | P2 | Parent object authorization, scan check, audited short-lived URL |
| POST `/admin/exports/:type` | P2 | Permission, filters, audit, bounded export, no formula injection |
| POST `/admin/revisions/:id/submit` / `/approve` / `/reject` / `/publish` | P2 | State transition and reviewer authorization |
| GET/POST `/admin/users` | L | Admin mengelola akun melalui CMS dan memilih Admin atau Publikasi |
| PATCH `/admin/users/:id` | L | Khusus Admin. Perubahan peran atau penonaktifan akun mencabut sesi lama |
| GET `/admin/audit-logs`, `/admin/analytics` | P2 | Filtered, scoped, no PII in aggregates |
| GET/PATCH `/admin/sla-policies` | P2 | Konfigurasi oleh Admin |

### 10.6 Contoh kontrak inquiry (P1)

```json
{
  "name": "Contoh Mitra",
  "company": "Perusahaan Contoh",
  "email": "buyer@example.com",
  "phone": null,
  "partnershipType": "buyer_distributor",
  "productId": null,
  "requirements": "Mohon informasi ukuran dan ketersediaan hasil panen",
  "message": "Kami ingin berdiskusi mengenai kemungkinan kerja sama.",
  "privacyAccepted": true,
  "privacyVersion": "v1",
  "captchaToken": "<token>"
}
```

Response `201 Created` (data simulasi):

```json
{
  "data": {
    "reference": "TQ-INQ-DEMO-001",
    "status": "received"
  },
  "message": "Pengajuan telah diterima. Tim kami akan menindaklanjuti melalui kontak yang diberikan."
}
```

Response 422: `{"code":"VALIDATION_ERROR","message":"Periksa kembali isian.","fieldErrors":{"email":"Format email tidak valid."},"requestId":"..."}`. Pada complaint response, kode akses hanya dikembalikan pada submission pertama dengan `Cache-Control: no-store`; tidak dikirim ulang dari endpoint publik sembarangan. Retry aman untuk complaint harus dirancang khusus agar kode akses tidak hilang tanpa menyimpan plaintext secara permanen; pilihan teknis final diputuskan pada P2.

## 11. Non-functional requirements

| ID | Area | Target rancangan / acceptance |
|---|---|---|
| NFR-01 | Responsive | Lulus layout 360, 768, 1024, 1440px; tidak ada horizontal overflow tak disengaja |
| NFR-02 | Performance | Target Core Web Vitals p75: LCP ≤ 2.5s, INP ≤ 200ms, CLS ≤ 0.1 bila field data tersedia; UAT memakai Lighthouse mobile sebagai proxy, target performance ≥ 85 pada halaman inti dengan aset final. Bukan jaminan semua koneksi |
| NFR-03 | Media | Responsive WebP/AVIF jika didukung, dimensi eksplisit, lazy-load di bawah fold, hero poster teroptimasi; video tidak wajib dimuat pada mobile |
| NFR-04 | SEO | Metadata per halaman, canonical, sitemap hanya published, robots, hreflang untuk pasangan bahasa P1, Organization/Breadcrumb/Article structured data jika sesuai data aktual; admin/staging noindex dan staging auth |
| NFR-05 | Accessibility | Target WCAG 2.2 AA sebagai standar desain; keyboard, focus, contrast, heading order, labels, error association, alt text, reduced motion; audit manual dan otomatis |
| NFR-06 | Authentication | HTTPS, secure HttpOnly SameSite cookie/session, CSRF sesuai auth, MFA untuk kedua peran CMS, password hashing kuat (provider/Argon2id jika custom), reset token single-use, rate-limit login, revoke session saat disable |
| NFR-07 | Authorization | Server-side RBAC/ownership; deny by default; protected admin route tidak cukup tanpa API checks; uji IDOR/BOLA dan draft leakage |
| NFR-08 | Input security | Server-side validation, escaping/sanitization, parameterized SQL/ORM, CSP dan security headers; validasi redirect dan external link; anti-spam CAPTCHA pada public forms |
| NFR-09 | File security | Allowlist MIME+signature, size cap, random storage key, quarantine dan scan untuk upload privat, deny executable/SVG tak tepercaya, signed URL singkat; reject file berbahaya |
| NFR-10 | Privacy | Data minimization, notice per form, hak akses/penghapusan melalui kanal resmi, retensi yang disetujui, encrypted transport dan encryption-at-rest sesuai layanan, tanpa PII ke analytics |
| NFR-11 | Reliability | DB transaction, unique constraints, idempotency public writes, retry notifikasi, health check, graceful error handling |
| NFR-12 | Backup | Usulan backup DB harian dan media sesuai kebutuhan; retensi awal 7–30 hari sebagai opsi yang harus disepakati; uji restore sebelum serah terima. RPO/RTO kontraktual belum ditentukan |
| NFR-13 | Monitoring | Error log tanpa rahasia/PII, request ID, uptime/health alert jika hosting/maintenance disepakati, disk/DB usage monitoring |
| NFR-14 | Browser | Chrome, Edge, Firefox dan Safari versi modern yang didukung saat UAT, termasuk iOS Safari dan Android Chrome |
| NFR-15 | Deployment | Staging terisolasi, HTTPS production, environment secrets, migration tervalidasi, rollback plan, lockfile dan CI test |
| NFR-16 | Maintainability | PHP 8.3+, Laravel Pint, pengujian Laravel, model dan migrasi, panduan konfigurasi serta deployment; tidak ada kredensial hardcode |

### 11.1 Retensi, keamanan dan kepemilikan data

Perusahaan menetapkan tujuan pemrosesan, PIC, kanal permintaan hak pengguna, durasi retensi per inquiry/pengaduan/lamaran/log/backup, dasar dan pemberitahuan privasi yang sesuai. PRD tidak menetapkan kepatuhan hukum yang telah diaudit. Usulan mekanisme: scheduled cleanup untuk record expired setelah pemeriksaan legal hold; audit hasil tanpa isi data; penghapusan file terkait; backup mengikuti masa retensi dan pembatasan restore. Jangan mengaktifkan form sensitif P2 sebelum SOP, notifikasi privasi, storage privat, scan, role dan retensi tersedia. Aktifkan MFA wajib di panel Filament; jangan melemahkan keamanan karena paket ekonomis.

### 11.2 SEO, caching dan publikasi

Render halaman publik dengan Blade. Setelah transaksi publish/unpublish berhasil, hapus cache halaman, sitemap, metadata dan OG terkait agar permintaan berikutnya membaca versi terbaru. Public cache hanya memuat konten yang telah disetujui; admin, preview, form submission dan tracking memakai no-store. Dokumen publik yang perlu pencabutan cepat harus dilayani melalui gate yang memeriksa status, atau CDN purge dengan prosedur teruji; pencabutan tidak dapat menghapus salinan yang telah diunduh pihak lain. Hindari mengindeks halaman pencarian internal dengan parameter berlebih.

### 11.3 Environment variables (contoh, tanpa secret)

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=
APP_KEY=
APP_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
SESSION_DRIVER=database
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=

CAPTCHA_SITE_KEY=
CAPTCHA_SECRET_KEY=
ANALYTICS_ENABLED=false
FEATURE_INQUIRY=false
FEATURE_COMPLAINTS=false
FEATURE_CAREERS=false
FEATURE_DOWNLOAD_CENTER=false
FEATURE_MULTILINGUAL=false
```

Feature flag harus diperiksa di server, route, navigation, CMS dan API; bukan sekadar menyembunyikan tombol. Stack L tidak memerlukan variabel integrasi yang tidak digunakan. `.env.example` tidak memuat nilai asli; rahasia diserahkan melalui kanal aman.

## 12. Testing dan acceptance

### 12.1 Strategi QA

- Jalankan Laravel Pint, test suite Laravel dan build Vite di CI. Gunakan MySQL terisolasi untuk uji migrasi, constraint dan transaksi. Verifikasi aksi panel Filament sebagai Admin, Publikasi, serta pengunjung.
- Unit: validasi schema, sanitizer, slug, permission, status transitions, token hash, SLA calculation dan locale fallback.
- Integration: DB constraints, CMS publish, storage access, submission idempotency, notifikasi retry, RBAC, file scan, cache invalidation.
- E2E: alur publik dan admin sesuai scope; uji mobile dan keyboard; smoke test pada staging dan production setelah deploy.
- Security: dependency audit, session/CSRF, rate limit, draft leakage, authorization lintas role/objek, file upload, export formula injection, no PII in logs.
- Performance/SEO: Lighthouse, sitemap, canonical, robots, hreflang, metadata, gambar/CLS; uji menggunakan konten final.

### 12.2 UAT checklist utama

| Test | Fase | Skenario dan hasil yang diharapkan |
|---|---|---|
| UAT-01 | L | Tujuh halaman utama dapat dinavigasi, mobile menu dan CTA benar; tidak ada placeholder/data dummy |
| UAT-02 | L | Admin login/MFA, edit hero/foto/kontak, preview, publish; perubahan terlihat tanpa perubahan kode |
| UAT-Akses | L–P2 | Uji kedua akun lewat UI dan API. Publikasi dapat menerbitkan konten sesuai §8.2. Aksesnya ke pengaturan, pengguna, data layanan, berkas privat dan audit ditolak. Admin dapat mengakses seluruh modul aktif. |
| UAT-03 | L | Draft/archived tidak dapat diakses langsung atau via cache publik |
| UAT-04 | L | Gallery, alt text, lightbox, link email/WA/peta, 404, sitemap dan privacy berfungsi |
| UAT-05 | L | Pengguna tak login tidak dapat masuk CMS; input unsafe disanitasi; upload invalid ditolak |
| UAT-06 | L | Responsive, keyboard, performance baseline, HTTPS, backup/restore dan smoke test lulus |
| UAT-Konten | L/P1 | Cocokkan lokasi, 42 ha, susunan 65 kolam dan fasilitas dengan §1.3. Jika angka 100 ditampilkan, periksa label target 2026. Pastikan angka panen yang masih berselisih serta harga ilustratif tidak tampil sebagai statistik operasional atau penawaran. |
| UAT-07 | P1 | Switching ID/EN, metadata/hreflang dan fallback terjemahan sesuai kebijakan |
| UAT-08 | P1 | News search/filter/related, produk dan farm steps hanya menampilkan konten published |
| UAT-09 | P1 | Inquiry valid tercatat satu kali; spam, invalid form, dan duplicate retry tertangani |
| UAT-10 | P1 | Admin dapat membaca dan menutup inquiry. Akses Publikasi ke inquiry ditolak; email failure tidak menghilangkan record |
| UAT-11 | P2 | Complaint anonim, tiket/kode benar dan salah, disposition, response review, tracking privat dan SLA |
| UAT-12 | P2 | Admin publish/close job, upload CV valid/invalid, status pelamar dan export; closed job menolak apply |
| UAT-13 | P2 | Publikasi mengajukan revisi dan Admin menyetujuinya, draft perubahan tidak menimpa versi live sampai publish |
| UAT-14 | P2 | Akses lintas role/objek ditolak; download privat authorized; audit tersedia; file revoke bekerja |
| UAT-15 | P2 | Retensi/cleanup sesuai kebijakan, data pribadi tidak muncul di public API/log/analytics |
| UAT-16 | P3 | Gate per fitur P3 yang dipilih dalam cakupan website (§7.4) dipenuhi dan acceptance terpisah ditandatangani |

### 12.3 Definition of Done

- Requirement ID dan AC terpenuhi pada scope aktif, code reviewed, lint/build/test lulus.
- Tidak ada defect severity kritis/tinggi yang menghambat launch atau menimbulkan kebocoran data; defect rendah dicatat dan disepakati.
- Konten dan visual approved oleh PIC; tidak ada data dummy pada production.
- Deployment, HTTPS, backup/restore, access credentials, dokumentasi admin dan handover selesai.
- UAT ditandatangani PIC; perubahan setelah persetujuan masuk change request kecuali defect terhadap scope yang disepakati.

## 13. Backlog dan implementasi

### 13.1 Backlog prioritas (dependency-aware)

| Epic / task | Prioritas | Fase | PIC teknis usulan | Dependency |
|---|---|---|---|---|
| EP-01 / T01 Scope approval, sitemap, PIC, asset inventory | P0 | L | PM/client | — |
| EP-01 / T02 Wireframe & design tokens sesuai logo | P0 | L | UI/UX | T01 |
| EP-02 / T03 Laravel 13, MySQL, migrasi, CI, panel Filament dan MFA | P0 | L | Full-stack | T01 |
| EP-02 / T04 Media, settings, page schema, hak Admin dan Publikasi | P0 | L | Full-stack | T03 |
| EP-03 / T05 Header/footer/layout, shared components | P0 | L | Frontend | T02, T03 |
| EP-03 / T06 Homepage | P0 | L | Frontend | T04, T05 |
| EP-03 / T07 About, Operations, Technology, Sustainability | P0 | L | Frontend | T04, T05 |
| EP-03 / T08 Gallery, Contact, privacy, 404/500 | P0 | L | Frontend | T04, T05 |
| EP-04 / T09 Publish/preview, SEO, optimization, hardening | P0 | L | Full-stack | T06–08 |
| EP-04 / T10 Content entry, QA, UAT, deployment, training | P0 | L | QA/PM/DevOps | T09, approved content |
| EP-05 / T11 Locale architecture, translation fields, hreflang | P1 | P1 | Full-stack | T03–05 |
| EP-05 / T12 Product, farm structure, news, gallery albums | P1 | P1 | Full-stack | T04, T11 |
| EP-06 / T13 Basic inquiry, CAPTCHA, storage, email retry | P1 | P1 | Backend/Frontend | T03–05, PIC/SOP |
| EP-06 / T14 Map, analytics basic, regression, P1 launch | P1 | P1 | Frontend/QA | T11–13 |
| EP-07 / T15 Pembatasan modul layanan untuk dua peran, revisions, audit, notifications | P1 | P2 | Backend | T03, scope P2 |
| EP-08 / T16 Private storage, scan, retention, export controls | P1 | P2 | Backend/DevOps | T15, privacy SOP |
| EP-08 / T17 Advanced partnership & download center | P1 | P2 | Full-stack | T13, T15–16 |
| EP-09 / T18 Complaint, tracking, assignment, SLA | P1 | P2 | Full-stack | T15–16, HSE SOP |
| EP-10 / T19 Careers, applications, dasbor rekrutmen Admin | P1 | P2 | Full-stack | T15–16, HR SOP |
| EP-11 / T20 Analytics dashboard, security QA, UAT | P1 | P2 | QA/Backend | T17–19 |
| EP-12 / T21 Discovery traceability/IoT and separate PRDs | P2 | P3 | Architect/client | Data and budget approval |

P0 = wajib untuk paket L; P1 = prioritas target fase terkait; P2 = opsional/discovery. Nomor P0/P1/P2 pada kolom prioritas bukan fase. Desain dan fondasi teknis bisa paralel setelah T01. Frontend dapat memakai fixture berlabel pada staging sementara schema/API dikerjakan; hapus fixture sebelum production. Modul P2 dapat dikerjakan paralel setelah shared governance dan private storage selesai.

### 13.2 Rencana kerja L (estimasi 7–14 hari kerja, tidak mengikat)

| Tahap | Pekerjaan | Deliverable |
|---|---|---|
| 1 | Kickoff, validasi logo, sitemap, konten, hosting | Scope & desain awal |
| 2 | Setup repository, CMS, DB, auth, komponen UI | Fondasi staging |
| 3 | Implementasi halaman dan CMS | Website preview |
| 4 | Isi konten final, revisi desain maksimal 2 putaran terkonsolidasi, QA | Release candidate |
| 5 | UAT, deploy, training, serah terima | Website live + dokumentasi |

Validasi estimasi paket L untuk implementasi draf, pratinjau dan publikasi di Filament saat kickoff. Estimasi berlaku bila aset, feedback dan akses tersedia tepat waktu, scope tetap, dan tidak ada migrasi kompleks. P1/P2 membutuhkan estimasi dan kontrak tambahan; PDF tidak menetapkan jadwal kontraktual. Jika perusahaan menyetujui full P1 sejak awal, rencanakan iterasi khusus localization, content structure, news, inquiry dan regression; jangan memaksakan durasi L.

## 14. Serah terima dan batasan komersial

### 14.1 Deliverables sesuai scope yang disetujui

- Website responsive dengan identitas visual yang disetujui, CMS, konten awal yang disediakan perusahaan, SEO dasar, HTTPS, konfigurasi domain/DNS jika akses diberikan.
- Source code/repository dan instruksi build/deploy, DB migration/schema, `.env.example` tanpa secret, dokumentasi konfigurasi, panduan pengelolaan konten, daftar modul/role aktif, hasil QA dan UAT.
- Serah terima akun admin, domain/cloud dan akses terkait sesuai kepemilikan yang disepakati; transfer kredensial melalui kanal aman, rotasi akun sementara setelah handover.
- Training admin dasar, backup awal, runbook restore/rollback; maintenance dan hosting sesuai perjanjian terpisah.

### 14.2 Usulan batas komersial L (Rp5 juta)

| Item | Usulan batas |
|---|---|
| Harga | Rp5.000.000 untuk L saja apabila disepakati; belum termasuk pajak yang berlaku/biaya pihak ketiga |
| Halaman | Maksimal 7 halaman konten utama + halaman utilitas |
| Bahasa | Indonesia |
| CMS | Dua peran tetap (Admin dan Publikasi), blok tetap, pengelolaan konten dan media |
| Desain | Custom branding berbasis komponen reusable; maksimal 2 putaran revisi desain terkonsolidasi |
| Materi | Logo, teks, foto/video dan data final dari perusahaan; input awal dalam batas konten yang disepakati |
| Pembayaran | Usulan DP 50%, pelunasan 50% setelah UAT dan sebelum serah terima final |
| Durasi | Usulan 7–14 hari kerja sejak scope, DP, materi dan akses siap; tidak termasuk keterlambatan approval |
| Garansi | Usulan 30 hari untuk bug terhadap scope yang disetujui, bukan perubahan fitur |
| Tidak termasuk | Domain, hosting, maintenance berulang, berita, multilingual, RFQ, recruitment, complaint, custom role workflow, IoT, foto/video drone, penerjemahan, biaya perjalanan |

Anggaran Rp5 juta merupakan angka tawar yang disebut pengusul, bukan keputusan Terraqua yang telah dikonfirmasi. Scope dan komersial perlu dituangkan pada penawaran/kontrak terpisah. Perubahan setelah scope freeze: catat permintaan → analisis dampak fitur, biaya dan jadwal → persetujuan tertulis → implementasi → UAT. Jangan menghapus kebutuhan keamanan dasar untuk menekan biaya; kurangi fitur atau revisi anggaran bila diperlukan.

## 15. Risiko, keputusan dan referensi

### 15.1 Risiko dan mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Budget L disamakan dengan seluruh proposal | Scope creep, proyek tidak ekonomis | Scope matrix dan change request tertulis |
| Logo/materi belum final | Revisi berulang, delay | Minta aset asli dan approval per milestone |
| Klaim statistik, BIOS atau lingkungan belum valid | Reputasi dan informasi keliru | Sumber internal, approval PIC, sembunyikan data belum sah |
| Video drone terlalu besar | Website lambat | Poster, kompresi, CDN, fallback mobile |
| Belum ada PIC inquiry/pengaduan/HR | Layanan tidak ditangani | Jangan aktifkan modul sampai PIC dan SOP tersedia |
| Kebocoran CV/pengaduan | Risiko privasi | Private storage, RBAC per objek, MFA, scan, retensi, audit |
| Form spam atau email gagal | Gangguan operasional | Rate limit, CAPTCHA, durable DB record dan retry |
| Ketergantungan API/provider | Biaya/availability berubah | Fallback, konfigurasi provider, budget terpisah |
| Migrasi stack berlebihan | Biaya dan maintenance meningkat | Monolith modular untuk L; ADR dan discovery sebelum migrasi |
| Data sensor/panen tidak tersedia | Fitur P3 tidak akurat | Gate data, read-only, provenance, timestamp, PRD terpisah |

### 15.2 Materi yang perlu dilengkapi

| Keperluan | Data atau keputusan yang masih dibutuhkan |
|---|---|
| Identitas dan aset | Logo asli, foto beresolusi memadai dan izin penggunaannya, versi PDF untuk publik, persetujuan tagline, serta redaksi visi-misi atau manajemen bila akan ditampilkan. |
| Operasional | Pembaruan jumlah kolam per tanggal publikasi, angka panen tahunan beserta satuan dan statusnya, rincian siklus yang belum tercantum, spesies dan satuan size. Konfirmasi BIOS bila tim ingin menampilkannya. |
| Kontak | Alamat dan koordinat yang boleh ditampilkan, email, telepon atau WhatsApp resmi, tautan sosial, domain serta penerima pertanyaan bisnis. |
| Publikasi bisnis dan lingkungan | Keputusan manajemen tentang kontrak trader, informasi finansial dan rencana ekspansi, serta bukti untuk klaim hasil produksi, standar IPAL atau sertifikasi. |
| Pengelola layanan | Penanggung jawab konten, bisnis, lingkungan dan HR. SOP tindak lanjut, retensi data, privasi dan tenggat respons bila modul terkait dipilih. |

### 15.3 Open decisions sebelum development

| ID | Keputusan | Pemilik |
|---|---|---|
| DEC-01 | Pilih paket L Rp5 juta atau Fase 01 proposal penuh | Manajemen / pengusul |
| DEC-02 | Approve logo, tagline, palet, desain dan sitemap | Corporate Communication / Management |
| DEC-03 | Konfirmasi realisasi kolam, selisih angka panen, spesifikasi produk dan klaim tambahan (§1.3, §15.2) | Farm Operations / Management |
| DEC-04 | Paket Hostinger non-VPS, akses deployment, kepemilikan domain dan repository | Tim IT / pengusul |
| DEC-05 | Bahasa, siapa menyediakan terjemahan dan materi | Corporate Communication |
| DEC-06 | PIC dan proses approval konten | Management |
| DEC-07 | SLA, kontak bisnis/HSE/HRD, kebijakan privasi/retensi | Management / PIC terkait |
| DEC-08 | Maintenance, backup, monitoring dan tanggung jawab pasca-launch | Management / vendor |
| DEC-09 | Fase P3, sumber data dan integrasi | Management / Operations / IT |

### 15.4 Pemetaan proposal website yang diwarisi dari PRD v1.0

| Halaman proposal website | Isi sumber | Bagian PRD |
|---|---|---|
| 01 | Judul, konsep, tagline | Header, 1, 5 |
| 02 | Ringkasan eksekutif, sasaran | 1, 3 |
| 03 | Logo, warna, tipografi, bahasa | 5 |
| 04 | Struktur informasi, navigasi | 4 |
| 05 | Konsep homepage | 5.3, 6 |
| 06 | Fitur publik, tahapan budidaya | 6 |
| 07 | Partnership, complaint, recruitment, tata kelola | 7, 11 |
| 08 | CMS, role, approval | 3, 8 |
| 09 | Arsitektur, stack, NFR | 9–12 |
| 10 | Roadmap dan output | 2, 13–14 |
| 11 | Materi, persetujuan, batasan fakta | 15 |

Sumber revisi konten adalah **Terraqua 2026 Compro.pdf** (19 halaman). Rujukan per topik terdapat pada §1.3. Penyederhanaan peran menjadi Admin dan Publikasi mengikuti keputusan pemilik kebutuhan pada revisi v1.2. Arsitektur Laravel 13 dan MySQL Hostinger ditetapkan pada v1.3. Ruang lingkup fitur lainnya, estimasi dan batas komersial berasal dari **PRD_Terraqua_Alam_Nusantara.md** v1.0. Tabel §15.4 menyalin pemetaan proposal website 11 halaman yang tercatat pada v1.0. Proposal itu tidak termasuk dalam kedua lampiran revisi ini.

Referensi latar yang dicantumkan pada v1.0 meliputi [Proposal Tambak Udang](https://id.scribd.com/document/853423463/Proposal-Tambak-Udang-FIX-2), [Companyhouse](https://companyhouse.id/terraqua-alam-nusantara) dan [Allfishnews](https://allfishnews.com/panen-udang-berulang-di-tengah-banyak-tantangan-kenapa-tidak/). Revisi ini menggunakan kedua lampiran pengguna sebagai dasar.

---

**Akhir dokumen — PRD v1.3**
