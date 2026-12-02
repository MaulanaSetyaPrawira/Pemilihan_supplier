# Dokumentasi Black Box Testing — Aplikasi SPK TOPSIS Rumah Cue

- **Objek Pengujian:** Seluruh fungsionalitas antarmuka web dan *endpoint* aplikasi Laravel SPK Pemilihan Supplier Rumah Cue.
- **File Pengujian Otomatis:**
  - [AuthTest.php](file:///C:/Skripsi_maul/app/tests/Feature/AuthTest.php)
  - [ExampleTest.php](file:///C:/Skripsi_maul/app/tests/Feature/ExampleTest.php)
  - [SupplierTest.php](file:///C:/Skripsi_maul/app/tests/Feature/SupplierTest.php)
  - [KriteriaBobotTest.php](file:///C:/Skripsi_maul/app/tests/Feature/KriteriaBobotTest.php)
  - [PenilaianDanLaporanTest.php](file:///C:/Skripsi_maul/app/tests/Feature/PenilaianDanLaporanTest.php)
- **Framework Pengujian:** PHPUnit 12.5.45 (Laravel Feature Test, `RefreshDatabase`)
- **Hasil Eksekusi:** **13 Feature Tests PASSED** (bagian dari total 17 tests / 303 assertions).

---

## Tabel Skenario & Hasil Pengujian Black Box

| ID Uji | Modul / Fitur | Skenario Pengujian | Data Masukan / Aksi | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :--- | :---: |
| BB-01 | Routing & Akses Tamu | Mengakses halaman utama (`/`) tanpa login | `GET /` oleh guest | Diarahkan (*redirect*) ke `/login`. | Redirect ke `/login`. | **Valid** |
| BB-02 | Proteksi Sesi | Mengakses `/dashboard` tanpa login | `GET /dashboard` oleh guest | Diarahkan ke `/login` dengan pesan sesi berakhir. | Redirect ke `/login` + flash `warning`: `"Sesi berakhir, silakan masuk lagi."` | **Valid** |
| BB-03 | Login & Logout | Login menggunakan kredensial valid lalu logout | Email `pemilik@rumahcue.id`, Password `password123`, lalu `POST /logout` | Login berhasil, masuk ke `/dashboard`, terautentikasi; setelah logout kembali ke `/login`. | Redirect ke `/dashboard`, terautentikasi; setelah logout menjadi guest di `/login`. | **Valid** |
| BB-04 | Login Gagal | Login menggunakan password salah | Email `admin@rumahcue.id`, Password `salah123` | Login ditolak, kembali ke `/login`, muncul error validasi pada `email`, tetap guest. | Redirect ke `/login`, session error `email`, status guest. | **Valid** |
| BB-05 | Ganti Password | Mengganti password saat sudah login | `current_password`: `password123`, `password`: `baru12345` | Password tersimpan dalam hash baru, redirect ke `/dashboard`. | Redirect ke `/dashboard`, hash `baru12345` terverifikasi di DB. | **Valid** |
| BB-06 | Dashboard & Hasil | Mengakses dashboard dan halaman hasil setelah login | Login user lalu `GET /dashboard` dan `GET /hasil` | Kedua halaman tampil normal (HTTP 200). | HTTP 200 pada kedua halaman. | **Valid** |
| BB-07 | Pencarian & Pagination Supplier | Menampilkan daftar supplier, pencarian server, dan autocomplete | `GET /suppliers`, `?cari=Andrian`, `GET /suppliers/suggest?q=mitr` | Daftar tampil dengan kode `S01`, filter `Andrian` hanya tampilkan `S04`, suggest kembalikan JSON `S02`. | HTTP 200, filter & JSON suggest akurat. | **Valid** |
| BB-08 | CRUD Master Supplier | Tambah (`S26`), validasi kode duplikat, ubah status, dan hapus supplier | Form supplier lengkap (`kode_supplier`, `nama_supplier`, `jenis_ikan_ids`, dll.) | Data tersimpan di DB, duplikat kode ditolak error validasi, update & delete berhasil. | Semua operasi Create, Validation, Update, dan Delete berhasil sesuai ekspektasi. | **Valid** |
| BB-09 | Pembaharuan Bobot Kriteria (Pemilik) | Pemilik memperbarui skor kepentingan 5 kriteria sekaligus | Role `pemilik`, `POST /kriteria/bobot` dengan seluruh skor = `4` | Bobot normalisasi otomatis dihitung ulang ($4/20 = 0.2000$) dan tersimpan. | Redirect ke `/kriteria`, seluruh kriteria memiliki `bobot_normalisasi = 0.2000`. | **Valid** |
| BB-10 | Kontrol Akses Role (RBAC) | Admin mencoba mengubah bobot atau menambah kriteria baru | Role `admin`, `POST /kriteria/bobot` dan `POST /kriteria` | Akses ditolak dengan halaman error HTTP 403 (*Forbidden*). | Kedua permintaan mengembalikan HTTP 403. | **Valid** |
| BB-11 | Halaman Penilaian & Filter Jenis Ikan | Memilih jenis ikan `Salem` dan periode `November 2026` | `GET /penilaian?jenis_ikan_id=...&periode=November+2026` | Hanya tampilkan 15 supplier penyedia Ikan Salem (`S04` tampil, `S01` tidak tampil) + peringatan periode sudah pernah dinilai. | HTTP 200, filter supplier akurat dan peringatan duplikat periode muncul. | **Valid** |
| BB-12 | Proses Hitung TOPSIS | Input nilai 5 kriteria untuk supplier Ikan `Layang` periode `Desember 2026` | `POST /penilaian/hitung` dengan nilai matriks lengkap | Perhitungan TOPSIS dijalankan, hasil peringkat & `bobot_snapshot` tersimpan di `hasil_topsis`, redirect ke `/hasil`. | Redirect ke `/hasil`, peringkat 1 & `bobot_snapshot` tersimpan di DB. | **Valid** |
| BB-13 | Cetak Laporan PDF | Mengunduh laporan rekomendasi supplier Ikan `Salem` periode `November 2026` | `GET /laporan/cetak-pdf?jenis_ikan_id=...&periode=November+2026` | Mengembalikan dokumen PDF valid (`application/pdf`). | HTTP 200 dengan header `Content-Type: application/pdf`. | **Valid** |

---

## Bukti Eksekusi PHPUnit Feature Tests

```text
Auth (Tests\Feature\Auth)
 ✔ Tamu diarahkan ke login dengan pesan sesi berakhir
 ✔ User dapat login dan logout
 ✔ Login gagal jika password salah
 ✔ User dapat ganti password

Example (Tests\Feature\Example)
 ✔ Halaman utama mengarahkan tamu ke login
 ✔ Dashboard dan halaman hasil dapat diakses setelah login

Kriteria Bobot (Tests\Feature\KriteriaBobot)
 ✔ Pemilik dapat memperbarui bobot dan normalisasi otomatis
 ✔ Admin ditolak 403 saat mengubah bobot atau kriteria

Penilaian Dan Laporan (Tests\Feature\PenilaianDanLaporan)
 ✔ Halaman penilaian menampilkan peringatan duplikat periode
 ✔ Proses hitung topsis menyimpan hasil dan mengarahkan ke halaman hasil
 ✔ Cetak laporan pdf mengembalikan file pdf

Supplier (Tests\Feature\Supplier)
 ✔ Halaman daftar supplier menampilkan pagination dan pencarian server
 ✔ Crud supplier berjalan lengkap
```
