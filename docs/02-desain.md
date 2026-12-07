# T02 — Desain dan Sistem Komponen (Paket L)

Status: selesai sebagai spesifikasi desain. Implementasi ada di T05–T08.

Acuan: PRD §5, §6.1; T01 (`docs/01-scope-inventaris.md`).

## 1. Prinsip

- Editorial, lapang, minim dekorasi; foto asli menjadi fokus.
- Identitas: logotype TERRAQUA dari file perusahaan (tidak digambar ulang).
- Tagline “Growing with Nature, Powered by Technology” hanya dipakai setelah disetujui.
- Target WCAG 2.2 AA; navigasi keyboard penuh; `prefers-reduced-motion` dihormati.
- Tidak ada foto stok. Placeholder netral dan berlabel selama aset belum ada.

## 2. Design token

| Token | Nilai | Penggunaan |
|---|---|---|
| `brand-primary` | `#173394` | CTA utama, link, elemen brand |
| `brand-navy` | `#101F48` | Header/footer, hero overlay, heading |
| `brand-teal` | `#117C85` | Aksen laut, highlight section |
| `surface-mist` | `#F3F6FB` | Latar section, card |
| `surface-white` | `#FFFFFF` | Latar utama |
| `ink` | `#0F172A` | Teks utama |
| `ink-muted` | `#475569` | Teks sekunder (kontras ≥ 7:1 di putih) |
| `line` | `#E2E8F0` | Garis, border |
| `focus` | `#F59E0B` | Cincin fokus (kontras tinggi di navy/putih) |
| `success` / `danger` | `#15803D` / `#B91C1C` | Status form |

Kontras terverifikasi: `#173394` vs putih ≈ 11:1; `#117C85` vs putih ≈ 4.95:1
(cukup untuk teks normal); teal tidak dipakai untuk teks kecil di atas `surface-mist`
tanpa pengujian ulang.

## 3. Tipografi

| Peran | Keluarga | Ukuran |
|---|---|---|
| Heading | Plus Jakarta Sans (600/700) | `clamp(2.125rem, 4vw + 1rem, 4.5rem)` untuk H1 hero; H2 `clamp(1.75rem, 2.5vw + 1rem, 2.5rem)`; H3 1.25–1.5rem |
| Body | Inter (400/500) | 16–18px, line-height 1.65 |
| Label/eyebrow | Inter 600, uppercase, tracking 0.08em | 12–13px |

Aturan: maksimal satu H1 per halaman; urutan heading tanpa lompatan; panjang baris
55–75 karakter; teks tetap 200% zoom tanpa kehilangan konten.

## 4. Spacing, grid, container

- Skala: 4, 8, 12, 16, 24, 32, 48, 64, 96 px.
- Container maks. 1280px; padding 20px (mobile), 32px (tablet), 48px (desktop).
- Grid: 12 kolom desktop, 8 tablet, 4 mobile; gutter 24/20/16px.
- Breakpoint: 640, 768, 1024, 1280px. Uji wajib 360, 768, 1024, 1440px.

## 5. Komponen reusable

| Komponen | Perilaku |
|---|---|
| Header | Logotype, menu desktop, tombol menu mobile, CTA kontak kondisional |
| Menu mobile | Full-screen/off-canvas; `Escape` menutup, fokus kembali ke tombol, fokus terperangkap, scroll body terkunci |
| Footer | Alamat yang disahkan, kontak tersedia, navigasi, sosial aktif, privasi, copyright dinamis |
| Hero | Foto + overlay navy; tinggi adaptif; teks tetap terbaca tanpa gambar |
| Section heading | Eyebrow + H2 + deskripsi opsional |
| Statistik | Angka + label + keterangan sumber/edisi |
| Card | Operasional/teknologi/keberlanjutan; seluruh kartu dapat diklik |
| Timeline/stepper | Tahapan budidaya; dapat dibaca tanpa JS |
| Gallery grid + lightbox | Alt text, navigasi panah, `Escape` menutup, fokus kembali |
| CTA banner | Judul + satu tombol utama |
| Form field | Label permanen, pesan error terhubung `aria-describedby` |
| Alert/toast | Sukses/gagal, `role="status"`/`alert` |
| Pagination / empty state | Hanya bila dibutuhkan (L: galeri) |
| Document card | Untuk tautan profil bila disetujui (P1) |

Tombol minimal tinggi 44px; state: default, hover, active, focus-visible, disabled.
Cincin fokus 2px `focus` + offset 2px, tidak dihapus.

## 6. Wireframe beranda (desktop)

```text
┌──────────────────────────────────────────────────────────────┐
│ TERRAQUA            Home About Business▾ …        [Contact] │
├──────────────────────────────────────────────────────────────┤
│ HERO: foto tambak + overlay navy                             │
│  Budidaya udang di Membalong, Belitung                       │
│  Ringkasan 1–2 baris                                         │
│  [Explore Our Business]  [Contact]                           │
├──────────────────────────────────────────────────────────────┤
│ 2022 | Membalong, Belitung | 42 ha | 65 kolam*               │
│ *menurut company profile 2026                                │
├──────────────────────────────────────────────────────────────┤
│ WHO WE ARE: foto + profil singkat            [About Us →]    │
├──────────────────────────────────────────────────────────────┤
│ OUR BUSINESS: 3 kartu (Operasional/Teknologi/Keberlanjutan)  │
├──────────────────────────────────────────────────────────────┤
│ SUSTAINABILITY: teks + foto + tautan                         │
├──────────────────────────────────────────────────────────────┤
│ GALLERY: 4–6 thumbnail                                        │
├──────────────────────────────────────────────────────────────┤
│ LET'S GROW TOGETHER: CTA kontak                              │
├──────────────────────────────────────────────────────────────┤
│ Footer: alamat, kontak, navigasi, privasi, ©                 │
└──────────────────────────────────────────────────────────────┘
```

## 7. Wireframe mobile (360px)

```text
┌────────────────────────────┐
│ TERRAQUA              [☰]  │
├────────────────────────────┤
│ HERO (foto + overlay)      │
│ Budidaya udang di          │
│ Membalong, Belitung        │
│ [Explore Business]         │
│ [Contact]                  │
├────────────────────────────┤
│ 2022 · 42 ha · 65 kolam    │
│ (satu kolom, teks 16px)    │
├────────────────────────────┤
│ WHO WE ARE (foto, teks)    │
├────────────────────────────┤
│ Kartu bertumpuk 1 kolom    │
├────────────────────────────┤
│ Galeri 2 kolom             │
├────────────────────────────┤
│ CTA                        │
├────────────────────────────┤
│ Footer bertumpuk           │
└────────────────────────────┘
```

Menu mobile: panel penuh, daftar tautan 18px, tombol tutup 44px, `Escape` dan
klik backdrop menutup; fokus awal ke tautan pertama; setelah tutup fokus kembali
ke tombol menu.

## 8. Halaman dalam

Pola umum: breadcrumb (kecuali beranda) → hero ringkas → section konten → CTA.
Lebar baca maks. 72ch. Tabel/daftar fasilitas memakai definisi list agar terbaca
screen reader.

- **Tentang**: profil, nilai (3 kartu), timeline milestone (bila ada).
- **Operasional**: ringkasan blok A–F dalam tabel responsif, fasilitas, stepper siklus,
  alur penjualan.
- **Teknologi**: alur air (reservoir → kolam) sebagai daftar bernomor, kartu mutu.
- **Keberlanjutan**: penjelasan IPAL, prinsip pengelolaan air.
- **Galeri**: grid responsif + lightbox.
- **Kontak**: kartu kanal kondisional; peta hanya jika koordinat disahkan.

## 9. Gambar dan placeholder

- `loading="lazy"` di bawah fold, `width`/`height` eksplisit, `srcset` bila aset tersedia.
- Format WebP/AVIF; hero diberi poster dan tidak memuat video di mobile.
- Placeholder: bidang `surface-mist` + ikon garis + teks “Foto asli belum tersedia”.
  Hanya dirender saat `app()->environment(['local','staging'])`; di produksi blok
  gambar kosong disembunyikan.

## 10. State dan aksesibilitas

- Fokus terlihat di semua elemen interaktif.
- Link “lewati ke konten” sebagai elemen pertama.
- Error form ringkas di atas + pesan per field; input tidak hilang saat error.
- `prefers-reduced-motion`: animasi dinonaktifkan.
- Bahasa halaman `lang="id"`.
- 404: status 404, tautan kembali ke beranda.
- 500: pesan generik tanpa detail internal.

## 11. Kriteria selesai T02

- [x] Token warna, tipografi, spacing, grid, dan breakpoint ditetapkan.
- [x] Tujuh tujuan navigasi tercakup di wireframe.
- [x] Perilaku menu mobile (Escape, fokus) didefinisikan.
- [x] Tampilan 360px dan placeholder tanpa foto/CTA dijelaskan.
- [x] Komponen reusable untuk T05 tercantum.
