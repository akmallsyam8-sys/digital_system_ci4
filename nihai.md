# DOKUMEN PANDUAN DEPLOYMENT & ARSITEKTUR SISTEM
## Modul Baru: Imtihan Nihai (Ujian Akhir Kelulusan Santri)

**Nama File Dokumentasi:** `nihai.md`  
**Aplikasi:** Digital System CI4 (SIAKAD Pesantren)  
**Tanggal Pembaruan:** 23 Oktober 2026  
**Status:** 🚀 UPDATE BARU: Halaman Pengaturan Dokumen Nihai Terpusat & Template Cetak SKL A4 Resmi  

---

## DAFTAR ISI
1. [Panduan Langkah-Langkah Deployment ke Server Hosting](#1-panduan-langkah-langkah-deployment-ke-server-hosting)
2. [Daftar File: Upload Baru & Upload Ulang (Update SKL & Pengaturan)](#2-daftar-file-upload-baru--upload-ulang-update-skl--pengaturan)
3. [Skema Database, Relasi Antar-Tabel & Query SQL (Termasuk ALTER TABLE)](#3-skema-database-relasi-antar-tabel--query-sql-termasuk-alter-table)
4. [Filosofi & Karakteristik Khusus Modul Nihai](#4-filosofi--karakteristik-khusus-modul-nihai)
5. [Alur Kerja Sistem Berdasarkan Peran Pengguna (Role Workflow)](#5-alur-kerja-sistem-berdasarkan-peran-pengguna-role-workflow)
6. [Fitur Export Excel & Cetak Transkrip / Rekapitulasi](#6-fitur-export-excel--cetak-transkrip--rekapitulasi)
7. [Fitur Surat Keterangan Kelulusan (SKL) Resmi A4 & Pengaturan Dokumen Terpusat](#7-fitur-surat-keterangan-kelulusan-skl-resmi-a4--pengaturan-dokumen-terpusat)

---

## 1. Panduan Langkah-Langkah Deployment ke Server Hosting

### Langkah 1: Eksekusi Query Database Pembaruan di phpMyAdmin Hosting
Jalankan query pembuatan tabel pengaturan dokumen terpusat (`tb_nihai_pengaturan`):
```sql
CREATE TABLE IF NOT EXISTS `tb_nihai_pengaturan` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kop_image` VARCHAR(255) NULL,
    `satuan_pendidikan` VARCHAR(255) DEFAULT 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah',
    `nama_pimpinan` VARCHAR(255) DEFAULT 'Pimpinan Pondok Pesantren',
    `jabatan_pimpinan` VARCHAR(150) DEFAULT 'Pengasuh Pondok Pesantren',
    `nip_pimpinan` VARCHAR(100) NULL,
    `tempat_titimangsa` VARCHAR(100) DEFAULT 'Bogor',
    `tgl_mulai_ujian` DATE NULL,
    `tgl_selesai_ujian` DATE NULL,
    `teks_pembuka_skl` TEXT NULL,
    `teks_penutup_skl` TEXT NULL,
    `updated_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tb_nihai_pengaturan` (`id`, `satuan_pendidikan`, `nama_pimpinan`, `jabatan_pimpinan`, `tempat_titimangsa`, `teks_pembuka_skl`, `teks_penutup_skl`, `updated_at`)
VALUES (1, 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah', 'K.H. Pimpinan Pondok Pesantren', 'Pengasuh Pondok Pesantren', 'Bogor',
'Yang bertanda tangan di bawah ini, Pengasuh / Pimpinan Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah Leuwiliang, Bogor, Jawa Barat, dengan ini menerangkan bahwa santri yang tersebut di bawah ini:',
'Demikian Surat Keterangan Nilai Ujian Akhir ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
NOW())
ON DUPLICATE KEY UPDATE `updated_at` = VALUES(`updated_at`);
```

### Langkah 2: Upload File Baru ke Server Hosting
Upload file berikut ke direktori hosting:
1. `app/Views/admin/nihai/cetak_skl.php` -> View cetak Surat Keterangan Kelulusan A4 portrait.
2. `app/Views/admin/nihai/pengaturan.php` -> View halaman Pengaturan Dokumen Nihai Terpusat.

### Langkah 3: Replace (Timpa) File Modifikasi ke Server Hosting
Upload dan timpa file-file berikut yang telah diperbarui fiturnya:
1. `app/Controllers/Admin/Nihai.php` (Ditambahkan method `cetak_skl`, `pengaturan`, `save_pengaturan`)
2. `app/Controllers/Siswa/Nihai.php` (Ditambahkan method `cetak_skl` untuk santri)
3. `app/Config/Routes.php` (Rute SKL & Pengaturan dokumen)
4. `app/Views/layout/sidebar.php` (Sub-menu Pengaturan Dokumen Nihai)
5. `public/css/modern-style.css` (Styling `.btn-action-skl` warna emas/amber & tab navigasi)
6. `app/Views/admin/nihai/rekap.php` (Tombol `[SKL]` pada matriks & tab pengaturan)
7. `app/Views/admin/nihai/peserta.php` (Tombol `[SKL]` pada daftar santri & tab pengaturan)
8. `app/Views/admin/nihai/ujian.php` (Tab pengaturan ke-5)
9. `app/Views/admin/nihai/predikat.php` (Tab pengaturan ke-5)
10. `app/Views/siswa/nihai/index.php` (Tombol cetak SKL di portal santri)

### Langkah 4: Pembersihan Cache CodeIgniter 4
Hapus isi folder `writable/cache/` di hosting agar rute dan views terbaru langsung aktif.

---

## 2. Daftar File: Upload Baru & Upload Ulang (Update SKL & Pengaturan)

### 2.1. File Baru yang Wajib Di-upload

| No | Lokasi & Nama File | Peran / Deskripsi | Status Hosting |
|---|---|---|:---:|
| 1 | `app/Views/admin/nihai/cetak_skl.php` | Template cetak Surat Keterangan Kelulusan (SKL) resmi ukuran A4 portrait lengkap kop, box predikat global, foto 3x4, titimangsa | ⏳ Siap Upload |
| 2 | `app/Views/admin/nihai/pengaturan.php` | Halaman Pengaturan Dokumen Nihai Terpusat: kop surat, identitas lembaga, pejabat, teks SKL | ⏳ Siap Upload |
| 3 | `nihai_tables.sql` | Master script SQL terbaru (sudah include 5 kolom dokumen) | ⏳ Siap Eksekusi / Cadangan |

### 2.2. File Eksisting yang Perlu Di-upload Ulang (Replace)

| No | Lokasi & Nama File | Perubahan yang Ditambahkan | Status Hosting |
|---|---|---|:---:|
| 1 | `app/Controllers/Admin/Nihai.php` | Method `cetak_skl()`, `pengaturan()`, `save_pengaturan()`, update `save_periode()` | ⏳ Siap Replace |
| 2 | `app/Controllers/Siswa/Nihai.php` | Method `cetak_skl()` untuk akses cetak santri mandiri | ⏳ Siap Replace |
| 3 | `app/Config/Routes.php` | Rute `admin/nihai/cetak_skl/(:num)`, `admin/nihai/pengaturan`, `siswa/nihai/cetak_skl/(:num)` | ⏳ Siap Replace |
| 4 | `app/Views/layout/sidebar.php` | Penambahan sub-menu "Pengaturan Dokumen" di menu Master Nihai Admin & Pendidikan | ⏳ Siap Replace |
| 5 | `public/css/modern-style.css` | Class `.btn-action-skl` (tombol aksen emas/amber elegan) | ⏳ Siap Replace |
| 6 | `app/Views/admin/nihai/rekap.php` | Tab ke-5 "Pengaturan Dokumen & SKL" & tombol `[SKL]` pada kolom aksi matriks nilai | ⏳ Siap Replace |
| 7 | `app/Views/admin/nihai/peserta.php` | Tab ke-5 "Pengaturan Dokumen & SKL" & tombol `[SKL]` pada daftar santri | ⏳ Siap Replace |
| 8 | `app/Views/admin/nihai/ujian.php` | Navigasi tab ke-5 "Pengaturan Dokumen & SKL" | ⏳ Siap Replace |
| 9 | `app/Views/admin/nihai/predikat.php` | Navigasi tab ke-5 "Pengaturan Dokumen & SKL" | ⏳ Siap Replace |
| 10 | `app/Views/siswa/nihai/index.php` | Tombol `Cetak SKL Resmi` di dashboard santri | ⏳ Siap Replace |


---

## 3. Skema Database, Relasi Antar-Tabel & Query SQL

### 3.1. Diagram Relasi Database (ERD)

```mermaid
erDiagram
    tb_tahun_ajaran ||--o{ tb_nihai_periode : "berjalan pada (id_tahun_ajaran)"
    tb_program ||--o{ tb_nihai_periode : "diterapkan pada (id_program)"
    
    tb_nihai_periode ||--o{ tb_nihai_predikat : "memiliki rentang predikat (id_periode)"
    tb_nihai_periode ||--o{ tb_nihai_ujian : "memiliki daftar mata ujian (id_periode)"
    tb_nihai_periode ||--o{ tb_nihai_peserta : "memiliki santri peserta (id_periode)"
    
    tb_guru ||--o{ tb_nihai_ujian : "ditugaskan menguji (id_guru_penguji)"
    tb_nihai_ujian ||--o{ tb_nihai_kriteria : "memiliki aspek kriteria (id_ujian)"
    
    tb_siswa ||--o{ tb_nihai_peserta : "didaftarkan sebagai (id_siswa)"
    tb_nihai_predikat ||--o{ tb_nihai_peserta : "memperoleh predikat (id_predikat)"
    
    tb_nihai_peserta ||--o{ tb_nihai_nilai : "memperoleh nilai aspek (id_peserta)"
    tb_nihai_kriteria ||--o{ tb_nihai_nilai : "dinilai per aspek (id_kriteria)"
    tb_guru ||--o{ tb_nihai_nilai : "diinput oleh (diinput_oleh)"
    
    tb_nihai_peserta ||--o{ tb_nihai_nilai_ujian : "memiliki nilai akhir ujian (id_peserta)"
    tb_nihai_ujian ||--o{ tb_nihai_nilai_ujian : "diakumulasi ke ujian (id_ujian)"
```

### 3.2. Penjelasan Relasi Antar-Tabel

1. **Relasi ke Tabel Eksisting (Non-Nihai):**
   - `tb_nihai_periode.id_tahun_ajaran` berelasi ke `tb_tahun_ajaran.id` (Tahun ajaran aktif saat ujian diselenggarakan).
   - `tb_nihai_periode.id_program` berelasi ke `tb_program.id` (Jenjang pendidikan, misal: Aliyah/Tsanawi).
   - `tb_nihai_ujian.id_guru_penguji` berelasi ke `tb_guru.id` (Ustadz/Ustadzah yang ditugaskan menilai).
   - `tb_nihai_peserta.id_siswa` berelasi ke `tb_siswa.id` (Data pokok santri tingkat akhir).
   - `tb_nihai_nilai.diinput_oleh` berelasi ke `tb_guru.id` (Audit trail pencatat nilai).

2. **Relasi Internal Modul Nihai:**
   - Satu periode (`tb_nihai_periode`) memiliki banyak predikat kelulusan (`tb_nihai_predikat`), banyak mata ujian (`tb_nihai_ujian`), dan banyak peserta santri (`tb_nihai_peserta`).
   - Satu mata ujian (`tb_nihai_ujian`) memiliki 1 hingga banyak sub-kriteria bobot (`tb_nihai_kriteria`).
   - Satu peserta (`tb_nihai_peserta`) memiliki catatan rincian nilai (`tb_nihai_nilai`) dan nilai akhir per ujian (`tb_nihai_nilai_ujian`).

---

### 3.3. Script SQL Pembuatan 7 Tabel Baru (`nihai_tables.sql`)

Salin dan jalankan seluruh query SQL berikut di database server hosting Anda:

```sql
-- ==============================================================
-- MODUL IMTIHAN NIHAI (UJIAN KELULUSAN SANTRI TINGKAT AKHIR)
-- ==============================================================

-- 1. TABEL AGENDA PERIODE NIHAI
CREATE TABLE IF NOT EXISTS `tb_nihai_periode` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_tahun_ajaran` INT(11) NOT NULL,
    `id_program` INT(11) NOT NULL,
    `nama_periode` VARCHAR(255) NOT NULL,
    `nama_periode_arab` VARCHAR(255) NULL,
    `satuan_pendidikan` VARCHAR(255) DEFAULT 'Pondok Pesantren Salaf Modern',
    `alamat_kop` TEXT NULL,
    `tgl_mulai` DATE NULL,
    `tgl_selesai` DATE NULL,
    `tgl_titimangsa` DATE NULL,
    `tempat_titimangsa` VARCHAR(100) DEFAULT 'Ciamis',
    `nama_pimpinan` VARCHAR(255) DEFAULT 'Pimpinan Pondok Pesantren',
    `jabatan_pimpinan` VARCHAR(150) DEFAULT 'Pimpinan Pondok Pesantren',
    `nip_pimpinan` VARCHAR(100) NULL,
    `format_nomor_syahadah` VARCHAR(255) DEFAULT '{NO}/PONTREN-NI/NIHAI/{TAHUN}',
    `min_total_poin_lulus` DECIMAL(8,2) DEFAULT 600.00,
    `teks_pembuka_skl` TEXT NULL,
    `teks_penutup_skl` TEXT NULL,
    `status` ENUM('Aktif', 'Selesai') DEFAULT 'Aktif',
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    INDEX `idx_tahun_program` (`id_tahun_ajaran`, `id_program`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. TABEL RENTANG PREDIKAT KELULUSAN
CREATE TABLE IF NOT EXISTS `tb_nihai_predikat` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_periode` INT(11) UNSIGNED NOT NULL,
    `nama_predikat` VARCHAR(100) NOT NULL,
    `nama_predikat_arab` VARCHAR(100) NULL,
    `min_poin` DECIMAL(8,2) DEFAULT 0.00,
    `max_poin` DECIMAL(8,2) DEFAULT 0.00,
    `status_kelulusan` ENUM('Lulus', 'Tidak Lulus') DEFAULT 'Lulus',
    `keterangan` VARCHAR(255) NULL,
    `urutan` INT(5) DEFAULT 1,
    INDEX `idx_predikat_periode` (`id_periode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. TABEL DAFTAR 10-20 MATA UJIAN KHUSUS
CREATE TABLE IF NOT EXISTS `tb_nihai_ujian` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_periode` INT(11) UNSIGNED NOT NULL,
    `nama_ujian` VARCHAR(255) NOT NULL,
    `nama_ujian_arab` VARCHAR(255) NULL,
    `id_guru_penguji` INT(11) NOT NULL,
    `batas_waktu` DATE NULL,
    `kkm` DECIMAL(5,2) DEFAULT 60.00,
    `urutan` INT(5) DEFAULT 1,
    `created_at` DATETIME NULL,
    INDEX `idx_ujian_periode` (`id_periode`),
    INDEX `idx_guru_penguji` (`id_guru_penguji`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. TABEL SUB-KRITERIA BOBOT PENILAIAN PER UJIAN
CREATE TABLE IF NOT EXISTS `tb_nihai_kriteria` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_ujian` INT(11) UNSIGNED NOT NULL,
    `nama_kriteria` VARCHAR(255) NOT NULL,
    `nama_kriteria_arab` VARCHAR(255) NULL,
    `bobot` DECIMAL(5,2) DEFAULT 100.00,
    `urutan` INT(5) DEFAULT 1,
    INDEX `idx_kriteria_ujian` (`id_ujian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. TABEL SANTRI PESERTA NIHAI & SYAHADAH
CREATE TABLE IF NOT EXISTS `tb_nihai_peserta` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_periode` INT(11) UNSIGNED NOT NULL,
    `id_siswa` INT(11) NOT NULL,
    `nomor_syahadah` VARCHAR(100) NULL,
    `total_poin_akhir` DECIMAL(8,2) DEFAULT 0.00,
    `rata_rata_akhir` DECIMAL(5,2) DEFAULT 0.00,
    `id_predikat` INT(11) UNSIGNED NULL,
    `status_kelulusan` ENUM('Lulus', 'Tidak Lulus', 'Belum Lengkap') DEFAULT 'Belum Lengkap',
    `created_at` DATETIME NULL,
    INDEX `idx_periode_siswa` (`id_periode`, `id_siswa`),
    INDEX `idx_peserta_siswa` (`id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. TABEL DETAIL NILAI SANTRI PER KRITERIA
CREATE TABLE IF NOT EXISTS `tb_nihai_nilai` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_peserta` INT(11) UNSIGNED NOT NULL,
    `id_ujian` INT(11) UNSIGNED NOT NULL,
    `id_kriteria` INT(11) UNSIGNED NOT NULL,
    `nilai` DECIMAL(5,2) DEFAULT 0.00,
    `catatan` VARCHAR(255) NULL,
    `diinput_oleh` INT(11) NOT NULL,
    `waktu_input` DATETIME NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    INDEX `idx_peserta_kriteria` (`id_peserta`, `id_kriteria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. TABEL AGREGAT NILAI AKHIR PER MATA UJIAN
CREATE TABLE IF NOT EXISTS `tb_nihai_nilai_ujian` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_peserta` INT(11) UNSIGNED NOT NULL,
    `id_ujian` INT(11) UNSIGNED NOT NULL,
    `nilai_akhir_ujian` DECIMAL(5,2) DEFAULT 0.00,
    `status_ujian` ENUM('Sudah Ujian', 'Tidak Ikut') DEFAULT 'Sudah Ujian',
    `catatan_penguji` VARCHAR(255) NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    INDEX `idx_peserta_ujian` (`id_peserta`, `id_ujian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## 4. Filosofi & Karakteristik Khusus Modul Nihai

Modul **Imtihan Nihai** memiliki karakteristik spesifik yang membedakannya secara mutlak dari jadwal pelajaran reguler harian:
1. **Mandiri & Terpisah Total dari KBM Harian:** Tidak terikat jadwal mingguan (Senin–Ahad) atau jam pelajaran.
2. **Fleksibel Rombel (Non-Kelas Tunggal):** Santri tingkat akhir yang di-plot dapat berasal dari berbagai gabungan kelas akhir.
3. **Sistem Kunci 1-Tombol Terpusat:** Admin cukup mengklik tombol status `Aktif (Buka)` atau `Selesai (Kunci)` pada tabel periode untuk membuka atau mengunci penginputan nilai guru penguji. Tidak memerlukan penyetelan batas jam/menit per ujian yang rumit.
4. **Kalkulasi Akumulasi Total Poin Dinamis:** Kelulusan ditentukan dari perolehan total poin seluruh paket ujian (10–20 jenis ujian). Santri yang tidak ikut ujian otomatis memperoleh nilai 0.

---

## 5. Alur Kerja Sistem Berdasarkan Peran Pengguna (Role Workflow)

1. **Admin / Pendidikan (`admin/nihai`):**
   - Menetapkan agenda periode ujian per program & tahun ajaran aktif.
   - Mengatur daftar 10–20 mata ujian beserta guru penguji yang ditugaskan.
   - Melakukan plotting peserta santri tingkat akhir dan mencetak nomor syahadah berurutan otomatis.
   - Mengatur rentang predikat kelulusan (*Mumtaz, Jayyid Jiddan, Jayyid, Maqbul, Rasib*).
   - Memantau matriks rekapitulasi nilai, export Excel, dan mencetak transkrip nilai syahadah.

2. **Guru Penguji (`guru/nihai`):**
   - Masuk ke portal guru dan memilih mata ujian yang ditugaskan.
   - Mengatur kriteria aspek penilaian dan persentase bobot mandiri (total bobot valid 100%).
   - Menginput nilai santri dengan auto-calculate live dan menyimpan nilai via tombol simpan atas/bawah.
   - Form otomatis terkunci saat admin mengubah status agenda menjadi *Selesai*.

3. **Pengawas (`pengawas/nihai`):**
   - Memantau kepatuhan guru penguji dalam menginput nilai santri secara transparan.
   - Melihat indikator ujian tuntas 100% vs ujian yang masih tertunda.

4. **Santri (`siswa/nihai`):**
   - Melihat rincian nilai ujian akhir yang telah diinput penguji.
   - Memantau status kelulusan, total poin, predikat akhir, dan mencetak lembar transkrip syahadah.

---

## 6. Fitur Export Excel & Cetak Transkrip / Rekapitulasi

1. **Export Excel Matriks Nilai (`PhpOffice\PhpSpreadsheet`):**
   - Didukung kalkulasi real-time sebelum generate file.
   - Pembersihan output buffer (`ob_end_clean`) untuk mencegah file Excel rusak/korup saat diunduh.
   - Format angka rapi (desimal `0.00`, total `#,##0.00`, NIS text dengan preservasi leading zero).
   - Penataan warna status kelulusan (*Lulus: Hijau, Tidak Lulus: Merah, Proses: Kuning*).
   - Tersedia di halaman [Rekap Nilai](file:///c:/xampp/htdocs/digital_system_ci4/app/Views/admin/nihai/rekap.php) dan [Agenda Periode](file:///c:/xampp/htdocs/digital_system_ci4/app/Views/admin/nihai/periode.php).

2. **Cetak Lembar Rekap Resmi Landscape (`admin/nihai/cetak_rekap`):**
   - Format cetak landscape profesional dilengkapi Kop Dokumen resmi, matriks seluruh nilai mata ujian, ringkasan statistik kelulusan santri, serta titimangsa dan tanda tangan Pimpinan Pondok Pesantren.

3. **Cetak Transkrip Syahadah (Halaman Belakang Ijazah):**
   - **Versi Bahasa Arab (`cetak_transkrip_arab`):** Format RTL *Kasyful Darajat* lengkap dengan penamaan materi ujian aksara Arab, predikat Arab (*Mumtaz, Jayyid Jiddan*), dan titimangsa pimpinan.
   - **Versi Bahasa Indonesia (`cetak_transkrip_id`):** Format resmi bahasa Indonesia untuk keperluan kedinasan atau instansi luar negeri/alumni.

---

## 7. Fitur Surat Keterangan Kelulusan (SKL) Resmi A4 & Pengaturan Dokumen Terpusat (Global)

### 7.1. Mengapa Pengaturan Dokumen Dibuat Terpusat & Global (1 Kali Setting)?
1. **Bebas Ribet Setiap Buka Agenda Baru:** Admin tidak perlu menyetel ulang kop surat, nama pimpinan, dan redaksi surat setiap kali membuka agenda ujian baru (misal: beda tahun ajaran atau program Aliyah vs Tsanawiyah). Cukup atur **1 kali di halaman Pengaturan Dokumen**, dan berlaku untuk seluruh berkas SKL santri.
2. **Kop Berbasis Gambar (PNG) untuk Presisi 100%:**
   - Menyusun kaligrafi Arab, logo, dan alamat via HTML sering kali mengalami pergeseran margin atau ketidaksesuaian font di perangkat/printer yang berbeda.
   - Dengan fitur **Unggah Kop PNG**, pondok cukup mengunggah 1 file gambar kop resmi (hasil desain Canva/Corel/Photoshop). Dokumen cetak dijamin presisi, rapi, tajam, dan tidak bergeser sama sekali.
3. **Data Santri & Predikat Otomatis 100% Real-Time:**
   - **Nama, NIS, Kelas, Program:** Langsung ditarik otomatis dari database santri (`tb_siswa`, `tb_kelas`, `tb_program`).
   - **Predikat Kelulusan:** Dihitung otomatis dari akumulasi transkrip total poin santri (`tb_nihai_predikat`), bukan nilai per mapel.
   - **Nomor Syahadah:** Diterbitkan otomatis dari tabel peserta ujian Nihai.

### 7.2. Elemen Konfigurasi Halaman Pengaturan Dokumen Global
Halaman [Pengaturan Dokumen](file:///c:/xampp/htdocs/digital_system_ci4/app/Views/admin/nihai/pengaturan.php) mencakup:
- **Unggah Kop Gambar (PNG / JPG / WEBP):** Dilengkapi live preview kop saat ini, opsi hapus/ganti kop, dan fallback ke kop teks bawaan jika belum ada gambar.
- **Identitas Satuan Pendidikan:** Nama resmi lembaga (misal: *Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah*).
- **Pejabat Penandatangan:** Sebutan jabatan (e.g. *Pengasuh Pondok Pesantren* atau *Mudir Ma'had*), nama lengkap pimpinan, dan NIP/NIY resmi.
- **Titimangsa:** Kota penerbitan surat (misal: *Bogor* atau *Ciamis*).
- **Redaksi Teks SKL:** Kustomisasi paragraf pembuka dan penutup resmi.

### 7.3. Karakteristik & Spesifikasi Cetak SKL A4 (`cetak_skl.php`)
1. **Dimensi Standar Kertas:** Format **A4 Portrait** (210mm x 297mm) dengan double frame hias (`.outer-frame` 2.5px solid & `.inner-frame` 1px solid) yang pas 1 lembar utuh tanpa meluber ke halaman 2.
2. **Kop Gambar PNG Responsif:** Menampilkan gambar kop resmi pondok pesantren selebar halaman (`width: 100%`).
3. **Identitas Santri:** Menampilkan **Nama Lengkap**, **NIS**, **Kelas** murni (tanpa sebutan "kelas akhir"), **Program**, dan **Satuan Pendidikan**.
4. **Predikat Kelulusan Global:** Kotak tengah besar menampilkan status **DINYATAKAN LULUS** dan predikat akumulasi poin akhir santri (*BAIK*, *ISTIMEWA*, dll.).
5. **Legalisasi & Foto:** Kotak pas foto santri 3 x 4 cm di kiri bawah dan tanda tangan pejabat pengasuh di kanan bawah.
6. **Aksesibilitas Tombol `[SKL]`:** Tersedia tombol emas/amber di Matriks Rekap Nilai Admin, Daftar Santri Peserta Admin, dan Dashboard Portal Santri.


