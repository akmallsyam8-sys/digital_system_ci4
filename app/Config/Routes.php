<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');
$routes->post('set_view_tahun', 'SetTahun::index');

$routes->get('buku', 'PublicPages::buku');
$routes->get('pdf', 'PublicPages::pdf');
$routes->get('presensi', 'PublicPages::presensi');
$routes->post('presensi', 'PublicPages::presensi');
$routes->get('presensi_siswa', 'PublicPages::presensiPilihan');
$routes->get('presensi_siswa/masuk', 'PublicPages::presensiSiswa/masuk');
$routes->post('presensi_siswa/masuk', 'PublicPages::presensiSiswa/masuk');
$routes->get('presensi_siswa/pulang', 'PublicPages::presensiSiswa/pulang');
$routes->post('presensi_siswa/pulang', 'PublicPages::presensiSiswa/pulang');
$routes->get('presensi_sholat', 'PublicPages::presensiSholat');
$routes->get('presensi_kegiatan', 'PublicPages::presensiKegiatan');
$routes->get('mading', 'PublicPages::mading');

$routes->group('admin/peminjaman', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('', 'Peminjaman::index');
    $routes->get('history', 'Peminjaman::history');
    $routes->get('pinjam', 'Peminjaman::pinjam');
    $routes->get('searchBuku', 'Peminjaman::searchBuku');
    $routes->get('searchSiswa', 'Peminjaman::searchSiswa');
    $routes->get('searchSiswaManual', 'Peminjaman::searchSiswaManual');
    $routes->post('prosesPinjam', 'Peminjaman::prosesPinjam');
    $routes->get('kembali/(:num)', 'Peminjaman::kembali/$1');
});

$routes->get('admin/aturanpeminjaman', 'Admin\\AturanPeminjaman::index');
$routes->post('admin/aturanpeminjaman/save', 'Admin\\AturanPeminjaman::save');


$routes->get('api/buku', 'PublicPages::bukuAjax');
$routes->get('api/buku/detail', 'PublicPages::bukuDetail');
$routes->get('api/pdf', 'PublicPages::pdfAjax');

// E-Learning Admin Routes
$routes->get('admin/kelas', 'Admin\\Kelas::index');
$routes->post('admin/kelas/save', 'Admin\\Kelas::save');
$routes->post('admin/kelas/delete', 'Admin\\Kelas::delete');

$routes->get('admin/mapel', 'Admin\\Mapel::index');
$routes->post('admin/mapel/save', 'Admin\\Mapel::save');
$routes->post('admin/mapel/delete', 'Admin\\Mapel::delete');

$routes->get('admin/bidangilmu', 'Admin\\BidangIlmu::index');
$routes->post('admin/bidangilmu/save', 'Admin\\BidangIlmu::save');
$routes->post('admin/bidangilmu/delete', 'Admin\\BidangIlmu::delete');
$routes->get('admin/jadwal', 'Admin\\Jadwal::index');
$routes->post('admin/jadwal/save', 'Admin\\Jadwal::save');
$routes->post('admin/jadwal/delete', 'Admin\\Jadwal::delete');

$routes->get('admin/penugasanujian', 'Admin\\PenugasanUjian::index');
$routes->post('admin/penugasanujian/save', 'Admin\\PenugasanUjian::save');
$routes->post('admin/penugasanujian/delete', 'Admin\\PenugasanUjian::delete');
$routes->get('admin/tahunajaran', 'Admin\\TahunAjaran::index');
$routes->post('admin/tahunajaran/save', 'Admin\\TahunAjaran::save');
$routes->post('admin/tahunajaran/delete', 'Admin\\TahunAjaran::delete');
$routes->post('admin/tahunajaran/set_active', 'Admin\\TahunAjaran::set_active');

$routes->get('admin/program', 'Admin\\Program::index');
$routes->get('admin/program/data', 'Admin\\Program::data');
$routes->post('admin/program/save', 'Admin\\Program::save');
$routes->post('admin/program/delete', 'Admin\\Program::delete');

$routes->get('admin/pengaturan_rapor', 'Admin\PengaturanRapor::index');
$routes->post('admin/pengaturan_rapor/save', 'Admin\PengaturanRapor::save');

$routes->get('admin/arsip_rapor', 'Admin\ArsipRapor::index');
$routes->post('admin/arsip_rapor/proses_arsip/(:num)', 'Admin\ArsipRapor::proses_arsip/$1');

$routes->get('admin/ujian_khusus', 'Admin\\UjianKhusus::index');
$routes->post('admin/ujian_khusus/save_master', 'Admin\\UjianKhusus::save_master');
$routes->post('admin/ujian_khusus/delete_master', 'Admin\\UjianKhusus::delete_master');
$routes->get('admin/ujian_khusus/jadwal', 'Admin\\UjianKhusus::jadwal');
$routes->post('admin/ujian_khusus/save_jadwal', 'Admin\\UjianKhusus::save_jadwal');
$routes->post('admin/ujian_khusus/delete_jadwal', 'Admin\\UjianKhusus::delete_jadwal');

// Modul Imtihan Nihai (Ujian Akhir Kelulusan Santri)
$routes->group('admin/nihai', ['namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('', 'Nihai::index');
    $routes->post('save_periode', 'Nihai::save_periode');
    $routes->post('delete_periode', 'Nihai::delete_periode');
    $routes->get('toggle_status/(:num)', 'Nihai::toggle_status/$1');

    $routes->get('ujian', 'Nihai::ujian');
    $routes->get('ujian/(:num)', 'Nihai::ujian/$1');
    $routes->post('save_ujian', 'Nihai::save_ujian');
    $routes->post('delete_ujian', 'Nihai::delete_ujian');

    $routes->get('pengaturan', 'Nihai::pengaturan');
    $routes->get('pengaturan/(:num)', 'Nihai::pengaturan/$1');
    $routes->post('save_pengaturan', 'Nihai::save_pengaturan');
    $routes->get('predikat', 'Nihai::predikat');
    $routes->get('predikat/(:num)', 'Nihai::predikat/$1');
    $routes->post('save_predikat', 'Nihai::save_predikat');
    $routes->post('delete_predikat', 'Nihai::delete_predikat');

    $routes->get('peserta', 'Nihai::peserta');
    $routes->get('peserta/(:num)', 'Nihai::peserta/$1');
    $routes->post('add_peserta', 'Nihai::add_peserta');
    $routes->post('delete_peserta', 'Nihai::delete_peserta');

    $routes->get('rekap', 'Nihai::rekap');
    $routes->get('rekap/(:num)', 'Nihai::rekap/$1');
    $routes->get('cetak_rekap', 'Nihai::cetak_rekap');
    $routes->get('cetak_rekap/(:num)', 'Nihai::cetak_rekap/$1');
    $routes->get('cetak_skl/(:num)', 'Nihai::cetak_skl/$1');
    $routes->get('cetak_transkrip_arab/(:num)', 'Nihai::cetak_transkrip_arab/$1');
    $routes->get('cetak_transkrip_id/(:num)', 'Nihai::cetak_transkrip_id/$1');
    $routes->get('export_transkrip_word/(:num)', 'Nihai::export_transkrip_word/$1');
    $routes->get('export_excel', 'Nihai::export_excel');
    $routes->get('export_excel/(:num)', 'Nihai::export_excel/$1');
});

$routes->get('admin/dashboard', 'Admin\\Dashboard::index');
$routes->get('admin/dashboard/stats', 'Admin\\Dashboard::stats');

$routes->get('admin/data_admin', 'Admin\\DataAdmin::index');
$routes->get('admin/data_admin/data', 'Admin\\DataAdmin::data');
$routes->post('admin/data_admin/save', 'Admin\\DataAdmin::save');
$routes->post('admin/data_admin/delete', 'Admin\\DataAdmin::delete');

$routes->get('admin/data_pengawas', 'Admin\\DataPengawas::index');
$routes->get('admin/data_pengawas/data', 'Admin\\DataPengawas::data');
$routes->post('admin/data_pengawas/save', 'Admin\\DataPengawas::save');
$routes->post('admin/data_pengawas/delete', 'Admin\\DataPengawas::delete');

$routes->get('admin/pustakawan', 'Admin\\Pustakawan::index');
$routes->get('admin/pustakawan/data', 'Admin\\Pustakawan::data');
$routes->post('admin/pustakawan/save', 'Admin\\Pustakawan::save');
$routes->post('admin/pustakawan/delete', 'Admin\\Pustakawan::delete');

$routes->get('admin/pendidikan', 'Admin\\Pendidikan::index');
$routes->get('admin/pendidikan/data', 'Admin\\Pendidikan::data');
$routes->post('admin/pendidikan/save', 'Admin\\Pendidikan::save');
$routes->post('admin/pendidikan/delete', 'Admin\\Pendidikan::delete');

$routes->get('pendidikan/dashboard', 'Pendidikan\\Dashboard::index');
$routes->get('pendidikan/program', 'Admin\\Program::index'); // Share view
$routes->get('pendidikan/program/data', 'Admin\\Program::data');

$routes->get('pendidikan/naik_kelas', 'Pendidikan\\NaikKelas::index');
$routes->get('pendidikan/naik_kelas/data', 'Pendidikan\\NaikKelas::data');
$routes->post('pendidikan/naik_kelas/proses', 'Pendidikan\\NaikKelas::proses');

$routes->get('admin/gurubk', 'Admin\\GuruBK::index');
$routes->get('admin/gurubk/data', 'Admin\\GuruBK::data');
$routes->post('admin/gurubk/save', 'Admin\\GuruBK::save');
$routes->post('admin/gurubk/delete', 'Admin\\GuruBK::delete');
$routes->get('admin/guru', 'Admin\\Guru::index');
$routes->post('admin/guru/action', 'Admin\\Guru::action');
$routes->get('admin/guru/action', 'Admin\\Guru::action');
$routes->get('admin/guru/ajax', 'Admin\\Guru::ajax');
$routes->get('admin/guru/data', 'Admin\\Guru::data');
$routes->post('admin/guru/save', 'Admin\\Guru::save');
$routes->post('admin/guru/delete', 'Admin\\Guru::delete');

$routes->get('admin/siswa', 'Admin\\Siswa::index');
$routes->post('admin/siswa/action', 'Admin\\Siswa::action');
$routes->get('admin/siswa/action', 'Admin\\Siswa::action');
$routes->get('admin/siswa/ajax', 'Admin\\Siswa::ajax');
$routes->get('admin/siswa/data', 'Admin\\Siswa::data');
$routes->post('admin/siswa/save', 'Admin\\Siswa::save');
$routes->post('admin/siswa/delete', 'Admin\\Siswa::delete');
$routes->post('admin/siswa/import', 'Admin\\Siswa::import');
$routes->get('admin/siswa/download-template', 'Admin\\Siswa::downloadTemplate');

$routes->get('admin/buku', 'Admin\\Buku::index');
$routes->get('admin/buku/data', 'Admin\\Buku::data');
$routes->get('admin/buku/kategori', 'Admin\\Buku::kategori');
$routes->post('admin/buku/kategori/save', 'Admin\\Buku::kategoriSave');
$routes->post('admin/buku/kategori/delete', 'Admin\\Buku::kategoriDelete');
$routes->post('admin/buku/save', 'Admin\\Buku::save');
$routes->post('admin/buku/delete', 'Admin\\Buku::delete');

$routes->get('admin/ebook', 'Admin\\Ebook::index');
$routes->get('admin/ebook/data', 'Admin\\Ebook::data');
$routes->get('admin/ebook/kategori', 'Admin\\Ebook::kategori');
$routes->post('admin/ebook/kategori/save', 'Admin\\Ebook::kategoriSave');
$routes->post('admin/ebook/kategori/delete', 'Admin\\Ebook::kategoriDelete');
$routes->post('admin/ebook/save', 'Admin\\Ebook::save');
$routes->post('admin/ebook/delete', 'Admin\\Ebook::delete');
$routes->get('admin/ebook/preview', 'Admin\\Ebook::preview');

$routes->get('admin/pdf', 'Admin\\Pdf::index');
$routes->get('admin/pdf/data', 'Admin\\Pdf::data');
$routes->get('admin/pdf/kategori', 'Admin\\Pdf::kategori');
$routes->post('admin/pdf/kategori/save', 'Admin\\Pdf::kategoriSave');
$routes->post('admin/pdf/kategori/delete', 'Admin\\Pdf::kategoriDelete');
$routes->post('admin/pdf/save', 'Admin\\Pdf::save');
$routes->post('admin/pdf/delete', 'Admin\\Pdf::delete');
$routes->get('admin/pdf/preview', 'Admin\\Pdf::preview');


$routes->get('admin/presensi', 'Admin\\Presensi::index');
$routes->get('admin/presensi_siswa', 'Admin\\Presensi::siswa');
$routes->get('admin/presensi_pelajaran', 'Admin\\Presensi::pelajaran');
$routes->post('admin/presensi/data', 'Admin\\Presensi::data');

$routes->get('admin/master_hafalan/jenis', 'Admin\\MasterHafalan::jenis');
$routes->get('admin/master_hafalan/bagian', 'Admin\\MasterHafalan::bagian');
$routes->get('admin/master_hafalan/dataJenis', 'Admin\\MasterHafalan::dataJenis');
$routes->post('admin/master_hafalan/saveJenis', 'Admin\\MasterHafalan::saveJenis');
$routes->post('admin/master_hafalan/deleteJenis', 'Admin\\MasterHafalan::deleteJenis');

$routes->get('admin/master_hafalan/dataBagian', 'Admin\\MasterHafalan::dataBagian');
$routes->post('admin/master_hafalan/saveBagian', 'Admin\\MasterHafalan::saveBagian');
$routes->post('admin/master_hafalan/deleteBagian', 'Admin\\MasterHafalan::deleteBagian');

$routes->get('admin/master_hafalan/dataProgramHafalan', 'Admin\\MasterHafalan::dataProgramHafalan');
$routes->post('admin/master_hafalan/saveProgramHafalan', 'Admin\\MasterHafalan::saveProgramHafalan');
$routes->post('admin/master_hafalan/deleteProgramHafalan', 'Admin\\MasterHafalan::deleteProgramHafalan');

$routes->get('admin/landing_settings', 'Admin\\LandingSettings::index');
$routes->post('admin/landing_settings/save', 'Admin\\LandingSettings::save');
$routes->get('admin/pengaturan_api', 'Admin\\PengaturanApi::index');
$routes->post('admin/pengaturan_api/save', 'Admin\\PengaturanApi::save');
$routes->get('admin/backup', 'Admin\\Backup::index');
$routes->get('admin/backup/db', 'Admin\\Backup::db');
$routes->match(['GET', 'POST'], 'admin/backup/siswa', 'Admin\\Backup::siswa');



$routes->get('guru/dashboard', 'Guru\\Dashboard::index');
$routes->get('guru/books', 'Guru\\Books::data');
$routes->get('guru/book-categories', 'Guru\\Books::categories');
$routes->get('guru/ebook', 'Guru\\Ebook::index');
$routes->get('guru/ebook/ajax', 'Guru\\Ebook::ajax');
$routes->post('guru/ebook/action', 'Guru\\Ebook::action');
$routes->get('guru/ebook/action', 'Guru\\Ebook::action');
$routes->get('guru/pdf', 'Guru\\Pdf::index');
$routes->get('guru/pdf/ajax', 'Guru\\Pdf::ajax');
$routes->post('guru/pdf/action', 'Guru\\Pdf::action');
$routes->get('guru/pdf/action', 'Guru\\Pdf::action');
$routes->get('guru/ebook/read', 'Guru\\Ebook::read');
$routes->get('guru/settings', 'Guru\\Settings::index');
$routes->post('guru/settings/save', 'Guru\\Settings::save');

// E-Learning Guru Routes
$routes->get('guru/absensi', 'Guru\\Absensi::index');
$routes->get('guru/absensi/rekap', 'Guru\\Absensi::rekap');
$routes->get('guru/absensi/input/(:any)', 'Guru\\Absensi::input/$1');
$routes->post('guru/absensi/save', 'Guru\\Absensi::save');

$routes->get('guru/materi', 'Guru\\Materi::index');
$routes->post('guru/materi/save', 'Guru\\Materi::save');
$routes->post('guru/materi/delete', 'Guru\\Materi::delete');

$routes->get('guru/tugas', 'Guru\\Tugas::index');
$routes->post('guru/tugas/save', 'Guru\\Tugas::save');
$routes->post('guru/tugas/delete', 'Guru\\Tugas::delete');

$routes->get('guru/ujian', 'Guru\\Ujian::index');
$routes->post('guru/ujian/save', 'Guru\\Ujian::save');
$routes->post('guru/ujian/delete', 'Guru\\Ujian::delete');

$routes->get('guru/nilai', 'Guru\\Nilai::index');
$routes->get('guru/nilai/input/(:num)/(:num)', 'Guru\\Nilai::input/$1/$2');
$routes->post('guru/nilai/save', 'Guru\\Nilai::save');

$routes->get('guru/ujian_khusus', 'Guru\\UjianKhusus::index');
$routes->get('guru/ujian_khusus/input/(:num)', 'Guru\\UjianKhusus::input/$1');
$routes->post('guru/ujian_khusus/save', 'Guru\\UjianKhusus::save');

$routes->get('guru/pelanggaran', 'Guru\\Pelanggaran::index');
$routes->post('guru/pelanggaran/save', 'Guru\\Pelanggaran::save');
$routes->post('guru/pelanggaran/deletePelanggaran', 'Guru\\Pelanggaran::deletePelanggaran');

$routes->get('guru/penghargaan/input', 'Guru\\Penghargaan::input');
$routes->post('guru/penghargaan/save', 'Guru\\Penghargaan::save');
$routes->post('guru/penghargaan/deletePenghargaan', 'Guru\\Penghargaan::deletePenghargaan');

$routes->get('guru/hafalan', 'Guru\\Hafalan::index');
$routes->get('guru/hafalan/data_siswa', 'Guru\\Hafalan::data_siswa');
$routes->get('guru/hafalan/detail/(:num)', 'Guru\\Hafalan::detail/$1');
$routes->post('guru/hafalan/save', 'Guru\\Hafalan::save');
$routes->post('guru/hafalan/delete', 'Guru\\Hafalan::delete');
$routes->post('guru/hafalan/set_mumtaz', 'Guru\\Hafalan::set_mumtaz');

$routes->get('guru/raport', 'Guru\\Raport::index');
$routes->get('guru/raport/siswa/(:num)', 'Guru\\Raport::siswa/$1');
$routes->get('guru/raport/detail/(:num)', 'Guru\\Raport::detail/$1');
$routes->post('guru/raport/saveCatatan', 'Guru\\Raport::saveCatatan');
$routes->get('guru/raport/export_pdf/(:num)', 'Guru\\Raport::export_pdf/$1');
$routes->get('guru/raport/export_pdf_arab/(:num)', 'Guru\\Raport::export_pdf_arab/$1');
$routes->get('guru/raport/export_excel/(:num)', 'Guru\\Raport::export_excel/$1');
$routes->get('guru/raport/export_word/(:num)', 'Guru\\Raport::export_word/$1');
$routes->get('guru/raport/export_word_arab/(:num)', 'Guru\\Raport::export_word_arab/$1');

// Guru Nihai Routes
$routes->group('guru/nihai', ['namespace' => 'App\Controllers\Guru'], function($routes) {
    $routes->get('', 'Nihai::index');
    $routes->get('kriteria/(:num)', 'Nihai::kriteria/$1');
    $routes->post('save_kriteria/(:num)', 'Nihai::save_kriteria/$1');
    $routes->get('input/(:num)', 'Nihai::input/$1');
    $routes->post('save_nilai/(:num)', 'Nihai::save_nilai/$1');
});

$routes->get('siswa/dashboard', 'Siswa\\Dashboard::index');
$routes->get('siswa/ebook', 'Siswa\\Ebook::index');
$routes->get('siswa/ebook/ajax', 'Siswa\\Ebook::ajax');
$routes->get('siswa/pdf', 'Siswa\\Pdf::index');
$routes->get('siswa/pdf/ajax', 'Siswa\\Pdf::ajax');
$routes->get('siswa/histori_kedisiplinan', 'Siswa\\HistoriKedisiplinan::index');

// E-Learning Siswa Routes
$routes->get('siswa/kehadiran', 'Siswa\\Kehadiran::index');
$routes->get('siswa/materi', 'Siswa\\Materi::index');
$routes->get('siswa/tugas', 'Siswa\\Tugas::index');
$routes->post('siswa/tugas/kumpul', 'Siswa\\Tugas::kumpul');
$routes->get('siswa/ujian', 'Siswa\\Ujian::index');
$routes->get('pendidikan/raport', 'Pendidikan\\Raport::index');
$routes->get('pendidikan/raport/siswa/(:num)', 'Pendidikan\\Raport::siswa/$1');
$routes->get('pendidikan/raport/detail/(:num)', 'Pendidikan\\Raport::detail/$1');
$routes->get('pendidikan/raport/export_pdf/(:num)', 'Pendidikan\\Raport::export_pdf/$1');
$routes->get('pendidikan/raport/export_pdf_arab/(:num)', 'Pendidikan\\Raport::export_pdf_arab/$1');
$routes->get('pendidikan/raport/export_excel/(:num)', 'Pendidikan\\Raport::export_excel/$1');
$routes->get('pendidikan/raport/export_word/(:num)', 'Pendidikan\\Raport::export_word/$1');
$routes->get('pendidikan/raport/export_word_arab/(:num)', 'Pendidikan\\Raport::export_word_arab/$1');

// Histori Raport
$routes->get('pendidikan/histori_raport', 'Pendidikan\\HistoriRaport::index');
$routes->get('pendidikan/histori_raport/detail/(:num)', 'Pendidikan\\HistoriRaport::detail/$1');

$routes->get('siswa/rapor', 'Siswa\\Rapor::index');
$routes->get('siswa/rapor/history', 'Siswa\\Rapor::history');
$routes->get('siswa/rapor/history_detail/(:num)', 'Siswa\\Rapor::history_detail/$1');
$routes->get('siswa/kedisiplinan', 'Siswa\\Kedisiplinan::index');
$routes->get('siswa/hexaco', 'Siswa\\Hexaco::index');
$routes->get('siswa/hafalan', 'Siswa\\Hafalan::index');
$routes->get('siswa/pembayaran', 'Siswa\\Pembayaran::index');
$routes->get('siswa/uang_saku', 'Siswa\\UangSaku::index');

// Siswa Nihai Routes
$routes->group('siswa/nihai', ['namespace' => 'App\Controllers\Siswa'], function($routes) {
    $routes->get('', 'Nihai::index');
    $routes->get('cetak_skl/(:num)', 'Nihai::cetak_skl/$1');
    $routes->get('cetak_transkrip_arab/(:num)', 'Nihai::cetak_transkrip_arab/$1');
    $routes->get('cetak_transkrip_id/(:num)', 'Nihai::cetak_transkrip_id/$1');
    $routes->get('export_transkrip_word/(:num)', 'Nihai::export_transkrip_word/$1');
});

// Siswa Pengaturan (Password & Data Santri)
$routes->group('siswa/pengaturan', ['namespace' => 'App\Controllers\Siswa'], function($routes) {
    $routes->get('', 'Pengaturan::index');
    $routes->get('password', 'Pengaturan::password');
    $routes->post('password/save', 'Pengaturan::savePassword');
    $routes->get('profil', 'Pengaturan::profil');
    $routes->post('profil/save', 'Pengaturan::saveProfil');
});
$routes->get('gurubk/books', 'GuruBK\\Books::data');
$routes->get('gurubk/pdf', 'GuruBK\\Pdf::data');
$routes->get('gurubk/status_siswa', 'GuruBK\\StatusSiswa::index');
$routes->post('gurubk/status_siswa/update', 'GuruBK\\StatusSiswa::update');

$routes->get('pustakawan/dashboard', 'Pustakawan\\Dashboard::index');
$routes->get('pustakawan/mading', 'Pustakawan\\Mading::index');
$routes->get('pustakawan/mading/data', 'Pustakawan\\Mading::data');
$routes->post('pustakawan/mading/save', 'Pustakawan\\Mading::save');
$routes->post('pustakawan/mading/delete', 'Pustakawan\\Mading::delete');

// Pengawas Routes
$routes->group('pengawas', ['namespace' => 'App\Controllers\Pengawas'], function($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    
    $routes->get('kegiatan', 'Kegiatan::index');
    $routes->post('kegiatan/save', 'Kegiatan::save');
    $routes->post('kegiatan/delete', 'Kegiatan::delete');
    $routes->get('kegiatan/peserta/(:num)', 'Kegiatan::peserta/$1');
    $routes->post('kegiatan/savePeserta', 'Kegiatan::savePeserta');
    
    $routes->get('absensi', 'Absensi::index');
    $routes->get('absensi/input/(:num)', 'Absensi::input/$1');
    $routes->post('absensi/save', 'Absensi::save');
    
    $routes->get('rekap', 'Rekap::index');

    // Kedisiplinan Siswa (Read-Only)
    $routes->get('kedisiplinan', 'Kedisiplinan::index');
    $routes->get('kedisiplinan/detail_siswa/(:num)', 'Kedisiplinan::detailSiswa/$1');
    $routes->get('histori_kedisiplinan', 'HistoriKedisiplinan::index');

    // Presensi Mengajar Guru (Read-Only)
    $routes->get('presensi_mengajar', 'PresensiMengajar::index');

    // Evaluasi KKM Bidang Ilmu & Mapel (Read-Only)
    $routes->get('evaluasi_kkm', 'EvaluasiKkm::index');

    // Evaluasi & Capaian Hafalan Santri (Read-Only)
    $routes->get('evaluasi_hafalan', 'EvaluasiHafalan::index');
    $routes->get('evaluasi_hafalan/detail_santri/(:num)', 'EvaluasiHafalan::detailSantri/$1');

    // Monitoring Imtihan Nihai
    $routes->get('nihai', 'Nihai::index');
});
$routes->post('api/rfid_pengawas/scan', 'Api\RfidPengawas::scan');

$routes->get('gurubk/dashboard', 'GuruBK\\Dashboard::index');
$routes->get('gurubk/presensi', 'GuruBK\Presensi::index');
$routes->get('gurubk/presensi/detail/(:num)', 'GuruBK\Presensi::detail/$1');
$routes->get('gurubk/rekap_presensi', 'GuruBK\RekapPresensi::index');

$routes->get('gurubk/settings', 'GuruBK\\Settings::index');
$routes->post('gurubk/settings/save', 'GuruBK\\Settings::save');

$routes->get('gurubk/siswa', 'GuruBK\\Siswa::index');
$routes->get('gurubk/siswa/detail/(:num)', 'GuruBK\\Siswa::detail/$1');
$routes->post('gurubk/siswa/update_presensi', 'GuruBK\\Siswa::updatePresensi');
$routes->post('gurubk/siswa/update_absensi_pelajaran', 'GuruBK\\Siswa::updateAbsensiPelajaran');
$routes->post('gurubk/siswa/update_pelanggaran', 'GuruBK\\Siswa::updatePelanggaran');
$routes->get('gurubk/siswa/delete_pelanggaran/(:num)/(:num)', 'GuruBK\\Siswa::deletePelanggaran/$1/$2');
$routes->post('gurubk/siswa/update_penghargaan', 'GuruBK\\Siswa::updatePenghargaan');
$routes->get('gurubk/siswa/delete_penghargaan/(:num)/(:num)', 'GuruBK\\Siswa::deletePenghargaan/$1/$2');
$routes->post('gurubk/siswa/update_absensi_agenda', 'GuruBK\\Siswa::updateAbsensiAgenda');

$routes->get('gurubk/pelanggaran', 'GuruBK\\Pelanggaran::index');
$routes->get('gurubk/pelanggaran/kategori', 'GuruBK\\Pelanggaran::kategori');
$routes->post('gurubk/pelanggaran/kategoriSave', 'GuruBK\\Pelanggaran::kategoriSave');
$routes->post('gurubk/pelanggaran/kategoriDelete', 'GuruBK\\Pelanggaran::kategoriDelete');
$routes->get('gurubk/pelanggaran/input', 'GuruBK\\Pelanggaran::input');
$routes->post('gurubk/pelanggaran/save', 'GuruBK\\Pelanggaran::save');
$routes->post('gurubk/pelanggaran/deletePelanggaran', 'GuruBK\\Pelanggaran::deletePelanggaran');
$routes->get('gurubk/pelanggaran/rekap', 'GuruBK\\Pelanggaran::rekap');
$routes->get('gurubk/histori_kedisiplinan', 'GuruBK\\HistoriKedisiplinan::index');

$routes->get('gurubk/penghargaan', 'GuruBK\\Penghargaan::index');
$routes->get('gurubk/penghargaan/kategori', 'GuruBK\\Penghargaan::kategori');
$routes->post('gurubk/penghargaan/kategoriSave', 'GuruBK\\Penghargaan::kategoriSave');
$routes->post('gurubk/penghargaan/kategoriDelete', 'GuruBK\\Penghargaan::kategoriDelete');
$routes->get('gurubk/penghargaan/input', 'GuruBK\\Penghargaan::input');
$routes->post('gurubk/penghargaan/save', 'GuruBK\\Penghargaan::save');
$routes->post('gurubk/penghargaan/deletePenghargaan', 'GuruBK\\Penghargaan::deletePenghargaan');

// --- Routes Absensi Sholat & Agenda via RFID ---
$routes->post('api/rfid/scan', 'Api\RfidAgenda::scan');
$routes->get('api/rfid/scan', 'Api\RfidAgenda::scan'); // Support GET as well for some basic readers

$routes->group('gurubk/agenda', ['namespace' => 'App\Controllers\GuruBK'], function($routes) {
    $routes->get('', 'Agenda::index');
    $routes->post('save', 'Agenda::save');
    $routes->get('delete/(:num)', 'Agenda::delete/$1');
});

$routes->group('gurubk/agenda_kegiatan', ['namespace' => 'App\Controllers\GuruBK'], function($routes) {
    $routes->get('', 'AgendaKegiatan::index');
    $routes->post('save', 'AgendaKegiatan::save');
    $routes->get('delete/(:num)', 'AgendaKegiatan::delete/$1');
});

$routes->group('gurubk/absensi-agenda', ['namespace' => 'App\Controllers\GuruBK'], function($routes) {
    $routes->get('dispensasi', 'AbsensiAgenda::dispensasi');
    $routes->post('dispensasi/save', 'AbsensiAgenda::saveDispensasi');
    $routes->post('dispensasi/save_ajax', 'AbsensiAgenda::saveDispensasiAjax');
    $routes->get('dispensasi/delete/(:num)', 'AbsensiAgenda::deleteDispensasi/$1');
    $routes->get('rekap-sholat', 'AbsensiAgenda::rekapSholat');
    $routes->get('rekap-kegiatan', 'AbsensiAgenda::rekapKegiatan');
    $routes->post('proses-pelanggaran', 'AbsensiAgenda::prosesPelanggaran');
});

$routes->get('pengawas/dashboard', 'Pengawas\Dashboard::index');
