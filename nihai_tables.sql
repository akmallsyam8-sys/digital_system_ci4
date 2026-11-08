-- ==============================================================
-- STRUKTUR TABEL MODUL NIHAI (IMTIHAN NIHAI / UJIAN AKHIR KELULUSAN)
-- File: nihai_tables.sql
-- Pondok Pesantren Nurul Iman Alhasanah
-- ==============================================================

-- 1. Tabel Periode / Agenda Nihai per Program
CREATE TABLE IF NOT EXISTS `tb_nihai_periode` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_tahun_ajaran` INT(11) NOT NULL,
    `id_program` INT(11) NOT NULL,
    `nama_periode` VARCHAR(255) NOT NULL,
    `nama_periode_arab` VARCHAR(255) NULL,
    `tgl_mulai` DATE NULL,
    `tgl_selesai` DATE NULL,
    `tgl_titimangsa` DATE NULL,
    `tempat_titimangsa` VARCHAR(100) DEFAULT 'Ciamis',
    `nama_pimpinan` VARCHAR(255) DEFAULT 'Pimpinan Pondok Pesantren',
    `nip_pimpinan` VARCHAR(100) NULL,
    `satuan_pendidikan` VARCHAR(255) DEFAULT 'Pondok Pesantren Nurul Iman Al Hasanah',
    `alamat_kop` VARCHAR(255) DEFAULT 'JL.Raya Leuwiliang-Karacak KM.03 No. 11 Kp.Geledug Ds.Barengkok Kec.Leuwiliang,Bogor 16640',
    `jabatan_pimpinan` VARCHAR(100) DEFAULT 'Pengasuh Pondok Pesantren',
    `teks_pembuka_skl` TEXT NULL,
    `teks_penutup_skl` TEXT NULL,
    `format_nomor_syahadah` VARCHAR(255) DEFAULT '{NO}/PONTREN-NI/NIHAI/{TAHUN}',
    `min_total_poin_lulus` DECIMAL(8,2) DEFAULT 600.00,
    `status` ENUM('Aktif', 'Selesai') DEFAULT 'Aktif',
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabel Rentang Predikat Kelulusan Nihai
CREATE TABLE IF NOT EXISTS `tb_nihai_predikat` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_periode` INT(11) UNSIGNED NOT NULL,
    `nama_predikat` VARCHAR(100) NOT NULL,
    `nama_predikat_arab` VARCHAR(100) NULL,
    `min_poin` DECIMAL(8,2) DEFAULT 0.00,
    `max_poin` DECIMAL(8,2) DEFAULT 0.00,
    `status_kelulusan` ENUM('Lulus', 'Tidak Lulus') DEFAULT 'Lulus',
    `keterangan` VARCHAR(255) NULL,
    `urutan` INT(5) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel Daftar 10-20 Jenis Ujian Khusus Nihai
CREATE TABLE IF NOT EXISTS `tb_nihai_ujian` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_periode` INT(11) UNSIGNED NOT NULL,
    `nama_ujian` VARCHAR(255) NOT NULL,
    `nama_ujian_arab` VARCHAR(255) NULL,
    `id_guru_penguji` INT(11) NOT NULL,
    `batas_waktu` DATE NULL,
    `kkm` DECIMAL(5,2) DEFAULT 60.00,
    `urutan` INT(5) DEFAULT 1,
    `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tabel Kriteria / Aspek Penilaian per Ujian (diatur guru penguji)
CREATE TABLE IF NOT EXISTS `tb_nihai_kriteria` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `id_ujian` INT(11) UNSIGNED NOT NULL,
    `nama_kriteria` VARCHAR(255) NOT NULL,
    `nama_kriteria_arab` VARCHAR(255) NULL,
    `bobot` DECIMAL(5,2) DEFAULT 100.00,
    `urutan` INT(5) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Tabel Peserta Santri Ujian Nihai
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
    INDEX `idx_periode_siswa` (`id_periode`, `id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Tabel Detail Nilai Santri per Kriteria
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Tabel Agregat Nilai Akhir per Ujian Santri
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Tabel Pengaturan Dokumen Nihai Terpusat & Global
CREATE TABLE IF NOT EXISTS `tb_nihai_pengaturan` (
    `id` INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kop_image` VARCHAR(255) NULL,
    `watermark_image` VARCHAR(255) NULL,
    `satuan_pendidikan` VARCHAR(255) DEFAULT 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah',
    `nama_pimpinan` VARCHAR(255) DEFAULT 'Pimpinan Pondok Pesantren',
    `jabatan_pimpinan` VARCHAR(150) DEFAULT 'Pengasuh Pondok Pesantren',
    `nip_pimpinan` VARCHAR(100) NULL,
    `tempat_titimangsa` VARCHAR(100) DEFAULT 'Bogor',
    `tgl_mulai_ujian` DATE NULL,
    `tgl_selesai_ujian` DATE NULL,
    `teks_pembuka_skl` TEXT NULL,
    `teks_pernyataan_skl` TEXT NULL,
    `teks_penutup_skl` TEXT NULL,
    `updated_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_nihai_pengaturan` (`id`, `satuan_pendidikan`, `nama_pimpinan`, `jabatan_pimpinan`, `tempat_titimangsa`, `teks_pembuka_skl`, `teks_penutup_skl`, `updated_at`)
VALUES (1, 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah', 'K.H. Pimpinan Pondok Pesantren', 'Pengasuh Pondok Pesantren', 'Bogor',
'Yang bertanda tangan di bawah ini, Pengasuh / Pimpinan Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah Leuwiliang, Bogor, Jawa Barat, dengan ini menerangkan bahwa santri yang tersebut di bawah ini:',
'Demikian Surat Keterangan Nilai Ujian Akhir ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.',
NOW())
ON DUPLICATE KEY UPDATE `updated_at` = VALUES(`updated_at`);
