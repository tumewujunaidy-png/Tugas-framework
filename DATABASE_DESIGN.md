# DATABASE DESIGN — EduLearn (rancangan, belum dimigrasikan)

Tabel Spatie (`roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`) dari package, bukan dibuat manual.

| Tabel | Kolom utama | Relasi / constraint |
|---|---|---|
| users | id, name, email (unique), nomor_induk (nullable, unique), password, is_active, timestamps | Role via Spatie |
| matakuliah | id, kode (unique), nama, sks, deskripsi, semester, dosen_id | FK dosen_id → users (restrict) |
| matakuliah_mahasiswa (pivot) | matakuliah_id, mahasiswa_id | unique(matakuliah_id, mahasiswa_id), FK cascade |
| materi | id, matakuliah_id, judul, deskripsi, file_path, file_nama, file_ukuran, uploaded_by | FK matakuliah cascade |
| tugas | id, matakuliah_id, judul, deskripsi, deadline, nilai_maks | FK matakuliah cascade; index deadline |
| pengumpulan_tugas | id, tugas_id, mahasiswa_id, file_path, catatan, dikumpulkan_at, nilai, feedback, dinilai_oleh, dinilai_at | unique(tugas_id, mahasiswa_id) |
| kuis | id, matakuliah_id, judul, deskripsi, durasi_menit, mulai_at, selesai_at, is_published | FK matakuliah cascade |
| soal_kuis | id, kuis_id, pertanyaan, opsi_a..opsi_d, jawaban_benar, bobot | FK kuis cascade |
| jawaban_kuis | id, kuis_id, soal_kuis_id, mahasiswa_id, jawaban, is_benar, percobaan_id | unique(soal_kuis_id, mahasiswa_id) |
| nilai | id, matakuliah_id, mahasiswa_id, jenis (tugas/kuis), referensi_id, nilai | index(matakuliah_id, mahasiswa_id) |

Catatan: `matakuliah_mahasiswa` ditambahkan di luar 9 tabel wajib karena relasi mahasiswa↔mata kuliah bersifat many-to-many dan diperlukan agar akses mahasiswa dapat dibatasi.
