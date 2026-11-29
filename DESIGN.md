# DESIGN.md — SPK Pemilihan Supplier Rumah Cue (TOPSIS)

> Kontrak desain visual untuk aplikasi web **Sistem Pendukung Keputusan Pemilihan Supplier Bahan Baku Ikan Pindang (Rumah Cue, Pasar Kebayoran Lama)**.

## 1. Identitas & Karakter Desain
- **Domain:** Operasional pengadaan bahan baku ikan beku & pengolahan pindang (maritim/logistik pangan).
- **Kesan Visual:** Tegas, bersih, padat informasi (*high-clarity operations dashboard*), mudah dibaca oleh pemilik usaha & admin saat mengecek peringkat gudang Muara Baru.
- **Anti-Slop Dials:** `ENERGY 1` (tenang & fungsional), `RHYTHM 2` (terstruktur dengan fokus tabel & ringkasan metrik), `MOTION 1` (hover/transisi minimal saja).

## 2. Palet Warna (Core + Neutral + 1 Accent)
- **Primary (Maritime Navy):** `#0F2A44` (Sidebar aktif, header tabel utama, tombol aksi primer)
- **Primary Hover:** `#163A5C`
- **Accent (Warm Amber / Cue):** `#D97706` (Penanda peringkat #1 / rekomendasi terbaik, badge status aktif/penting)
- **Canvas Background:** `#F4F6F9` (Latar belakang area kerja)
- **Surface / Card / Table:** `#FFFFFF` dengan border halus `1px solid #DCE2E8`
- **Text Primary:** `#1E293B` (Slate gelap — kontras tinggi >= 4.5:1)
- **Text Muted:** `#64748B`
- **Semantic Status:**
  - Benefit / Valid / Selesai: `#15803D` (bg `#DCFCE7`)
  - Cost / Peringatan: `#B45309` (bg `#FEF3C7`)
  - Hapus / Error: `#B91C1C` (bg `#FEE2E2`)
- **DILARANG:** Gradien biru-ungu AI, efek *glassmorphism* berlebihan, *glow* neon, atau *dark mode* tanpa alasan operasional.

## 3. Tipografi & Angka
- **UI Font:** `'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif` (bersih, modern, bukan default mentah).
- **Angka & Skor TOPSIS ($D_i^+$, $D_i^-$, $V_i$, Bobot):** Wajib memakai `font-variant-numeric: tabular-nums;` agar kolom angka rata dan mudah dibandingkan vertikal.
- **Bahasa UI:** 100% Bahasa Indonesia yang lugas dan operasional (tanpa *buzzword*).

## 4. Struktur Layout & Komponen
- **Shell Aplikasi:** Fixed/collapsible left sidebar (`240px`, latar `#0F2A44`) + Topbar ringkas (nama halaman, user login & role, tombol Logout) + Main Content (`padding: 24px`).
- **Border Radius:** Konsisten `6px` untuk card/tabel/input/tombol (bukan serba *pill* membulat).
- **Shadow:** Minimal (`0 1px 2px rgba(15, 42, 68, 0.06)`), hanya untuk memisahkan permukaan dari canvas.
- **Tabel Data (Komponen Utama):**
  - Header tabel tegas (`#F8FAFC` atau `#0F2A44`), border horizontal rapi, baris *hover* halus.
  - Tabel hasil TOPSIS menyorot **Peringkat 1** secara jelas (badge amber + teks tebal), bukan semua baris berwarna-warni.
  - Sediakan tab tahapan perhitungan TOPSIS (`Matriks X`, `Matriks R`, `Matriks Y`, `Solusi Ideal A+/A-`, `Hasil Peringkat`) sesuai wireframe.
- **UI States Wajib:** Setiap halaman data wajib menangani **Empty State** (pesan jelas + tombol aksi), **Validation/Error State** (alert Bahasa Indonesia yang spesifik), dan **Confirmation** sebelum hapus data.
