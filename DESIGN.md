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

## 3. Tipografi, Skala Ukuran, & Angka
- **UI Font:** `'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif` (dibundel lokal untuk mode *offline* sidang).
- **Skala Ukuran Font (Token):**
  - `H1` (Judul Halaman): `24px` (`1.5rem`, `font-weight: 700`)
  - `H2` (Sub-bagian / Kartu): `18px` (`1.125rem`, `font-weight: 600`)
  - `H3` (Judul Tabel / Modal): `15px` (`0.9375rem`, `font-weight: 600`)
  - `Body` (Teks & Tabel): `14px` (`0.875rem`)
  - `Caption / Label`: `12px` (`0.75rem`)
- **Angka & Skor TOPSIS ($D_i^+$, $D_i^-$, $V_i$, Bobot):** Wajib memakai `font-variant-numeric: tabular-nums;` agar kolom angka rata dan mudah dibandingkan vertikal, dengan 4 desimal bertanda koma (contoh: `0,8720`).
- **Bahasa UI:** 100% Bahasa Indonesia yang lugas dan operasional (tanpa *buzzword*).

## 4. Struktur Layout, Token Komponen, & Ikon
- **Shell Aplikasi:** Fixed/collapsible left sidebar (`240px`, latar `#0F2A44`) + Topbar ringkas (nama halaman, user login & role, menu Ganti Password, tombol Logout) + Main Content (`padding: 24px`).
- **Token Radius & Bayangan:**
  - `--radius-base`: `6px` (konsisten untuk card, tabel, input, tombol, modal — bukan serba *pill*).
  - `--shadow-sm`: `0 1px 2px rgba(15, 42, 68, 0.06)` (pemisah permukaan dari canvas).
  - `--shadow-sticky`: `0 2px 6px rgba(15, 42, 68, 0.08)` (untuk header tabel & bar tombol *sticky*).
- **Token Ikon (Phosphor Icons — dibundel lokal):**
  - Gaya standar: `ph` (regular) untuk kontrol/navigasi; `ph-duotone` khusus untuk halaman error (`403`, `404`, `419`, `500`) dan *empty state*.
  - Daftar ikon resmi: `ph-house` (Dashboard), `ph-buildings` (Data Supplier), `ph-sliders-horizontal` (Kriteria & Bobot), `ph-clipboard-text` (Penilaian TOPSIS), `ph-chart-bar` (Hasil & Laporan), `ph-info` (Info/Rubrik Skala), `ph-plus` (Tambah), `ph-pencil-simple` (Edit), `ph-trash` (Hapus), `ph-magnifying-glass` (Cari), `ph-printer` (Cetak PDF), `ph-caret-down` (Buka-Tutup Accordion), `ph-key` (Ganti Password), `ph-sign-out` (Logout), `ph-check-circle` (Sukses), `ph-warning-circle` (Peringatan/Error).
- **Notifikasi & Aset Offline:**
  - *Toast* sukses/error dan dialog konfirmasi hapus menggunakan **SweetAlert2** yang dibundel lokal bersama Bootstrap 5 dan Phosphor Icons (tanpa ketergantungan CDN internet saat sidang).
- **Tabel Data (Komponen Utama):**
  - Header tabel tegas (`#F8FAFC` atau `#0F2A44`), border horizontal rapi, baris *hover* halus.
  - Tabel hasil TOPSIS menyorot **Peringkat 1** secara jelas (badge amber + teks tebal), bukan semua baris berwarna-warni.
  - Tahapan perhitungan TOPSIS (`Matriks X`, `Matriks R`, `Matriks Y`, `Solusi Ideal A+/A−`, `Jarak D`, `Nilai Preferensi V`) disajikan dalam bagian **buka-tutup (*collapsible/accordion*)** di bawah tabel peringkat, masing-masing disertai satu kalimat penjelasan.
- **UI States Wajib:** Setiap halaman data wajib menangani **Empty State** (pesan jelas + tombol aksi), **Validation/Error State** (alert Bahasa Indonesia yang spesifik), dan **Confirmation** sebelum hapus data.

## 5. UX Wajib, Navigasi, & Aksesibilitas (B10)
- **Halaman Error (`403`, `404`, `419`, `500`):** Satu layout seragam: angka status besar, ikon duotone, satu kalimat penjelasan Bahasa Indonesia, dan tombol **"Kembali ke Dashboard"**. Halaman `403` wajib menyebut alasan **hak akses**.
- **Autentikasi & Sesi:**
  - Jika sesi habis, arahkan kembali ke halaman login dengan pesan `"Sesi berakhir, silakan masuk lagi."` lalu kembalikan ke halaman semula (*intended URL*) setelah login ulang.
  - Sediakan fitur **Ganti Password** (tanpa fitur lupa password).
- **Alur Setelah Aksi:**
  - Setelah simpan data CRUD: kembali ke halaman daftar + tampilkan *toast* sukses.
  - Setelah proses hitung TOPSIS: langsung arahkan ke halaman hasil.
- **Form Penilaian TOPSIS:**
  - Bar progres dinamis (`"{terisi} dari {total} supplier terisi"` sesuai jumlah supplier penyedia jenis ikan terkait).
  - Header tabel dan bar tombol aksi bersifat *sticky*.
  - Ikon `ph-info` pada setiap kolom kriteria untuk membuka rubrik skala penilaian `1–5`.
  - Tombol **Hitung TOPSIS** hanya aktif jika seluruh supplier pada sesi tersebut sudah terisi.
  - Jika periode dan jenis ikan yang dipilih sudah pernah dinilai, tampilkan banner peringatan: `"Periode ini sudah dinilai pada [tanggal]. Menyimpan akan menimpa data lama."`
- **Halaman Hasil & Riwayat:**
  - Kartu kesimpulan di bagian atas (supplier terbaik, nilai preferensi, jenis ikan, periode).
  - Tabel peringkat akhir diikuti informasi **bobot yang dipakai** (berdasarkan *snapshot* saat perhitungan beserta tanggalnya).
  - Tahapan perhitungan (`X`, `R`, `Y`, `A+/A−`, `D`, `V`) disajikan dalam bagian **buka-tutup (*collapsible/accordion*)** dengan satu kalimat penjelasan pada setiap tahap.
  - Riwayat penilaian memiliki filter **jenis ikan** dan **periode**, diurutkan dari yang terbaru.
- **Empty State & Info Pembaruan:**
  - Dashboard kosong wajib menampilkan *empty state* beserta arahan aksi berikutnya.
  - Tampilkan keterangan `"Terakhir diperbarui"` pada data penting.
- **Aksesibilitas, Keamanan, & Browser:**
  - Ring fokus keyboard terlihat jelas; modal wajib menahan fokus (*focus trap*).
  - Setiap halaman memakai `lang="id"`, `<title>` spesifik per halaman (contoh: `"Data Supplier · SPK Rumah Cue"`), dan *favicon*.
  - Keamanan dasar aktif: proteksi CSRF, *hash* password, dan *session timeout*.
  - Mendukung browser **Chrome** dan **Edge** versi terbaru.
