# DOKUMEN PERENCANAAN & ARSITEKTUR SISTEM
## Modul Baru: Imtihan Nihai (Ujian Akhir Kelulusan Santri)

**Nama File Dokumentasi:** `nihai.md`  
**Tanggal:** 23 Oktober 2026  
**Status:** Draf Arsitektur & Spesifikasi Lengkap  
**Penulis:** Tim Pengembang & Antigravity AI  

---

## 1. Latar Belakang & Karakteristik Khusus Modul Nihai

### 1.1. Filosofi & Perbedaan dengan KBM Reguler
Modul **Nihai** dirancang khusus untuk mengakomodasi **Imtihan Nihai (Ujian Akhir Kelulusan Pondok Pesantren)** yang diselenggarakan pada rentang waktu khusus (umumnya 5 bulan terakhir masa pendidikan santri tingkat akhir).

Karakteristik utama:
1. **Terpisah Total dari Jadwal Rutin KBM:**
   * Tidak terikat pada hari (Senin–Minggu), jam pelajaran, atau ruang kelas reguler.
   * Ujian Nihai merupakan rangkaian pengujian mandiri di luar rapor semesteran.
2. **Peserta Bebas Rombel (Non-Kelas Tunggal):**
   * Santri peserta tidak dipatok pada 1 kelas yang ada sekarang.
   * Admin menentukan santri peserta berdasarkan jenjang/program kelulusan (bisa gabungan beberapa kelas/kelompok santri akhir).
3. **Fleksibel & Dinamis per Program:**
   * Setiap program (misal: Aliyah, Tsanawi, Tahfidz) memiliki paket ujian Nihai yang berbeda.
   * Terdiri dari **10 hingga 20 jenis ujian khusus** yang tiap tahunnya bisa bertambah, berkurang, atau berganti materi (misal: *Fathul Qorib, Amaliyah Tadris, Khutbah/Khitobah, Tahfidz, Fathul Mu'in, Bahasa Arab/Inggris*).
4. **Kriteria Penilaian & Bobot Fleksibel per Guru Penguji:**
   * Tiap jenis ujian diuji oleh 1 guru penguji yang ditugaskan.
   * Guru penguji memiliki wewenang untuk mengatur **Kriteria/Aspek Penilaian** beserta bobotnya masing-masing (misal: Ceramah = Kelancaran 40%, Tata Bahasa 30%, Penampilan 30%).
5. **Penentuan Kelulusan Berbasis Total Poin Dinamis:**
   * Kelulusan santri dihitung dari **Akumulasi Total Poin** seluruh mata ujian.
   * Standar total poin kelulusan dan rentang predikat disetel fleksibel di database oleh Pimpinan Pondok.
   * Santri yang tidak hadir / tidak mengikuti ujian otomatis mendapatkan nilai **0** pada ujian tersebut dan berimbas langsung pada total poin kelulusan.
6. **Fokus Cetak: Transkrip Nilai / Syahadah (Halaman Belakang):**
   * Desain fokus pada cetak resmi **Transkrip Nilai Nihai (Kasyful Darajat)** dalam 2 versi (Bilingual: Versi Bahasa Arab & Versi Bahasa Indonesia).
   * Piagam/ijazah depan didesain terpisah di percetakan, di mana tim percetakan tinggal mengambil rekap data peserta, total nilai, dan predikat dari sistem ini.
7. **Aktivasi On-Demand per Semester Aktif:**
   * Di sistem ada semester Ganjil dan Genap. Jika pada semester aktif admin membuat agenda Ujian Nihai, maka modul aktif. Jika belum dibuat, modul berstatus *Belum Ada Agenda Ujian Nihai*.

---

## 2. Struktur Database & Skema Relasi Antar-Tabel

```mermaid
erDiagram
    TB_TAHUN_AJARAN ||--o{ TB_NIHAI_PERIODE : "berjalan pada"
    TB_PROGRAM ||--o{ TB_NIHAI_PERIODE : "diterapkan pada"
    TB_NIHAI_PERIODE ||--o{ TB_NIHAI_PREDIKAT : "memiliki rentang predikat"
    TB_NIHAI_PERIODE ||--o{ TB_NIHAI_UJIAN : "memiliki mata ujian"
    TB_NIHAI_PERIODE ||--o{ TB_NIHAI_PESERTA : "memiliki daftar santri"
    TB_GURU ||--o{ TB_NIHAI_UJIAN : "menguji mata ujian"
    TB_NIHAI_UJIAN ||--o{ TB_NIHAI_KRITERIA : "dibagi menjadi aspek/bobot"
    TB_SISWA ||--o| TB_NIHAI_PESERTA : "didaftarkan sebagai"
    TB_NIHAI_PESERTA ||--o{ TB_NIHAI_NILAI : "memperoleh nilai aspek"
    TB_NIHAI_KRITERIA ||--o{ TB_NIHAI_NILAI : "dinilai per kriteria"
    TB_NIHAI_PESERTA ||--o{ TB_NIHAI_NILAI_UJIAN : "memiliki nilai akhir ujian"
    TB_NIHAI_UJIAN ||--o{ TB_NIHAI_NILAI_UJIAN : "diakumulasi"
    TB_NIHAI_PREDIKAT ||--o{ TB_NIHAI_PESERTA : "menentukan predikat akhir"
```

---

### 2.1. Detail Spesifikasi Tabel Database

#### 1. Tabel `tb_nihai_periode` (Master Periode / Agenda Nihai)
Menyimpan paket ujian nihai yang dibuat pada semester aktif untuk program tertentu.
```sql
CREATE TABLE tb_nihai_periode (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_tahun_ajaran INT NOT NULL,
    id_program INT NOT NULL,
    nama_periode VARCHAR(255) NOT NULL, -- Contoh: "Imtihan Nihai Aliyah Angkatan IX 2026/2027"
    nama_periode_arab VARCHAR(255) NULL, -- Contoh: "الامتحان النهائي للمرحلة العالية"
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL, -- Batas akhir penginputan nilai
    tgl_titimangsa DATE NOT NULL, -- Tanggal surat kelulusan / transkrip
    tempat_titimangsa VARCHAR(100) DEFAULT 'Ciamis',
    nama_pimpinan VARCHAR(255) NOT NULL, -- Nama Pimpinan Pondok Pesantren
    nip_pimpinan VARCHAR(100) NULL,
    format_nomor_syahadah VARCHAR(255) DEFAULT '{NO}/PONTREN-NI/NIHAI/{TAHUN}',
    min_total_poin_lulus DECIMAL(8,2) NOT NULL DEFAULT 600.00, -- Syarat kelulusan total poin
    status ENUM('Aktif', 'Selesai') DEFAULT 'Aktif',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tahun_ajaran) REFERENCES tb_tahun_ajaran(id) ON DELETE CASCADE,
    FOREIGN KEY (id_program) REFERENCES tb_program(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 2. Tabel `tb_nihai_predikat` (Master Rentang Predikat Kelulusan)
Diatur dinamis oleh Pimpinan Pondok per periode/program.
```sql
CREATE TABLE tb_nihai_predikat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_periode INT NOT NULL,
    nama_predikat VARCHAR(100) NOT NULL, -- Contoh: Mumtaz, Jayyid Jiddan, Jayyid, Maqbul, Rasib
    nama_predikat_arab VARCHAR(100) NOT NULL, -- ممتاز, جيد جدا, جيد, مقبول, راسب
    min_poin DECIMAL(8,2) NOT NULL, -- Contoh: 900.00
    max_poin DECIMAL(8,2) NOT NULL, -- Contoh: 1000.00
    status_kelulusan ENUM('Lulus', 'Tidak Lulus') DEFAULT 'Lulus',
    keterangan VARCHAR(255) NULL,
    urutan INT DEFAULT 1,
    FOREIGN KEY (id_periode) REFERENCES tb_nihai_periode(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 3. Tabel `tb_nihai_ujian` (Daftar 10–20 Jenis Ujian Khusus)
```sql
CREATE TABLE tb_nihai_ujian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_periode INT NOT NULL,
    nama_ujian VARCHAR(255) NOT NULL, -- Contoh: "Fathul Qorib", "Khitobah / Ceramah"
    nama_ujian_arab VARCHAR(255) NULL, -- Contoh: "فتح القريب المجيب", "الخطابة والوعظ"
    id_guru_penguji INT NOT NULL, -- Ustadz penilai
    batas_waktu DATE NULL, -- Batas waktu khusus ujian ini (jika diperpanjang admin)
    kkm DECIMAL(5,2) DEFAULT 60.00,
    urutan INT DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_periode) REFERENCES tb_nihai_periode(id) ON DELETE CASCADE,
    FOREIGN KEY (id_guru_penguji) REFERENCES tb_guru(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 4. Tabel `tb_nihai_kriteria` (Aspek & Bobot Penilaian per Ujian)
Diatur mandiri oleh Guru Penguji untuk ujian yang diampunya.
```sql
CREATE TABLE tb_nihai_kriteria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_ujian INT NOT NULL,
    nama_kriteria VARCHAR(255) NOT NULL, -- Contoh: "Kelancaran", "Makharijul Huruf", "Tata Bahasa"
    nama_kriteria_arab VARCHAR(255) NULL,
    bobot DECIMAL(5,2) NOT NULL DEFAULT 100.00, -- Persentase bobot (total harus 100%)
    urutan INT DEFAULT 1,
    FOREIGN KEY (id_ujian) REFERENCES tb_nihai_ujian(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 5. Tabel `tb_nihai_peserta` (Santri yang Ditunjuk Ikut Nihai)
```sql
CREATE TABLE tb_nihai_peserta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_periode INT NOT NULL,
    id_siswa INT NOT NULL,
    nomor_syahadah VARCHAR(100) NULL, -- Auto-generate sesuai template (misal: 001/PONTREN-NI/NIHAI/2026)
    total_poin_akhir DECIMAL(8,2) DEFAULT 0.00,
    rata_rata_akhir DECIMAL(5,2) DEFAULT 0.00,
    id_predikat INT NULL,
    status_kelulusan ENUM('Lulus', 'Tidak Lulus', 'Belum Lengkap') DEFAULT 'Belum Lengkap',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_periode) REFERENCES tb_nihai_periode(id) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES tb_siswa(id),
    FOREIGN KEY (id_predikat) REFERENCES tb_nihai_predikat(id) ON DELETE SET NULL,
    UNIQUE KEY unique_peserta_periode (id_periode, id_siswa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 6. Tabel `tb_nihai_nilai` (Detail Nilai per Kriteria Aspek)
```sql
CREATE TABLE tb_nihai_nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_peserta INT NOT NULL,
    id_ujian INT NOT NULL,
    id_kriteria INT NOT NULL,
    nilai DECIMAL(5,2) NOT NULL DEFAULT 0.00, -- Skala 0 - 100
    catatan VARCHAR(255) NULL,
    diinput_oleh INT NOT NULL,
    waktu_input DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_peserta) REFERENCES tb_nihai_peserta(id) ON DELETE CASCADE,
    FOREIGN KEY (id_ujian) REFERENCES tb_nihai_ujian(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kriteria) REFERENCES tb_nihai_kriteria(id) ON DELETE CASCADE,
    FOREIGN KEY (diinput_oleh) REFERENCES tb_guru(id),
    UNIQUE KEY unique_nilai_kriteria (id_peserta, id_kriteria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

#### 7. Tabel `tb_nihai_nilai_ujian` (Nilai Terkalkulasi per Ujian Santri)
Tabel agregat / cache agar rekap dan cetak transkrip berjalan instan dan cepat.
```sql
CREATE TABLE tb_nihai_nilai_ujian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_peserta INT NOT NULL,
    id_ujian INT NOT NULL,
    nilai_akhir_ujian DECIMAL(5,2) NOT NULL DEFAULT 0.00, -- Hasil penjumlahan (nilai kriteria * bobot / 100)
    status_ujian ENUM('Sudah Ujian', 'Tidak Ikut') DEFAULT 'Sudah Ujian',
    FOREIGN KEY (id_peserta) REFERENCES tb_nihai_peserta(id) ON DELETE CASCADE,
    FOREIGN KEY (id_ujian) REFERENCES tb_nihai_ujian(id) ON DELETE CASCADE,
    UNIQUE KEY unique_peserta_ujian (id_peserta, id_ujian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## 3. Alur Kerja Modul Nihai Berdasarkan Peran (Role Flow)

### 3.1. Peran Admin / Bagian Pendidikan
1. **Membuat Periode Nihai Baru:**
   * Memilih Program (misal: Aliyah).
   * Memasukkan nama periode, rentang tanggal ujian, batas akhir input nilai, tanggal transkrip, nama Pimpinan Pondok, dan template nomor syahadah.
   * Menetapkan standar minimal total poin kelulusan.
2. **Mengatur Rentang Predikat Kelulusan:**
   * Menentukan predikat kelulusan (Mumtaz, Jayyid Jiddan, Jayyid, Maqbul, Rasib) beserta batas poin minimal & maksimalnya.
3. **Mendaftarkan 10–20 Jenis Ujian Khusus:**
   * Menambahkan nama ujian (Indonesia & Arab).
   * Memilih Guru Penguji yang ditugaskan untuk masing-masing ujian.
4. **Plotting Peserta Nihai (Opsi B):**
   * Filter santri berdasarkan program/jenjang akhir.
   * Menampilkan daftar santri dengan checkbox.
   * Klik tombol *"Tambahkan ke Peserta Nihai"*.
   * Sistem otomatis men-generate **Nomor Syahadah/Ijazah** unik secara berurutan.
5. **Manajemen Batas Waktu / Perpanjangan Ujian:**
   * Admin memiliki wewenang untuk memperpanjang batas tanggal input pada 1–5 ujian tertentu yang terlambat tanpa membuka seluruh sistem.
6. **Rekapitulasi Nilai & Cetak Transkrip:**
   * Memantau matriks tabel kelulusan seluruh santri.
   * Tombol Cetak Transkrip Nilai (Versi Bahasa Indonesia).
   * Tombol Cetak Transkrip Nilai (Versi Bahasa Arab).
   * Tombol Ekspor Rekapitulasi ke Excel (untuk keperluan pihak percetakan piagam depan).

---

### 3.2. Peran Guru Penguji
1. **Melihat Daftar Ujian yang Diampu:**
   * Guru login dan membuka menu **Ujian Nihai**.
   * Sistem hanya menampilkan jenis ujian yang ditugaskan kepada guru tersebut pada periode aktif.
2. **Pengaturan Kriteria Penilaian & Bobot:**
   * Guru dapat menambah kriteria penilaian (misal: Ujian Ceramah -> Kelancaran 40%, Tata Bahasa 30%, Sikap 30%).
   * Sistem memvalidasi total bobot wajib 100%.
   * *Jika ujian langsung 1 angka:* sistem menyediakan default 1 kriteria "Nilai Ujian" (100%).
3. **Penginputan Nilai Santri:**
   * Tampil tabel santri peserta Nihai.
   * Terdapat kolom input nilai angka (skala 0–100) per kriteria.
   * Nilai akhir terhitung otomatis secara real-time di layar.
   * Santri yang tidak hadir / tidak mengikuti ujian dibiarkan 0 (sistem mencatat nilai 0).
   * Klik tombol **Simpan Nilai Ujian**.
   * Jika batas tanggal sudah terlewati dan tidak diperpanjang admin, form input terkunci otomatis (*read-only*).

---

### 3.3. Peran Pengawas
1. **Monitoring Progres Penilaian Ujian Nihai:**
   * Membuka menu **Monitoring Nihai**.
   * Menampilkan dashboard progres:
     * Berapa persen ujian yang sudah selesai dinilai.
     * Guru penguji mana saja yang sudah 100% setor nilai.
     * Guru penguji mana saja yang masih tertunda/terlambat.
   * Memantau rekapitulasi capaian total poin santri secara transparan.

---

### 3.4. Peran Santri
1. **Pemeriksaan Status Peserta:**
   * Jika santri terdaftar sebagai peserta Nihai, menu **Ujian Nihai** muncul di portal santri.
   * Jika tidak terdaftar, menu tidak muncul / menampilkan keterangan bahwa santri bukan peserta Nihai semester ini.
2. **Melihat Nilai & Kelulusan:**
   * Santri dapat melihat daftar ujian yang sudah dinilai beserta nilai perolehannya.
   * Melihat total akumulasi poin, rata-rata, dan status predikat kelulusan (*Mumtaz, Jayyid Jiddan, dll.*).

---

## 4. Desain & Format Cetak Transkrip Nilai (Halaman Belakang Syahadah)

Sesuai kesepakatan, cetak dokumen difokuskan pada **Transkrip Nilai / Kasyful Darajat** (Halaman Belakang Syahadah) yang terdiri dari dua versi resmi:

### 4.1. Versi Bahasa Arab (Kasyful Darajat - كشف الدرجات)
* **Kop Surat:** Logo Pondok Pesantren, Nama Lembaga dalam Aksara Arab, Alamat Lengkap.
* **Judul Dokumen:** `كشف درجات الامتحان النهائي` (Transkrip Nilai Ujian Akhir).
* **Data Identitas Santri:**
  * `رقم الشهادة` (Nomor Syahadah)
  * `رقم القيد` (Nomor Induk / NIS)
  * `اسم الطالب / الطالبة` (Nama Lengkap Santri)
  * `مكان وتاريخ الميلاد` (Tempat & Tanggal Lahir)
  * `اسم الوالد` (Nama Ayah/Wali)
  * `البرنامج الدراسي` (Program Pendidikan)
* **Tabel Nilai (RTL - Kanan ke Kiri):**
  * Nomor (الرقم)
  * Mata Ujian (المواد الاختيارية / الاختبارات)
  * Nilai Angka (الدرجة بالأرقام)
  * Nilai Huruf / Predikat (التقدير)
* **Bagian Akumulasi Bawah:**
  * Total Poin (مجموع الدرجات)
  * Nilai Rata-rata (المعدل العام)
  * Predikat Kelulusan Akhir (التقدير النهائي: ممتاز / جيد جدا / إلخ)
* **Tanda Tangan Tunggal:**
  * Titimangsa: `حرر بـ [Tempat]، في [Tanggal Hijriyah / Masehi]`
  * Jabatan: `مدير المعهد الإسلامي` (Pimpinan Pondok Pesantren)
  * Nama Terang & Cap Lembaga.

### 4.2. Versi Bahasa Indonesia
* Format identik dengan versi Arab, menggunakan terminologi resmi bahasa Indonesia untuk keperluan administratif kedinasan, alumni, atau instansi luar.

---

## 5. Rencana Tahapan Implementasi (Roadmap)

| Tahap | Fokus Pekerjaan | Komponen File Utama |
|---|---|---|
| **Tahap 1** | **Database Migration & Seeder** | Buat 7 tabel modul Nihai (`tb_nihai_*`) |
| **Tahap 2** | **Panel Admin - Master Periode & Ujian** | `app/Controllers/Admin/Nihai.php`<br>`app/Views/admin/nihai/periode.php`<br>`app/Views/admin/nihai/ujian.php` |
| **Tahap 3** | **Panel Admin - Plotting Peserta & Predikat** | `app/Views/admin/nihai/peserta.php`<br>`app/Views/admin/nihai/predikat.php` |
| **Tahap 4** | **Panel Guru - Kriteria & Input Nilai** | `app/Controllers/Guru/Nihai.php`<br>`app/Views/guru/nihai/index.php`<br>`app/Views/guru/nihai/input.php` |
| **Tahap 5** | **Panel Admin - Rekapitulasi & Cetak Transkrip** | `app/Views/admin/nihai/rekap.php`<br>`app/Views/admin/nihai/cetak_transkrip_arab.php`<br>`app/Views/admin/nihai/cetak_transkrip_id.php` |
| **Tahap 6** | **Panel Pengawas & Panel Santri** | `app/Controllers/Pengawas/Nihai.php`<br>`app/Controllers/Siswa/Nihai.php` |
| **Tahap 7** | **Pengujian Sistem & Verifikasi Alur** | Testing kalkulasi poin, cetak PDF, dan penguncian tanggal |

---

> Dokumen blueprint ini siap digunakan sebagai acuan baku pengembangan Modul Nihai.
