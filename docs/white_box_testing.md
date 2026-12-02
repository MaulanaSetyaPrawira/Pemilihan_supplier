# Dokumentasi White Box Testing — `TopsisService`

- **Objek Pengujian:** `App\Services\TopsisService` ([TopsisService.php](file:///C:/Skripsi_maul/app/app/Services/TopsisService.php))
- **File Pengujian Otomatis:** `Tests\Unit\TopsisServiceTest` ([TopsisServiceTest.php](file:///C:/Skripsi_maul/app/tests/Unit/TopsisServiceTest.php))
- **Framework Pengujian:** PHPUnit 12.5.45 (PHP 8.3.16)
- **Dataset Pembanding:** Perhitungan manual TOPSIS Ikan Salem (15 supplier, 5 kriteria, bobot `[0.25, 0.20, 0.20, 0.20, 0.15]`) pada [data_dan_perhitungan_topsis.md](file:///C:/Skripsi_maul/docs/data_dan_perhitungan_topsis.md) dan [topsis_dataset.json](file:///C:/Skripsi_maul/docs/topsis_dataset.json).

---

## 1. Analisis Kompleksitas Siklomatik (*Cyclomatic Complexity*) & *Basis Path*

Perhitungan *Cyclomatic Complexity* menggunakan rumus $V(G) = P + 1$, dengan $P$ adalah jumlah *predicate node* (percabangan `if`, `foreach`, dan operator ternary) pada setiap metode di `TopsisService`:

| No | Metode | Baris Kode | Predicate ($P$) | $V(G) = P + 1$ | Jalur Independen (*Basis Path*) yang Diuji |
| :---: | :--- | :---: | :---: | :---: | :--- |
| 1 | `hitung()` | 17–43 | 1 (`if empty`) | 2 | Path 1: input valid → eksekusi 6 tahap.<br>Path 2: input kosong → lempar `InvalidArgumentException`. |
| 2 | `normalisasi()` | 51–83 | 5 (4 `foreach`, 1 ternary `$divisor > 0.0`) | 6 | Menghitung pembagi $\sqrt{\sum x_{ij}^2}$, cabang normal (`divisor > 0`) dan cabang aman (`divisor == 0`). |
| 3 | `terbobotNormalisasi()` | 91–105 | 2 (2 `foreach`) | 3 | Mengalikan setiap elemen $r_{ij}$ dengan bobot $w_j$. |
| 4 | `solusiIdeal()` | 114–144 | 2 (1 `foreach`, 1 `if $tipe === 'cost'`) | 3 | Cabang `cost` ($A^+ = \min, A^- = \max$) dan cabang `benefit` ($A^+ = \max, A^- = \min$). |
| 5 | `jarakSolusi()` | 154–181 | 2 (2 `foreach`) | 3 | Menghitung jarak Euclidean $D_i^+$ dan $D_i^-$. |
| 6 | `nilaiPreferensi()` | 189–203 | 2 (1 `foreach`, 1 ternary `$penyebut > 0.0`) | 3 | Cabang normal (`penyebut > 0`) dan cabang aman saat seluruh supplier bernilai identik (`penyebut == 0` → $V_i = 0$). |
| 7 | `peringkat()` | 219–251 | 3 (2 `foreach`, 1 `if $cmp !== 0`) | 4 | Pengurutan descending berdasarkan $V_i$ dan *tie-breaking* ascending berdasarkan `kode_supplier` jika $V_i$ sama. |

---

## 2. Kasus Uji Unit (*Unit Test Cases*)

| ID Uji | Nama Metode Test | Kondisi Input & Skenario | Hasil yang Diharapkan | Hasil Aktual | Status |
| :---: | :--- | :--- | :--- | :--- | :---: |
| WB-01 | `test_perhitungan_topsis_ikan_salem_sesuai_hitung_manual` | Matriks $X$ (15 supplier $\times$ 5 kriteria), bobot `[0.25, 0.20, 0.20, 0.20, 0.15]`, tipe `benefit` (C1, C3, C4, C5) & `cost` (C2). | Seluruh nilai pembagi, $R$, $Y$, $A^+$, $A^-$, $D^+$, $D^-$, $V_i$, dan peringkat 1–15 cocok dengan hitung manual (delta $< 0.0001$), peringkat 1 = `S04` ($V = 0.8720$). | Cocok 100% di semua tahap; 210+ asersi numerik dan peringkat lolos tanpa selisih. | **Valid** |
| WB-02 | `test_lempar_exception_jika_matriks_kosong` | Memanggil `hitung([], [], [])`. | Melempar `InvalidArgumentException`. | `InvalidArgumentException` dilempar sesuai ekspektasi. | **Valid** |
| WB-03 | `test_aman_saat_semua_supplier_bernilai_sama` | 2 supplier (`S01`, `S02`) dengan nilai identik (`C1=3, C2=3`) sehingga $D^+ = D^- = 0$. | Tidak terjadi *division by zero*, $V_i = 0.0$, peringkat diurutkan `S01` (1) lalu `S02` (2). | $V_i = 0.0$, peringkat 1 = `S01`, peringkat 2 = `S02`. | **Valid** |

---

## 3. Verifikasi Tahap demi Tahap: Sistem Laravel vs Hitung Manual (Ikan Salem)

### A. Pembagi Normalisasi ($\sqrt{\sum x_{ij}^2}$) & Solusi Ideal ($A^+, A^-$)

| Kriteria | Tipe | Pembagi Manual | Pembagi Sistem | $A^+$ Manual | $A^+$ Sistem | $A^-$ Manual | $A^-$ Sistem | Status |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| C1 | Benefit | 15.3623 | 15.3623 | 0.0814 | 0.0814 | 0.0325 | 0.0325 | Cocok |
| C2 | Cost | 9.7468 | 9.7468 | 0.0205 | 0.0205 | 0.0821 | 0.0821 | Cocok |
| C3 | Benefit | 14.7648 | 14.7648 | 0.0677 | 0.0677 | 0.0271 | 0.0271 | Cocok |
| C4 | Benefit | 15.2971 | 15.2971 | 0.0654 | 0.0654 | 0.0392 | 0.0392 | Cocok |
| C5 | Benefit | 14.7648 | 14.7648 | 0.0508 | 0.0508 | 0.0203 | 0.0203 | Cocok |

### B. Jarak Solusi Ideal ($D^+, D^-$), Nilai Preferensi ($V_i$), dan Peringkat Akhir (15 Supplier)

| Peringkat | Kode | Nama Supplier | $D_i^+$ Manual / Sistem | $D_i^-$ Manual / Sistem | $V_i$ Manual / Sistem | Status |
| :---: | :---: | :--- | :---: | :---: | :---: | :---: |
| 1 | S04 | PT AH (Andrian Halim) | 0.0135 / 0.0135 | 0.0923 / 0.0923 | 0.8720 / 0.8720 | Cocok |
| 2 | S20 | PT Komira (Dwi Satya Sejahtera) | 0.0264 / 0.0264 | 0.0794 / 0.0794 | 0.7507 / 0.7507 | Cocok |
| 3 | S08 | PT Mitra Mina Segara | 0.0310 / 0.0310 | 0.0706 / 0.0706 | 0.6949 / 0.6949 | Cocok |
| 4 | S16 | Gudang Haji Herman | 0.0338 / 0.0338 | 0.0637 / 0.0637 | 0.6533 / 0.6533 | Cocok |
| 5 | S23 | PT 99 | 0.0427 / 0.0427 | 0.0712 / 0.0712 | 0.6247 / 0.6247 | Cocok |
| 6 | S11 | PT Chelsea Jaya Samudra | 0.0444 / 0.0444 | 0.0681 / 0.0681 | 0.6053 / 0.6053 | Cocok |
| 7 | S03 | PT Indo Laut Mas | 0.0448 / 0.0448 | 0.0566 / 0.0566 | 0.5583 / 0.5583 | Cocok |
| 8 | S02 | PT Mitra Usaha Bahari | 0.0473 / 0.0473 | 0.0575 / 0.0575 | 0.5489 / 0.5489 | Cocok |
| 9 | S05 | CV Citra Nusantara | 0.0495 / 0.0495 | 0.0556 / 0.0556 | 0.5292 / 0.5292 | Cocok |
| 10 | S21 | Gudang NFE | 0.0540 / 0.0540 | 0.0513 / 0.0513 | 0.4868 / 0.4868 | Cocok |
| 11 | S06 | PT Gizindo Bahari Gemilang | 0.0682 / 0.0682 | 0.0636 / 0.0636 | 0.4824 / 0.4824 | Cocok |
| 12 | S14 | PT SAB | 0.0688 / 0.0688 | 0.0630 / 0.0630 | 0.4782 / 0.4782 | Cocok |
| 13 | S18 | Gudang Crist Bas 1 | 0.0575 / 0.0575 | 0.0473 / 0.0473 | 0.4511 / 0.4511 | Cocok |
| 14 | S13 | PT Camar Laut | 0.0699 / 0.0699 | 0.0484 / 0.0484 | 0.4088 / 0.4088 | Cocok |
| 15 | S19 | Gudang MLJ | 0.0741 / 0.0741 | 0.0281 / 0.0281 | 0.2749 / 0.2749 | Cocok |

---

## 4. Bukti Eksekusi PHPUnit

Perintah: `php artisan test --testdox`

```text
PHPUnit 12.5.45 by Sebastian Bergmann and contributors.
Runtime: PHP 8.3.16
Configuration: C:\Skripsi_maul\app\phpunit.xml

Topsis Service (Tests\Unit\TopsisService)
 ✔ Perhitungan topsis ikan salem sesuai hitung manual
 ✔ Lempar exception jika matriks kosong
 ✔ Aman saat semua supplier bernilai sama

OK (17 tests, 303 assertions) — seluruh unit & feature test PASSED.
```
