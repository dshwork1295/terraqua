# T21 — Kelayakan Fitur Opsional P3

Status: kajian awal selesai. Belum ada opsi yang dipilih perusahaan, sehingga belum ada implementasi.
Acuan: PRD §7.4, §2.1; BACKLOG T21.

## 1. Ringkasan keputusan

| Opsi | Keputusan saat ini | Alasan |
|---|---|---|
| Traceability batch & QR (ADV-01) | **Tertunda** | Belum ada batch ID, data kualitas, atau penanggung jawab kualitas |
| Virtual tour 360° (ADV-02) | **Tertunda** | Belum ada foto/video 360°, izin area, dan kapasitas hosting media |
| Portal mitra berakun (ADV-03) | **Tidak masuk website ini** | Di luar dua peran CMS; perlu proyek terpisah |
| Harvest availability (ADV-04) | **Tertunda** | Belum ada sumber data ketersediaan dan interval pembaruan |
| Environmental monitoring/IoT (ADV-05) | **Tertunda** | Belum ada sensor, API, kualitas data, dan isolasi jaringan |
| Internal farm management (ADV-06) | **Proyek terpisah** | Bukan bagian CMS publik |

## 2. Prasyarat per opsi

### ADV-01 — Traceability batch & QR
- Batch ID unik, species, origin, tanggal panen, hasil kualitas yang boleh publik.
- Penanggung jawab kualitas dan prosedur pencabutan batch.
- Halaman publik read-only; batch draft/revoked tidak menampilkan detail.
- Uji: QR valid, batch dicabut, batch tidak dikenal, data kualitas tidak lengkap.

### ADV-02 — Virtual tour 360°
- Media asli, izin publikasi area, viewer yang ramah keyboard, fallback foto.
- Alternatif lebih ringan: galeri foto + video pendek.

### ADV-04 — Harvest availability
- Sumber data (manual/API), pemilik, timestamp, interval sinkronisasi.
- Label data kedaluwarsa; tanpa janji stok real-time.
- Uji: data baru, data basi, sumber gagal.

### ADV-05 — Monitoring lingkungan read-only
- Daftar sensor, satuan, frekuensi, kalibrasi, API, dan isolasi jaringan.
- Validasi timestamp/unit, status missing/stale, agregasi publik yang disetujui.
- Uji: sensor mati, data di luar rentang, waktu kedaluwarsa.

## 3. Rancangan minimum bila disetujui

| Opsi | Entitas awal | Halaman |
|---|---|---|
| Traceability | `harvest_batches`, `batch_quality_records` | `/trace/{code}` |
| Virtual tour | media 360 + metadata area | `/business/operations/tour` |
| Harvest availability | `availability_snapshots` | `/business/products` badge |
| IoT | `environmental_observations` | `/sustainability/monitoring` |

Semua fitur wajib read-only, memiliki timestamp, status data, dan tidak mengakses perangkat operasional dari CMS publik.

## 4. Estimasi dan keputusan terbuka

Belum ada estimasi biaya/jadwal karena sumber data, perangkat, dan anggaran belum tersedia. Keputusan yang dibutuhkan:

1. Opsi mana yang dipilih manajemen.
2. Pemilik data dan penanggung jawab publikasi.
3. Anggaran perangkat/integrasi dan hosting media.
4. Persetujuan threat model serta isolasi jaringan untuk IoT.

Sampai keputusan tersebut ada, T21 tetap berstatus kajian dan tidak ada kode produksi yang ditambahkan.
