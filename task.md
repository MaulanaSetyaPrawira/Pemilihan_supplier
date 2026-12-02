# Task Tracker Skripsi Maulana (`C:\Skripsi_maul`)

> **Target Akhir:** Menyelesaikan skripsi hingga **BAB V** beserta aplikasi website SPK TOPSIS (Laravel + MySQL) sampai **siap sidang**.
> **Aturan Penting:** Jangan pernah sentuh `Folder Ori/`. Kerjakan bertahap per-phase. Jangan lanjut ke phase berikutnya sebelum user memberikan **Approve**.

---

## Status Saat Ini
- **Phase Aktif:** `Phase 4 — Finalisasi BAB V, Abstrak, & Persiapan Sidang` *(Sedang Dikerjakan)*
- **Status Approval:** Phase 0, Phase 1, Phase 2, dan Phase 3 telah **Approved** dan di-push ke GitHub.
- **Progres Terbaru (1 Des 2026):**
  - **Phase 3 Selesai (Menunggu Approval):**
    - Eksekusi ulang seluruh PHPUnit test suite (`php artisan test --testdox`): **17 tests / 303 assertions PASSED** (3 Unit Test White Box + 13 Feature Test Black Box + 1 Example).
    - Dokumentasi White Box Testing (analisis *Cyclomatic Complexity*, *Basis Path*, dan verifikasi tahap demi tahap TOPSIS sistem vs manual Ikan Salem 15 supplier) di [white_box_testing.md](file:///C:/Skripsi_maul/docs/white_box_testing.md).
    - Dokumentasi Black Box Testing (13 skenario uji `BB-01` s.d. `BB-13` mencakup autentikasi, RBAC 403, CRUD supplier, bobot, penilaian TOPSIS, dan PDF) di [black_box_testing.md](file:///C:/Skripsi_maul/docs/black_box_testing.md).
    - Pengambilan 7 *screenshot* aplikasi Laravel berjalan (`http://127.0.0.1:8000`) di `docs/screenshots/` (`01_login.png` s.d. `07_cetak_laporan_pdf.png`).
    - Penulisan lengkap **BAB IV (Implementasi dan Pengujian)** beserta Tabel 4.1–4.6, Gambar 4.1–4.7, serta pembaruan Daftar Isi, Daftar Tabel, dan Daftar Gambar pada [Skripsi_Maulana_BAB_I_II_Revisi (1).docx](file:///C:/Skripsi_maul/Skripsi_Maulana_BAB_I_II_Revisi%20(1).docx).
- **Langkah Berikutnya:**
  - Review & **Approve Phase 3** dari user → Commit & push ke GitHub → Buka **New Conversation** untuk **Phase 4 (Finalisasi BAB V, Abstrak, & Persiapan Sidang)**.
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

### Phase 4: Finalisasi BAB V, Abstrak, & Persiapan Sidang *(Sedang Dikerjakan)*
- [ ] Tulis **BAB V (Kesimpulan & Saran)** pada dokumen `.docx`
- [ ] Lengkapi **ABSTRAK** & **ABSTRACT**
- [ ] Periksa Daftar Isi, Daftar Tabel, Daftar Gambar, Daftar Pustaka, dan konsistensi seluruh bab
- [ ] **Approval Final User** → Commit final ke GitHub
