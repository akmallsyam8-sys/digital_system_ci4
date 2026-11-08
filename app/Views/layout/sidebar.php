<?php
$role = session('role') ?? '';
$uri = service('uri');
$seg1 = $uri->getSegment(1);
$seg2 = $uri->getSegment(2);
$seg3 = $uri->getSegment(3);
?>

<link rel="stylesheet" href="<?= base_url('css/sidebar.css?v=' . time()) ?>">

<div class="custom-sidebar" id="sidebar">

    <div class="logo d-flex align-items-center gap-3 mb-4" style="padding: 0 24px; margin-top: 15px;">
        <img src="<?= base_url('assets/img/icon-192x192.png') ?>" alt="Logo" width="45" style="border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
        <div class="d-flex flex-column">
            <span class="fw-bold" style="font-size: 1.2rem; line-height: 1; color: #f8fafc; letter-spacing: 0.5px;">Sikadu</span>
            <small style="font-size: 9px; line-height: 1.2; color: rgba(255,255,255,0.6); margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px;">Sistem Informasi Akademik<br>Nurul Iman</small>
        </div>
    </div>

<?php if ($role === 'admin'): ?>

    <a href="<?= base_url('admin/dashboard') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'dashboard') ? 'active' : '' ?>">
       <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <!-- MASTER DATA -->
    <a class="dropdown-btn" onclick="toggleMenu('menuUser')">
        <span><i class="bi bi-people-fill"></i> Manajemen Pengguna</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuUser">
        <a href="<?= base_url('admin/data_admin') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'data_admin') ? 'active' : '' ?>"><i class="bi bi-person-workspace"></i> Admin</a>
        <a href="<?= base_url('admin/data_pengawas') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'data_pengawas') ? 'active' : '' ?>"><i class="bi bi-eye"></i> Pengawas</a>
        <a href="<?= base_url('admin/pustakawan') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'pustakawan') ? 'active' : '' ?>"><i class="bi bi-person-video2"></i> Pustakawan</a>
        <a href="<?= base_url('admin/pendidikan') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'pendidikan') ? 'active' : '' ?>"><i class="bi bi-briefcase-fill"></i> Pendidikan</a>
        <a href="<?= base_url('admin/gurubk') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'gurubk') ? 'active' : '' ?>"><i class="bi bi-person-lines-fill"></i> Guru BK</a>
        <a href="<?= base_url('admin/guru') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'guru') ? 'active' : '' ?>"><i class="bi bi-person-badge-fill"></i> Guru</a>
        <a href="<?= base_url('admin/siswa') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'siswa') ? 'active' : '' ?>"><i class="bi bi-mortarboard-fill"></i> Siswa</a>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuElearningAdmin')">
        <span><i class="bi bi-mortarboard-fill"></i> Master Akademik</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuElearningAdmin">
        <a href="<?= base_url('admin/tahunajaran') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'tahunajaran') ? 'active' : '' ?>">
            <i class="bi bi-calendar3"></i> Tahun Ajaran
        </a>
        <a href="<?= base_url('admin/program') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'program') ? 'active' : '' ?>">
            <i class="bi bi-tags-fill"></i> Master Program
        </a>
        <a href="<?= base_url('admin/kelas') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'kelas') ? 'active' : '' ?>">
            <i class="bi bi-building"></i> Manajemen Kelas
        </a>
        <a href="<?= base_url('admin/pengaturan_rapor') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'pengaturan_rapor') ? 'active' : '' ?>">
            <i class="bi bi-gear-fill"></i> Pengaturan Rapor
        </a>
        <a href="<?= base_url('admin/ujian_khusus') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'ujian_khusus' && !$seg3) ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Master Ujian Khusus
        </a>
        <a href="<?= base_url('admin/ujian_khusus/jadwal') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'ujian_khusus' && $seg3 === 'jadwal') ? 'active' : '' ?>">
            <i class="bi bi-calendar-event"></i> Plotting Ujian
        </a>
        <a href="<?= base_url('admin/arsip_rapor') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'arsip_rapor') ? 'active' : '' ?>">
            <i class="bi bi-archive-fill"></i> Arsip Rapor
        </a>
    </div>

    <!-- MASTER NIHAI (DROPDOWN) -->
    <a class="dropdown-btn" onclick="toggleMenu('menuNihaiAdmin')">
        <span><i class="bi bi-award-fill"></i> Master Nihai</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuNihaiAdmin">
        <a href="<?= base_url('admin/nihai') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && (!$seg3 || $seg3 === '')) ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i> 1. Imtihan Nihai
        </a>
        <a href="<?= base_url('admin/nihai/ujian') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && $seg3 === 'ujian') ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark"></i> 2. Daftar Mata Ujian
        </a>
        <a href="<?= base_url('admin/nihai/peserta') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && $seg3 === 'peserta') ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> 3. Ploting Peserta
        </a>
        <a href="<?= base_url('admin/nihai/predikat') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && $seg3 === 'predikat') ? 'active' : '' ?>">
            <i class="bi bi-sliders"></i> 4. Predikat Kelulusan
        </a>
        <a href="<?= base_url('admin/nihai/rekap') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && in_array($seg3, ['rekap', 'cetak_transkrip_arab', 'cetak_transkrip_id', 'cetak_skl'])) ? 'active' : '' ?>">
            <i class="bi bi-printer-fill"></i> 5. Rekap dan Cetak
        </a>
        <a href="<?= base_url('admin/nihai/pengaturan') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && $seg3 === 'pengaturan') ? 'active' : '' ?>">
            <i class="bi bi-gear-wide-connected"></i> 6. Pengaturan Dokumen
        </a>
    </div>

    <!-- MASTER PELAJARAN -->
    <a class="dropdown-btn" onclick="toggleMenu('menuMasterPelajaran')">
        <span><i class="bi bi-journal-text"></i> Master Pelajaran</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuMasterPelajaran">
        <a href="<?= base_url('admin/bidangilmu') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'bidangilmu') ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Bidang Ilmu
        </a>
        <a href="<?= base_url('admin/mapel') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'mapel') ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark"></i> Mata Pelajaran
        </a>
        <a href="<?= base_url('admin/jadwal') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'jadwal') ? 'active' : '' ?>">
            <i class="bi bi-calendar-range"></i> Jadwal Mengajar
        </a>
        <a href="<?= base_url('admin/penugasanujian') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'penugasanujian') ? 'active' : '' ?>">
            <i class="bi bi-person-lines-fill"></i> Penugasan Ujian
        </a>
    </div>

    <!-- MASTER HAFALAN -->
    <a class="dropdown-btn" onclick="toggleMenu('menuMasterHafalan')">
        <span><i class="bi bi-journal-album"></i> Master Hafalan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuMasterHafalan">
        <a href="<?= base_url('admin/master_hafalan/jenis') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'master_hafalan' && $seg3 === 'jenis') ? 'active' : '' ?>">
            <i class="bi bi-tags-fill"></i> Jenis Hafalan
        </a>
        <a href="<?= base_url('admin/master_hafalan/bagian') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'master_hafalan' && $seg3 === 'bagian') ? 'active' : '' ?>">
            <i class="bi bi-list-ol"></i> Pengaturan Hafalan
        </a>
    </div>

    <!-- E-LIB / PERPUSTAKAAN -->
    <a class="dropdown-btn" onclick="toggleMenu('menuPerpustakaanAdmin')">
        <span><i class="bi bi-book-half"></i> Master E-Lib</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuPerpustakaanAdmin">
        <a href="<?= base_url('admin/buku') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'buku') ? 'active' : '' ?>"><i class="bi bi-journal-bookmark-fill"></i> Data Buku</a>
        <a href="<?= base_url('admin/ebook') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'ebook') ? 'active' : '' ?>"><i class="bi bi-journal-richtext"></i> E-Buku</a>
        <a href="<?= base_url('admin/pdf') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'pdf') ? 'active' : '' ?>"><i class="bi bi-file-earmark-pdf-fill"></i> Data PDF</a>
        <a href="<?= base_url('admin/peminjaman') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'peminjaman' && !$seg3) ? 'active' : '' ?>"><i class="bi bi-arrow-left-right-circle"></i> Peminjaman Aktif</a>
        <a href="<?= base_url('admin/peminjaman/history') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'peminjaman' && $seg3 === 'history') ? 'active' : '' ?>"><i class="bi bi-clock-history"></i> Histori Pinjam</a>
        <a href="<?= base_url('admin/aturanpeminjaman') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'aturanpeminjaman') ? 'active' : '' ?>"><i class="bi bi-gear"></i> Aturan Peminjaman</a>
    </div>

    <!-- PRESENSI & KEDISIPLINAN -->
    <a class="dropdown-btn" onclick="toggleMenu('menuPresensi')">
        <span><i class="bi bi-calendar-check-fill"></i> Log Presensi</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuPresensi">
        <a href="<?= base_url('admin/presensi') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'presensi') ? 'active' : '' ?>"><i class="bi bi-person-badge-fill"></i> Kehadiran Guru</a>
        <a href="<?= base_url('admin/presensi_siswa') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'presensi_siswa') ? 'active' : '' ?>"><i class="bi bi-mortarboard-fill"></i> Kehadiran Siswa</a>
        <a href="<?= base_url('admin/presensi_pelajaran') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'presensi_pelajaran') ? 'active' : '' ?>"><i class="bi bi-journal-text"></i> Absensi Pelajaran</a>
    </div>


    <!-- PENGATURAN -->
    <a class="dropdown-btn" onclick="toggleMenu('menuSettings')">
        <span><i class="bi bi-gear-fill"></i> Pengaturan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuSettings">
        <a href="<?= base_url('admin/landing_settings') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'landing_settings') ? 'active' : '' ?>">
            <i class="bi bi-window-desktop"></i> Tampilan Beranda
        </a>
        <a href="<?= base_url('admin/pengaturan_api') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'pengaturan_api') ? 'active' : '' ?>">
            <i class="bi bi-link-45deg"></i> Integrasi API Bayaran
        </a>
        <a href="<?= base_url('admin/backup') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'backup') ? 'active' : '' ?>">
            <i class="bi bi-database-down"></i> Backup Data
        </a>
    </div>

<?php elseif ($role === 'guru'): ?>

    <a href="<?= base_url('guru/dashboard') ?>"
       class="<?= ($seg1 === 'guru' && $seg2 === 'dashboard') ? 'active' : '' ?>">
       <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a class="dropdown-btn" onclick="toggleMenu('menuPerpusGuru')">
        <span><i class="bi bi-book-half"></i> Perpustakaan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuPerpusGuru">
        <a href="<?= base_url('guru/ebook') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'ebook') ? 'active' : '' ?>">
            <i class="bi bi-journal-richtext"></i> E-Buku
        </a>
        <a href="<?= base_url('guru/pdf') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'pdf') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-pdf-fill"></i> PDF
        </a>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuElearningGuru')">
        <span><i class="bi bi-laptop"></i> E-Learning</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuElearningGuru">
        <a href="<?= base_url('guru/absensi') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'absensi' && !$seg3) ? 'active' : '' ?>">
            <i class="bi bi-person-check"></i> Absensi Kelas
        </a>
        <a href="<?= base_url('guru/absensi/rekap') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'absensi' && $seg3 === 'rekap') ? 'active' : '' ?>">
            <i class="bi bi-journal-check"></i> Rekap Absen
        </a>
        <a href="<?= base_url('guru/nilai') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'nilai') ? 'active' : '' ?>">
            <i class="bi bi-journal-check"></i> Penilaian Siswa
        </a>
        <a href="<?= base_url('guru/ujian_khusus') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'ujian_khusus') ? 'active' : '' ?>">
            <i class="bi bi-pencil-square"></i> Penilaian Ujian Khusus
        </a>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuCBTGuru')">
        <span><i class="bi bi-laptop"></i> CBT</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuCBTGuru">
        <a href="<?= base_url('guru/materi') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'materi') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text"></i> Materi
        </a>
        <a href="<?= base_url('guru/tugas') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'tugas') ? 'active' : '' ?>">
            <i class="bi bi-pencil-square"></i> Tugas
        </a>
        <a href="<?= base_url('guru/ujian') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'ujian') ? 'active' : '' ?>">
            <i class="bi bi-card-checklist"></i> Ujian Online
        </a>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuHafalanGuru')">
        <span><i class="bi bi-book-half"></i> Setor Hafalan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuHafalanGuru">
        <a href="<?= base_url('guru/hafalan') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'hafalan' && !isset($_GET['program'])) ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Semua Program
        </a>
        <?php
        $db = \Config\Database::connect();
        $programs = $db->table('tb_program')->orderBy('nama_program', 'ASC')->get()->getResultArray();
        foreach ($programs as $p):
        ?>
        <a href="<?= base_url('guru/hafalan?program=' . $p['id']) ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'hafalan' && isset($_GET['program']) && $_GET['program'] == $p['id']) ? 'active' : '' ?>">
            <i class="bi bi-bookmark-check"></i> <?= esc($p['nama_program']) ?>
        </a>
        <?php endforeach; ?>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuKedisiplinanGuru')">
        <span><i class="bi bi-award-fill"></i> Kedisiplinan & Prestasi</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuKedisiplinanGuru">
        <a href="<?= base_url('guru/pelanggaran') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'pelanggaran') ? 'active' : '' ?>">
            <i class="bi bi-exclamation-triangle"></i> Lapor Pelanggaran
        </a>
        <a href="<?= base_url('guru/penghargaan/input') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'penghargaan') ? 'active' : '' ?>">
            <i class="bi bi-trophy"></i> Tambah Prestasi
        </a>
    </div>

    <a href="<?= base_url('guru/raport') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'raport') ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-medical"></i> E-Raport
    </a>

    <a href="<?= base_url('guru/nihai') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'nihai') ? 'active' : '' ?>">
        <i class="bi bi-award-fill"></i> Ujian Nihai
    </a>

    <!-- MENU DISPENSASI (GURU) -->
    <a class="dropdown-btn" onclick="toggleMenu('menuDispensasiGuru')">
        <span><i class="bi bi-file-medical"></i> Menu Dispensasi</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuDispensasiGuru">
        <a href="<?= base_url('gurubk/status_siswa') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'status_siswa') ? 'active' : '' ?>">
            <i class="bi bi-toggle-on"></i> Status Izin/Sakit/Pulang
        </a>
        <a href="<?= base_url('gurubk/absensi-agenda/dispensasi') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'absensi-agenda' && $seg3 === 'dispensasi') ? 'active' : '' ?>">
            <i class="bi bi-bandaid"></i> Dispensasi (Haid)
        </a>
    </div>

    <a href="<?= base_url('guru/settings') ?>" class="<?= ($seg1 === 'guru' && $seg2 === 'settings') ? 'active' : '' ?>">
        <i class="bi bi-gear-fill"></i> Settings
    </a>

<?php elseif ($role === 'siswa'): ?>

    <a href="<?= base_url('siswa/dashboard') ?>"
       class="<?= ($seg1 === 'siswa' && $seg2 === 'dashboard') ? 'active' : '' ?>">
       <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="<?= base_url('siswa/pembayaran') ?>"
       class="<?= ($seg1 === 'siswa' && $seg2 === 'pembayaran') ? 'active' : '' ?>">
       <i class="bi bi-credit-card-2-front"></i> Pembayaran SPP
    </a>

    <a href="<?= base_url('siswa/uang_saku') ?>"
       class="<?= ($seg1 === 'siswa' && $seg2 === 'uang_saku') ? 'active' : '' ?>">
       <i class="bi bi-wallet2"></i> Uang Saku & Saldo
    </a>

    <a href="<?= base_url('siswa/kedisiplinan') ?>"
       class="<?= ($seg1 === 'siswa' && $seg2 === 'kedisiplinan') ? 'active' : '' ?>">
       <i class="bi bi-shield-check"></i> Kedisiplinan
    </a>

    <a href="<?= base_url('siswa/histori_kedisiplinan') ?>"
       class="<?= ($seg1 === 'siswa' && $seg2 === 'histori_kedisiplinan') ? 'active' : '' ?>">
       <i class="bi bi-clock-history"></i> Histori Lintas Tahun
    </a>

    <a class="dropdown-btn" onclick="toggleMenu('menuKonselingSiswa')">
        <span><i class="bi bi-chat-heart"></i> Konseling</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuKonselingSiswa">
        <a href="<?= base_url('siswa/hexaco') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'hexaco') ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i> Profil Karakter
        </a>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuPerpusSiswa')">
        <span><i class="bi bi-book-half"></i> Perpustakaan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuPerpusSiswa">
        <a href="<?= base_url('siswa/ebook') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'ebook') ? 'active' : '' ?>">
            <i class="bi bi-journal-richtext"></i> E-Buku
        </a>
        <a href="<?= base_url('siswa/pdf') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'pdf') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-pdf-fill"></i> PDF
        </a>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuElearningSiswa')">
        <span><i class="bi bi-laptop"></i> E-Learning</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuElearningSiswa">
        <a href="<?= base_url('siswa/kehadiran') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'kehadiran') ? 'active' : '' ?>">
            <i class="bi bi-person-check"></i> Rekap Kehadiran
        </a>
        <?php
        // Cek apakah program siswa memiliki target hafalan
        $hasHafalan = false;
        if ($role === 'siswa' && session()->has('id')) {
            $db = \Config\Database::connect();
            $s = $db->table('tb_siswa')->select('id_program')->where('id', session()->get('id'))->get()->getRow();
            if ($s && $s->id_program) {
                $cek = $db->table('tb_program_hafalan')->where('id_program', $s->id_program)->countAllResults();
                if ($cek > 0) {
                    $hasHafalan = true;
                }
            }
        }
        if ($hasHafalan):
        ?>
        <a href="<?= base_url('siswa/hafalan') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'hafalan') ? 'active' : '' ?>">
            <i class="bi bi-book-half"></i> Progress Hafalan
        </a>
        <?php endif; ?>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuCBTSiswa')">
        <span><i class="bi bi-laptop"></i> CBT</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuCBTSiswa">
        <a href="<?= base_url('siswa/materi') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'materi') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-text"></i> Materi
        </a>
        <a href="<?= base_url('siswa/tugas') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'tugas') ? 'active' : '' ?>">
            <i class="bi bi-pencil-square"></i> Tugas
        </a>
        <a href="<?= base_url('siswa/ujian') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'ujian') ? 'active' : '' ?>">
            <i class="bi bi-card-checklist"></i> Ujian Online
        </a>
    </div>

    <a class="dropdown-btn" onclick="toggleMenu('menuRaportSiswa')">
        <span><i class="bi bi-award"></i> Raport</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuRaportSiswa">
        <a href="<?= base_url('siswa/rapor') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'rapor' && !$seg3) ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-medical"></i> Rapor Digital
        </a>
        <a href="<?= base_url('siswa/rapor/history') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'rapor' && $seg3 === 'history') ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Riwayat Rapor
        </a>
    </div>

    <a href="<?= base_url('siswa/nihai') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'nihai') ? 'active' : '' ?>">
        <i class="bi bi-award-fill"></i> Transkrip Nihai
    </a>

    <!-- MENU PENGATURAN SISWA -->
    <a class="dropdown-btn" onclick="toggleMenu('menuPengaturanSiswa')">
        <span><i class="bi bi-gear-fill"></i> Pengaturan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuPengaturanSiswa">
        <a href="<?= base_url('siswa/pengaturan/password') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'pengaturan' && $seg3 === 'password') ? 'active' : '' ?>">
            <i class="bi bi-key-fill"></i> Password
        </a>
        <a href="<?= base_url('siswa/pengaturan/profil') ?>" class="<?= ($seg1 === 'siswa' && $seg2 === 'pengaturan' && $seg3 === 'profil') ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i> Data Santri
        </a>
    </div>

<?php elseif ($role === 'pustakawan'): ?>

    <a href="<?= base_url('pustakawan/dashboard') ?>"
       class="<?= ($seg1 === 'pustakawan' && $seg2 === 'dashboard') ? 'active' : '' ?>">
       <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a class="dropdown-btn" onclick="toggleMenu('menuPustakawanLib')">
        <span><i class="bi bi-book-fill"></i> Data E-Lib</span>
        <i class="bi bi-chevron-down"></i>
    </a>

    <div class="submenu" id="menuPustakawanLib">
        <a href="<?= base_url('admin/buku') ?>" class="<?= (in_array($seg1, ['admin','pustakawan']) && $seg2 === 'buku') ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark-fill"></i> Buku
        </a>
        <a href="<?= base_url('admin/ebook') ?>" class="<?= (in_array($seg1, ['admin','pustakawan']) && $seg2 === 'ebook') ? 'active' : '' ?>">
            <i class="bi bi-journal-richtext"></i> E-Buku
        </a>
        <a href="<?= base_url('admin/pdf') ?>" class="<?= (in_array($seg1, ['admin','pustakawan']) && $seg2 === 'pdf') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-pdf-fill"></i> PDF
        </a>
        <a href="<?= base_url('admin/peminjaman') ?>"
           class="<?= (in_array($seg1, ['admin','pustakawan']) && $seg2 === 'peminjaman' && !$seg3) ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right-circle text-warning"></i> Peminjaman Aktif
        </a>
        <a href="<?= base_url('admin/peminjaman/history') ?>"
           class="<?= (in_array($seg1, ['admin','pustakawan']) && $seg2 === 'peminjaman' && $seg3 === 'history') ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Histori Pinjam
        </a>
        <a href="<?= base_url('admin/aturanpeminjaman') ?>"
           class="<?= (in_array($seg1, ['admin','pustakawan']) && $seg2 === 'aturanpeminjaman') ? 'active' : '' ?>">
            <i class="bi bi-gear"></i> Aturan Peminjaman
        </a>
    </div>

    <a href="<?= base_url('pustakawan/mading') ?>"
       class="<?= ($seg1 === 'pustakawan' && $seg2 === 'mading') ? 'active' : '' ?>">
        <i class="bi bi-megaphone-fill"></i> E-Mading
    </a>

<?php elseif ($role === 'pendidikan'): ?>

    <a href="<?= base_url('pendidikan/dashboard') ?>" class="<?= ($seg1 === 'pendidikan' && $seg2 === 'dashboard') ? 'active' : '' ?>">
       <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    
    <a class="dropdown-btn" onclick="toggleMenu('menuElearningPendidikan')">
        <span><i class="bi bi-mortarboard-fill"></i> Master Akademik</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuElearningPendidikan">
        <a href="<?= base_url('admin/tahunajaran') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'tahunajaran') ? 'active' : '' ?>">
            <i class="bi bi-calendar3"></i> Tahun Ajaran
        </a>
        <a href="<?= base_url('pendidikan/program') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'program') ? 'active' : '' ?>">
            <i class="bi bi-tags-fill"></i> Master Program
        </a>
        <a href="<?= base_url('admin/kelas') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'kelas') ? 'active' : '' ?>">
            <i class="bi bi-building"></i> Manajemen Kelas
        </a>
        <a href="<?= base_url('admin/pengaturan_rapor') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'pengaturan_rapor') ? 'active' : '' ?>">
            <i class="bi bi-gear-fill"></i> Pengaturan Rapor
        </a>
        <a href="<?= base_url('admin/ujian_khusus') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'ujian_khusus' && !$seg3) ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Master Ujian Khusus
        </a>
        <a href="<?= base_url('admin/ujian_khusus/jadwal') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'ujian_khusus' && $seg3 === 'jadwal') ? 'active' : '' ?>">
            <i class="bi bi-calendar-event"></i> Plotting Ujian
        </a>
        <a href="<?= base_url('admin/arsip_rapor') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'arsip_rapor') ? 'active' : '' ?>">
            <i class="bi bi-archive-fill"></i> Arsip Rapor
        </a>
    </div>

    <!-- MASTER NIHAI (PENDIDIKAN) -->
    <a class="dropdown-btn" onclick="toggleMenu('menuNihaiPend')">
        <span><i class="bi bi-award-fill"></i> Master Nihai</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuNihaiPend">
        <a href="<?= base_url('admin/nihai') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && (!$seg3 || $seg3 === '')) ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i> 1. Imtihan Nihai
        </a>
        <a href="<?= base_url('admin/nihai/ujian') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && $seg3 === 'ujian') ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark"></i> 2. Daftar Mata Ujian
        </a>
        <a href="<?= base_url('admin/nihai/peserta') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && $seg3 === 'peserta') ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> 3. Ploting Peserta
        </a>
        <a href="<?= base_url('admin/nihai/predikat') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && $seg3 === 'predikat') ? 'active' : '' ?>">
            <i class="bi bi-sliders"></i> 4. Predikat Kelulusan
        </a>
        <a href="<?= base_url('admin/nihai/rekap') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && in_array($seg3, ['rekap', 'cetak_transkrip_arab', 'cetak_transkrip_id', 'cetak_skl'])) ? 'active' : '' ?>">
            <i class="bi bi-printer-fill"></i> 5. Rekap dan Cetak
        </a>
        <a href="<?= base_url('admin/nihai/pengaturan') ?>" class="<?= ($seg1 === 'admin' && $seg2 === 'nihai' && $seg3 === 'pengaturan') ? 'active' : '' ?>">
            <i class="bi bi-gear-wide-connected"></i> 6. Pengaturan Dokumen
        </a>
    </div>

    <!-- MASTER HAFALAN (PENDIDIKAN) -->
    <a class="dropdown-btn" onclick="toggleMenu('menuMasterHafalanPend')">
        <span><i class="bi bi-journal-album"></i> Master Hafalan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuMasterHafalanPend">
        <a href="<?= base_url('admin/master_hafalan/jenis') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'master_hafalan' && $seg3 === 'jenis') ? 'active' : '' ?>">
            <i class="bi bi-tags-fill"></i> Jenis Hafalan
        </a>
        <a href="<?= base_url('admin/master_hafalan/bagian') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'master_hafalan' && $seg3 === 'bagian') ? 'active' : '' ?>">
            <i class="bi bi-list-ol"></i> Pengaturan Hafalan
        </a>
    </div>

    <!-- MASTER PELAJARAN (PENDIDIKAN) -->
    <a class="dropdown-btn" onclick="toggleMenu('menuMasterPelajaranPend')">
        <span><i class="bi bi-journal-text"></i> Master Pelajaran</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuMasterPelajaranPend">
        <a href="<?= base_url('admin/bidangilmu') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'bidangilmu') ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Bidang Ilmu
        </a>
        <a href="<?= base_url('admin/mapel') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'mapel') ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark"></i> Mata Pelajaran
        </a>
        <a href="<?= base_url('admin/jadwal') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'jadwal') ? 'active' : '' ?>">
            <i class="bi bi-calendar-range"></i> Jadwal Mengajar
        </a>
        <a href="<?= base_url('admin/penugasanujian') ?>" class="<?= (in_array($seg1, ['admin', 'pendidikan']) && $seg2 === 'penugasanujian') ? 'active' : '' ?>">
            <i class="bi bi-person-lines-fill"></i> Penugasan Ujian
        </a>
    </div>

    <a href="<?= base_url('pendidikan/naik_kelas') ?>" class="<?= ($seg1 === 'pendidikan' && $seg2 === 'naik_kelas') ? 'active' : '' ?>">
       <i class="bi bi-arrow-up-circle-fill"></i> Naik Kelas
    </a>

    <!-- E-RAPORT (PENDIDIKAN) -->
    <a class="dropdown-btn" onclick="toggleMenu('menuERaportPend')">
        <span><i class="bi bi-journal-text"></i> E-Raport</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuERaportPend">
        <a href="<?= base_url('pendidikan/raport') ?>" class="<?= ($seg1 === 'pendidikan' && $seg2 === 'raport') ? 'active' : '' ?>">
            <i class="bi bi-file-earmark-bar-graph"></i> Raport Siswa
        </a>
        <a href="<?= base_url('pendidikan/histori_raport') ?>" class="<?= ($seg1 === 'pendidikan' && $seg2 === 'histori_raport') ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Histori Raport
        </a>
    </div>

<?php elseif ($role === 'gurubk'): ?>

    <a href="<?= base_url('gurubk/dashboard') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'dashboard') ? 'active' : '' ?>">
       <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <!-- DAFTAR SISWA -->
    <a href="<?= base_url('gurubk/siswa') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'siswa') ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Daftar Siswa
    </a>

    <!-- DATA PRESENSI -->
    <a href="<?= base_url('gurubk/presensi') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'presensi') ? 'active' : '' ?>">
        <i class="bi bi-card-checklist"></i> Data Presensi
    </a>

    <!-- MENU KEDISIPLINAN -->
    <a class="dropdown-btn" onclick="toggleMenu('menuKedisiplinanBK')">
        <span><i class="bi bi-shield-check"></i> Master Kedisiplinan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuKedisiplinanBK">
        <a href="<?= base_url('gurubk/pelanggaran/kategori') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'pelanggaran' && $seg3 === 'kategori') ? 'active' : '' ?>">
            <i class="bi bi-list-stars"></i> Master Pelanggaran
        </a>
        <a href="<?= base_url('gurubk/penghargaan/kategori') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'penghargaan' && $seg3 === 'kategori') ? 'active' : '' ?>">
            <i class="bi bi-award"></i> Master Penghargaan
        </a>
        <a href="<?= base_url('gurubk/pelanggaran') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'pelanggaran' && !$seg3) ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Riwayat Pelanggaran
        </a>
        <a href="<?= base_url('gurubk/penghargaan') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'penghargaan' && !$seg3) ? 'active' : '' ?>">
            <i class="bi bi-trophy"></i> Riwayat Penghargaan
        </a>
        <a href="<?= base_url('gurubk/histori_kedisiplinan') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'histori_kedisiplinan') ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Histori Lintas Tahun
        </a>
    </div>

    <!-- MENU LAPORAN -->
    <a class="dropdown-btn" onclick="toggleMenu('menuLaporanBK')">
        <span><i class="bi bi-exclamation-square"></i> Laporan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuLaporanBK">
        <a href="<?= base_url('gurubk/pelanggaran/input') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'pelanggaran' && $seg3 === 'input') ? 'active' : '' ?>">
            <i class="bi bi-exclamation-triangle"></i> Lapor Pelanggaran
        </a>
        <a href="<?= base_url('gurubk/penghargaan/input') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'penghargaan' && $seg3 === 'input') ? 'active' : '' ?>">
            <i class="bi bi-award"></i> Input Penghargaan
        </a>
    </div>

    <!-- MENU KEGIATAN -->
    <a class="dropdown-btn" onclick="toggleMenu('menuKegiatanBK')">
        <span><i class="bi bi-calendar-event"></i> Kegiatan</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuKegiatanBK">
        <a href="<?= base_url('gurubk/agenda') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'agenda') ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i> Jadwal Sholat Wajib
        </a>
        <a href="<?= base_url('gurubk/agenda_kegiatan') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'agenda_kegiatan') ? 'active' : '' ?>">
            <i class="bi bi-calendar-event"></i> Jadwal Agenda Kegiatan
        </a>

        <a href="<?= base_url('gurubk/settings') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'settings') ? 'active' : '' ?>">
           <i class="bi bi-sliders"></i> Pengaturan Sistem
        </a>
    </div>

    <!-- MENU REKAP -->
    <a class="dropdown-btn" onclick="toggleMenu('menuRekapBK')">
        <span><i class="bi bi-file-earmark-bar-graph"></i> Menu Rekap</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuRekapBK">
        <a href="<?= base_url('gurubk/rekap_presensi') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'rekap_presensi') ? 'active' : '' ?>">
            <i class="bi bi-journal-check"></i> Rekap Absen
        </a>
        <a href="<?= base_url('gurubk/absensi-agenda/rekap-sholat') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'absensi-agenda' && $seg3 === 'rekap-sholat') ? 'active' : '' ?>">
            <i class="bi bi-card-checklist"></i> Rekap Absen Sholat
        </a>
        <a href="<?= base_url('gurubk/absensi-agenda/rekap-kegiatan') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'absensi-agenda' && $seg3 === 'rekap-kegiatan') ? 'active' : '' ?>">
            <i class="bi bi-card-list"></i> Rekap Absen Kegiatan
        </a>
        <a href="<?= base_url('gurubk/pelanggaran/rekap') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'pelanggaran' && $seg3 === 'rekap') ? 'active' : '' ?>">
            <i class="bi bi-shield-check"></i> Rekap Kedisiplinan
        </a>
    </div>

    <!-- MENU DISPENSASI -->
    <a class="dropdown-btn" onclick="toggleMenu('menuDispensasiBK')">
        <span><i class="bi bi-file-medical"></i> Menu Dispensasi</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuDispensasiBK">
        <a href="<?= base_url('gurubk/status_siswa') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'status_siswa') ? 'active' : '' ?>">
            <i class="bi bi-toggle-on"></i> Status Izin/Sakit
        </a>
        <a href="<?= base_url('gurubk/absensi-agenda/dispensasi') ?>" class="<?= ($seg1 === 'gurubk' && $seg2 === 'absensi-agenda' && $seg3 === 'dispensasi') ? 'active' : '' ?>">
            <i class="bi bi-bandaid"></i> Dispensasi (Haid)
        </a>
    </div>

<?php elseif ($role === 'pengawas'): ?>

    <a href="<?= base_url('pengawas/dashboard') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'dashboard') ? 'active' : '' ?>">
       <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <!-- DROPDOWN KEGIATAN GURU -->
    <a class="dropdown-btn" onclick="toggleMenu('menuKegiatanGuruPengawas')">
        <span><i class="bi bi-calendar2-week"></i> Kegiatan Guru</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuKegiatanGuruPengawas">
        <a href="<?= base_url('pengawas/kegiatan') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'kegiatan') ? 'active' : '' ?>">
           <i class="bi bi-calendar-event"></i> Master Kegiatan
        </a>
        <a href="<?= base_url('pengawas/absensi') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'absensi') ? 'active' : '' ?>">
           <i class="bi bi-card-checklist"></i> Input Absensi
        </a>
        <a href="<?= base_url('pengawas/rekap') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'rekap') ? 'active' : '' ?>">
           <i class="bi bi-bar-chart-fill"></i> Rekap Kehadiran
        </a>
    </div>

    <!-- DROPDOWN KEDISIPLINAN SISWA (READ-ONLY) -->
    <a class="dropdown-btn" onclick="toggleMenu('menuKedisiplinanPengawas')">
        <span><i class="bi bi-shield-check"></i> Kedisiplinan Siswa</span>
        <i class="bi bi-chevron-down"></i>
    </a>
    <div class="submenu" id="menuKedisiplinanPengawas">
        <a href="<?= base_url('pengawas/kedisiplinan') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'kedisiplinan') ? 'active' : '' ?>">
           <i class="bi bi-award"></i> Poin Semester Aktif
        </a>
        <a href="<?= base_url('pengawas/histori_kedisiplinan') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'histori_kedisiplinan') ? 'active' : '' ?>">
           <i class="bi bi-clock-history"></i> Histori & Rekam Jejak
        </a>
    </div>

    <!-- MENU MANDIRI PRESENSI MENGAJAR GURU -->
    <a href="<?= base_url('pengawas/presensi_mengajar') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'presensi_mengajar') ? 'active' : '' ?>">
       <i class="bi bi-journal-check"></i> Presensi Mengajar
    </a>

    <!-- MENU MANDIRI EVALUASI KKM BIDANG ILMU & MAPEL -->
    <a href="<?= base_url('pengawas/evaluasi_kkm') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'evaluasi_kkm') ? 'active' : '' ?>">
       <i class="bi bi-bar-chart-steps"></i> Evaluasi KKM Mapel
    </a>

    <!-- MENU MANDIRI EVALUASI HAFALAN SANTRI -->
    <a href="<?= base_url('pengawas/evaluasi_hafalan') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'evaluasi_hafalan') ? 'active' : '' ?>">
       <i class="bi bi-mortarboard-fill"></i> Evaluasi Hafalan
    </a>

    <!-- MENU MONITORING IMTIHAN NIHAI -->
    <a href="<?= base_url('pengawas/nihai') ?>" class="<?= ($seg1 === 'pengawas' && $seg2 === 'nihai') ? 'active' : '' ?>">
       <i class="bi bi-award-fill"></i> Monitoring Nihai
    </a>

<?php endif; ?>
    <div class="bottom-menu">
        <a href="<?= base_url('logout') ?>">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

</div>

<script src="<?= base_url('js/sidebar.js') ?>"></script>
