# Implementation Plan - Exam System Enhancement

## Status: IN PROGRESS
Created: 2026-02-17 17:13:30

---

## Task 1: Download CSV dengan Nilai Akhir ✓
**Status:** COMPLETED
**Description:** Tambahkan kolom "Nilai Akhir" di CSV download manajemen jawaban

### Subtasks:
- [x] Modifikasi method `download()` di ManajemenJawabanController
- [x] Hitung total skor dari kolom `skor_akhir`
- [x] Tambahkan kolom "Nilai Akhir" di baris terakhir atau sebagai kolom tambahan
- [x] Test download CSV

---

## Task 2: Standarisasi Kolom Display ✓
**Status:** COMPLETED
**Description:** Ratakan semua tampilan menjadi: "No", "Soal", "Bobot", "Jawaban", "Skor"

### Subtasks:
- [x] Update view manajemen jawaban
- [x] Update view bank soal (jika ada)
- [x] Update view publish soal (jika ada)
- [x] Pastikan konsistensi header di semua tempat

---

## Task 3: Urutkan Soal Sebelum Simpan ✓
**Status:** COMPLETED
**Description:** Saat submit form `/uji`, soal diurutkan kembali berdasarkan nomor asli

### Subtasks:
- [x] Modifikasi UjiController@submit
- [x] Sort array soal berdasarkan field `no` sebelum save
- [x] Test dengan submit ujian
- [x] Verifikasi CSV hasil simpanan sudah terurut

---

## Task 4: Fitur Evaluasi RMSE & MAE
**Status:** PENDING (Ready for Testing)
**Description:** Menu evaluasi untuk membandingkan penilaian AI vs Manusia

### Subtasks:
- [x] Buat migration untuk tabel `evaluations`
- [x] Buat model Evaluation
- [x] Buat EvaluasiController dengan methods:
  - index (list evaluasi)
  - create (form upload)
  - store (proses evaluasi)
  - show (detail hasil)
- [x] Buat views:
  - evaluasi/index.blade.php
  - evaluasi/create.blade.php
  - evaluasi/show.blade.php
- [x] Implementasi logika RMSE dan MAE
- [x] Tambahkan menu "Evaluasi" di sidebar
- [ ] Test end-to-end

### Formula:
- RMSE = sqrt(mean((y_pred - y_true)^2))
- MAE = mean(|y_pred - y_true|)

---

## Additional Modifications:
1. Tambahkan visual grafik untuk hasil evaluasi (optional, using Chart.js)
2. Export hasil evaluasi ke PDF (optional)
3. History tracking evaluasi

---

## Testing Checklist:
- [ ] Task 1: Download CSV dengan nilai akhir
- [ ] Task 2: Semua display konsisten
- [ ] Task 3: Soal terurut saat disimpan
- [ ] Task 4: Upload file referensi
- [ ] Task 4: Pilih soal untuk evaluasi
- [ ] Task 4: Hitung RMSE dan MAE
- [ ] Task 4: Tampilkan hasil evaluasi
