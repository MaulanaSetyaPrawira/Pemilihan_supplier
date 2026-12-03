# Task Tracker Skripsi Maulana (`C:\Skripsi_maul`)

> **Target Akhir:** Menyelesaikan skripsi hingga **BAB V** beserta aplikasi website SPK TOPSIS (Laravel + MySQL) sampai **siap sidang**.
> **Aturan Penting:** Jangan pernah sentuh `Folder Ori/`. Kerjakan bertahap per-phase. Jangan lanjut ke phase berikutnya sebelum user memberikan **Approve**.

---

## Status Saat Ini
- **Phase Aktif:** `Phase 4 — Finalisasi BAB V, Abstrak, & Persiapan Sidang` *(Selesai — Menunggu Approval Final User)*
- **Status Approval:** Phase 0, Phase 1, Phase 2, dan Phase 3 telah **Approved** dan di-push ke GitHub. Phase 4 siap direview untuk Approval Final.
- **Progres Terbaru (2 Des 2026):**
  - **Phase 3 Approved & Pushed (`e8e0944`)** ke GitHub.
  - **Phase 4 Selesai (Menunggu Approval Final):**
    - Penulisan lengkap **BAB V (Penutup: 5.1 Kesimpulan & 5.2 Saran)** pada [Skripsi_Maulana_BAB_I_II_Revisi (1).docx](file:///C:/Skripsi_maul/Skripsi_Maulana_BAB_I_II_Revisi%20(1).docx) yang menjawab seluruh rumusan masalah dan tujuan penelitian secara terukur.
    - Penulisan lengkap **ABSTRACT** (beserta *Keywords*) dan **ABSTRAK** (beserta *Kata Kunci*).
    - Pembaruan **DAFTAR ISI** dengan entri `BAB V PENUTUP`, `5.1 Kesimpulan`, dan `5.2 Saran`, serta verifikasi konsistensi Daftar Tabel (29 tabel), Daftar Gambar (32 gambar), dan Daftar Pustaka (18 referensi).
  - **Pembaruan Aplikasi & Sinkronisasi RBAC (2 Des 2026):**
    - Penambahan modul **Kelola Akun Pengguna** (`UserController`, `users/index|create|edit`) khusus untuk **Admin**.
    - Penyederhanaan hak akses **Pemilik** (*read-only*: Dashboard, Hasil TOPSIS, Cetak Laporan PDF, Ganti Password) dan pemindahan kendali penuh operasional (Supplier, Kriteria & Bobot, Penilaian TOPSIS, Kelola Akun) ke **Admin** (`EnsureAdmin` middleware).
    - Pembaruan `php artisan test`: **21 tests / 326 assertions PASSED** (termasuk `UserManagementTest.php`).
    - Pembaruan diagram UML (`03_use_case`, `04c_act_kriteria`, `05c_seq_kriteria`, `05_sequence`) dan [black_box_testing.md](file:///C:/Skripsi_maul/docs/black_box_testing.md) (15 skenario Valid).
    - Pembaruan [Skripsi_Maulana_BAB_I_II_Revisi (1).docx](file:///C:/Skripsi_maul/Skripsi_Maulana_BAB_I_II_Revisi%20(1).docx) (BAB III, BAB IV, Tabel Kebutuhan Fungsional, Tabel 4.6 Black Box 15 skenario, serta Gambar 3.6, 3.9, 3.14).
  - **Audit & Revisi Konsistensi 20 Poin (3 Des 2026):**
    - Aplikasi & Test: Penyeragaman rubrik C1 (*thawing*), C3 skala 1, C4 (%) pada `topsis_dataset.json`, penambahan aturan & test minimal 2 supplier aktif (`TopsisService` & `PenilaianController`), pembukaan akses Kriteria & Bobot untuk Pemilik + Admin, tampilan alamat & no. telepon supplier di Hasil TOPSIS & Laporan PDF (khusus #1), total `php artisan test`: **23 tests / 334 assertions PASSED** (5 Unit Tests + 18 Feature Tests untuk 16 skenario Black Box BB-01 s.d. BB-16).
    - Diagram & Docs: Pembaruan `01_erd`, `02_lrs`, `06_class` ke versi 8 tabel & `TopsisService`, serta pembaruan [black_box_testing.md](file:///C:/Skripsi_maul/docs/black_box_testing.md).
    - Skripsi DOCX: Penyeragaman angka test, 8 tabel DB, rubrik, 25 gudang aktif, `TopsisService`, contoh simulasi Tabel 2.4–2.5, perbaikan `?` & typo, pemecahan Rumusan Masalah 3 & Batasan 1.4, pelunakan klaim, Daftar Isi otomatis, serta penambahan `[ISI: ...]` untuk data yang perlu dilengkapi user.
- **Langkah Berikutnya:**
  - Review & **Approve Final Phase 4** dari user → Commit & push final ke GitHub.
- **Status Git/GitHub:** Terhubung ke `https://github.com/MaulanaSetyaPrawira/Pemilihan_supplier.git` (branch `main` sudah di-push).

---

## Roadmap & Checklist Pengerjaan

### Phase 0: Setup Workspace, GitHub, & Pematangan BAB I – BAB II *(Selesai — Approved)*
- [x] Inisialisasi struktur folder rapi (`docs/`, `wireframes/html/`, `wireframes/img/`, `diagrams/`, `app/`)
- [x] Buat `.gitignore` (meng-ignore `Folder Ori/`) dan inisialisasi Git lokal
- [x] Update `GEMINI.md` dan buat `task.md` sebagai memori lintas-conversation
- [x] Hubungkan ke repository GitHub & push commit awal
- [x] Diskusi & konfirmasi poin kritis BAB I & BAB II (skala kriteria/sub-kriteria, mekanisme penilaian 8 jenis ikan vs harga C2, daftar supplier Muara Baru)
- [x] Audit & revisi BAB I pada `Skripsi_Maulana_BAB_I_II_Revisi (1).docx`
- [x] Audit & revisi BAB II pada `Skripsi_Maulana_BAB_I_II_Revisi (1).docx`
- [x] **Approval User untuk Phase 0** → Commit → *Ganti ke New Conversation untuk Phase 1*

### Phase 1: Data Riil, Wireframe (HTML & IMG), Pemodelan (UML/ERD), & BAB III *(Selesai — Approved)*
- [x] Kumpulkan/verifikasi data riil supplier Muara Baru, skor bobot 1–5 pemilik, dan hitung manual TOPSIS 5 kriteria di `docs/` (25 supplier riil Muara Baru, bobot `[5,4,4,4,3]`, `docs/data_dan_perhitungan_topsis.md` & `docs/topsis_dataset.json`)
- [x] Buat wireframe terpisah per halaman dalam format HTML (`wireframes/html/`) dan gambar (`wireframes/img/`) (7 halaman: `01_login` s.d. `07_cetak_laporan_pdf`)
- [x] Review & approval wireframe oleh user (7 wireframe modern approved)
- [x] Buat pemodelan ERD, LRS, dan UML (Use Case, Activity, Sequence, Class Diagram) di `diagrams/` (`diagrams/pemodelan_sistem.md`, `diagrams/html/`, `diagrams/img/`)
- [x] Tulis & update **BAB III** pada dokumen `.docx`
- [x] **Pengingat Wajib:** Ingatkan user untuk menginstal/menambahkan skill (Laravel, UI/Bootstrap, Testing) sebelum masuk Phase 2
- [x] **Approval User untuk Phase 1** → Commit → *Ganti ke New Conversation untuk Phase 2*

### Phase 2: Implementasi Website (Laravel + MySQL) & Automated Testing *(Selesai — Approved)*
- [x] Setup project Laravel + Bootstrap + MySQL di `app/`
- [x] Implementasi migrasi database & seeder sesuai ERD (`users`, `suppliers`, `jenis_ikans`, `supplier_ikan`, `kriterias`, `sub_kriterias`, `penilaians`, `hasil_topsis`)
- [x] Implementasi fitur & **automated test** per modul:
  - [x] Autentikasi (Login/Logout/Ganti Password) + Test
  - [x] CRUD Supplier, Kriteria, Sub-Kriteria, & Bobot (skala 1–5 + normalisasi) + Test
  - [x] Input Penilaian & Perhitungan TOPSIS (uji akurasi rumus terhadap hitung manual) + Test
  - [x] Riwayat Penilaian & Cetak Laporan PDF + Test
- [x] **Approval User untuk Phase 2** → Commit → *Ganti ke New Conversation untuk Phase 3*

### Phase 3: Pengujian Sistem (Black Box & White Box) & Penulisan BAB IV *(Selesai — Approved)*
- [x] Eksekusi & dokumentasi Black Box Testing seluruh fungsionalitas ([black_box_testing.md](file:///C:/Skripsi_maul/docs/black_box_testing.md))
- [x] Eksekusi & dokumentasi White Box Testing (pencocokan tahap demi tahap TOPSIS sistem vs manual) ([white_box_testing.md](file:///C:/Skripsi_maul/docs/white_box_testing.md))
- [x] Ambil screenshot aplikasi berjalan (`docs/screenshots/01_login.png` s.d. `07_cetak_laporan_pdf.png`)
- [x] Tulis & update **BAB IV** pada dokumen `.docx` ([Skripsi_Maulana_BAB_I_II_Revisi (1).docx](file:///C:/Skripsi_maul/Skripsi_Maulana_BAB_I_II_Revisi%20(1).docx))
- [x] **Approval User untuk Phase 3** → Commit → *Ganti ke New Conversation untuk Phase 4*

### Phase 4: Finalisasi BAB V, Abstrak, & Persiapan Sidang *(Selesai — Menunggu Approval Final)*
- [x] Tulis **BAB V (Kesimpulan & Saran)** pada dokumen `.docx`
- [x] Lengkapi **ABSTRAK** & **ABSTRACT**
- [x] Periksa Daftar Isi, Daftar Tabel, Daftar Gambar, Daftar Pustaka, dan konsistensi seluruh bab
- [ ] **Approval Final User** → Commit final ke GitHub
