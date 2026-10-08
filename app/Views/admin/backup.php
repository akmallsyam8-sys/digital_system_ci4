<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-database-down text-primary me-2"></i> Backup Data</h3>
            <p class="text-muted mb-0">Pusat pencadangan basis data sistem dan arsip data peserta didik.</p>
        </div>
        <div>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 py-2 px-3 rounded-pill">
                <i class="bi bi-shield-check me-1"></i> Cadangan Aman
            </span>
        </div>
    </div>

    <!-- FLASH MESSAGES -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center mb-4 p-3">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger"></i>
            <div>
                <strong class="d-block">Terjadi Kesalahan!</strong>
                <span class="small"><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center mb-4 p-3">
            <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
            <div>
                <strong class="d-block">Berhasil!</strong>
                <span class="small"><?= esc(session()->getFlashdata('success')) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- BACKUP OPTIONS GRID -->
    <div class="row g-4 mb-4">

        <!-- OPSI 1: BACKUP DATA SISWA EXCEL -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="rounded-4 p-3 d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success" style="width: 58px; height: 58px;">
                            <i class="bi bi-file-earmark-excel-fill fs-2"></i>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-1.5 rounded-pill fw-medium">
                            <i class="bi bi-file-spreadsheet me-1"></i> Excel (.xlsx)
                        </span>
                    </div>

                    <h4 class="fw-bold text-dark mb-2">Backup Data Siswa</h4>
                    <p class="text-muted small mb-3">
                        Unduh seluruh arsip data siswa dalam format spreadsheet Microsoft Excel. File ini berisi NIS, Nama Siswa, Password, Kelas, UID RFID, Jenis Kelamin, dan Program.
                    </p>

                    <!-- INFO STRIP -->
                    <div class="p-3 bg-light rounded-3 mb-3 border border-light-subtle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-people text-success fs-5"></i>
                            <span class="text-muted small">Total Data Siswa:</span>
                        </div>
                        <span class="fw-bold text-dark"><?= number_format($totalSiswa ?? 0, 0, ',', '.') ?> Siswa</span>
                    </div>

                    <!-- FORM UNDUH -->
                    <form action="<?= site_url('admin/backup/siswa') ?>" method="GET" class="mt-auto" target="_blank" data-turbo="false">
                        <input type="hidden" name="type" value="siswa">
                        <div class="row g-2 mb-3">
                            <div class="col-sm-7">
                                <label class="form-label small fw-semibold text-muted mb-1">
                                    <i class="bi bi-filter me-1"></i> Filter Kelas
                                </label>
                                <select name="kelas_id" class="form-select rounded-3 shadow-none">
                                    <option value="">Semua Kelas (Seluruh Siswa)</option>
                                    <?php foreach (($kelasList ?? []) as $k): ?>
                                        <option value="<?= $k['id'] ?>"><?= esc($k['nama_kelas']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-5">
                                <label class="form-label small fw-semibold text-muted mb-1">
                                    <i class="bi bi-file-earmark-code me-1"></i> Format
                                </label>
                                <select name="format" class="form-select rounded-3 shadow-none">
                                    <option value="xlsx" selected>Excel (.xlsx)</option>
                                    <option value="csv">CSV (.csv)</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2.5 rounded-3 shadow-sm fw-semibold d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i> Unduh File Data Siswa
                        </button>
                    </form>

                    <!-- CATATAN TAMBAHAN -->
                    <div class="mt-3 pt-3 border-top border-light-subtle">
                        <div class="d-flex align-items-start gap-2 text-muted small">
                            <i class="bi bi-check2-circle text-success fs-6 mt-0.5"></i>
                            <span>Format kolom sesuai dengan template <strong>Import Siswa</strong>, sehingga dapat digunakan kembali untuk pemulihan (restore) data.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- OPSI 2: BACKUP DATABASE SQL -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="rounded-4 p-3 d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary" style="width: 58px; height: 58px;">
                            <i class="bi bi-database-fill-down fs-2"></i>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1.5 rounded-pill fw-medium">
                            <i class="bi bi-server me-1"></i> MySQL Dump (.sql)
                        </span>
                    </div>

                    <h4 class="fw-bold text-dark mb-2">Backup Database Lengkap</h4>
                    <p class="text-muted small mb-3">
                        Mencadangkan seluruh tabel, skema, relasi, dan data sistem ke dalam file MySQL Dump (.sql). Sangat disarankan dilakukan secara berkala untuk disaster recovery.
                    </p>

                    <!-- INFO STRIP -->
                    <div class="p-3 bg-light rounded-3 mb-3 border border-light-subtle d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-hdd-network text-primary fs-5"></i>
                            <span class="text-muted small">Basis Data Aktif:</span>
                        </div>
                        <span class="fw-bold text-dark"><?= esc($database ?? 'MySQL') ?></span>
                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="mt-auto">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted mb-1">
                                <i class="bi bi-info-circle me-1"></i> Cakupan Pencadangan
                            </label>
                            <input type="text" class="form-control rounded-3 bg-light" value="Seluruh Tabel & Data Sistem (Full Backup)" readonly>
                        </div>

                        <a href="<?= site_url('admin/backup/db') ?>" target="_blank" data-turbo="false" class="btn btn-primary w-100 py-2.5 rounded-3 shadow-sm fw-semibold d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-download"></i> Unduh Database SQL (.sql)
                        </a>
                    </div>

                    <!-- CATATAN TAMBAHAN -->
                    <div class="mt-3 pt-3 border-top border-light-subtle">
                        <div class="d-flex align-items-start gap-2 text-muted small">
                            <i class="bi bi-check2-circle text-primary fs-6 mt-0.5"></i>
                            <span>Mencakup data presensi, guru, siswa, perpustakaan, pengaturan, dan seluruh log aktivitas sistem.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- INFO BOX PANDUAN PENGELOLAAN CADANGAN -->
    <div class="card border-0 shadow-sm rounded-4 bg-white mb-5">
        <div class="card-body p-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-lock-fill text-warning me-2"></i> Panduan Keamanan & Pemulihan Data</h6>
            <div class="row g-3 text-muted small">
                <div class="col-md-6">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-arrow-repeat text-primary fs-5 mt-n1"></i>
                        <div>
                            <strong class="text-dark d-block">Pencadangan Rutin</strong>
                            Lakukan pencadangan database (.sql) dan data siswa (.xlsx) secara berkala (misal: mingguan atau sebelum melakukan pembaruan massal).
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-hdd-fill text-success fs-5 mt-n1"></i>
                        <div>
                            <strong class="text-dark d-block">Penyimpanan Eksternal</strong>
                            Simpan salinan file backup pada media penyimpanan eksternal atau cloud storage yang aman dan terenkripsi.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= view('layout/footer') ?>

