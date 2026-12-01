# Task Tracker Skripsi Maulana (`C:\Skripsi_maul`)

> **Target Akhir:** Menyelesaikan skripsi hingga **BAB V** beserta aplikasi website SPK TOPSIS (Laravel + MySQL) sampai **siap sidang**.
> **Aturan Penting:** Jangan pernah sentuh `Folder Ori/`. Kerjakan bertahap per-phase. Jangan lanjut ke phase berikutnya sebelum user memberikan **Approve**.

---

## Status Saat Ini
- **Phase Aktif:** `Phase 3 — Pengujian Sistem (Black Box & White Box) & Penulisan BAB IV` *(Siap dimulai di New Conversation)*
- **Status Approval:** Phase 0, Phase 1, dan Phase 2 telah **Approved** dan di-push ke GitHub.
- **Progres Terbaru (1 Des 2026):**
  - **Phase 2 Selesai & Approved:** Setup Laravel 13 + DomPDF + MySQL (`spk_topsis_rumah_cue`) di `app/`, dengan aset Bootstrap 5, Phosphor Icons, SweetAlert2, dan Plus Jakarta Sans dibundel lokal di `app/public/vendor/`.
  - Migrasi & Seeder lengkap: 2 akun (`pemilik@rumahcue.id`, `admin@rumahcue.id`), 8 jenis ikan, 25 supplier riil Muara Baru, 5 kriteria, 25 sub-kriteria, dan sampel penilaian Ikan Salem (15 supplier).
  - Implementasi `TopsisService`, Form Request, Middleware role `pemilik`, 7 Controller, Blade views sesuai `DESIGN.md`, halaman error (`403`, `404`, `419`, `500`), cetak PDF, serta launcher [aplikasi.bat](file:///C:/Skripsi_maul/aplikasi.bat).
  - Automated Testing (PHPUnit): **17 test / 301 assertions PASSED** (White Box `TopsisServiceTest` cocok dengan hitung manual `S04 = 0,8720` + Black Box `AuthTest`, `SupplierTest`, `KriteriaBobotTest`, `PenilaianDanLaporanTest`, `ExampleTest`).
- **Langkah Berikutnya:**
  - Buka **New Conversation** untuk **Phase 3**: dokumentasi Black Box & White Box Testing, pengambilan screenshot aplikasi berjalan, serta penulisan **BAB IV** pada dokumen `.docx`.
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

### Phase 3: Pengujian Sistem (Black Box & White Box) & Penulisan BAB IV *(New Conversation)*
- [ ] Eksekusi & dokumentasi Black Box Testing seluruh fungsionalitas
- [ ] Eksekusi & dokumentasi White Box Testing (pencocokan tahap demi tahap TOPSIS sistem vs manual)
- [ ] Ambil screenshot aplikasi berjalan
- [ ] Tulis & update **BAB IV** pada dokumen `.docx`
- [ ] **Approval User untuk Phase 3** → Commit → *Ganti ke New Conversation untuk Phase 4*

### Phase 4: Finalisasi BAB V, Abstrak, & Persiapan Sidang *(New Conversation)*
- [ ] Tulis **BAB V (Kesimpulan & Saran)** pada dokumen `.docx`
- [ ] Lengkapi **ABSTRAK** & **ABSTRACT**
- [ ] Periksa Daftar Isi, Daftar Tabel, Daftar Gambar, Daftar Pustaka, dan konsistensi seluruh bab
- [ ] **Approval Final User** → Commit final ke GitHub
