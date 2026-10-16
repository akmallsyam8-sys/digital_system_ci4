<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Dashboard Pengawas Modern UI Styling */
.page-header-card {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
    border-radius: 16px;
    padding: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.35);
}
.page-header-card::after {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.stat-box {
    border-radius: 16px;
    border: none;
    background: #fff;
    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    overflow: hidden;
}
.stat-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    flex-shrink: 0;
}
.stat-indigo { background: rgba(79, 70, 229, 0.12); color: #4f46e5; }
.stat-emerald { background: rgba(16, 185, 129, 0.12); color: #10b981; }
.stat-amber { background: rgba(245, 158, 11, 0.12); color: #f59e0b; }
.stat-sky { background: rgba(14, 165, 233, 0.12); color: #0284c7; }

.quick-action-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid rgba(0,0,0,0.06);
    padding: 1.25rem 1rem;
    text-align: center;
    text-decoration: none;
    color: #1e293b;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: all 0.25s ease;
    height: 100%;
}
.quick-action-card:hover {
    background: linear-gradient(135deg, #4338ca 0%, #3730a3 100%);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(67, 56, 202, 0.25);
    border-color: transparent;
}
.quick-action-card:hover i,
.quick-action-card:hover .action-title,
.quick-action-card:hover .action-sub {
    color: white !important;
}

@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .page-header-card {
        padding: 1.25rem;
        margin-bottom: 1rem;
        border-radius: 14px;
    }
    .page-header-card h3 {
        font-size: 1.25rem !important;
    }
    .page-header-card p {
        font-size: 0.85rem !important;
    }
    .stat-box .card-body {
        padding: 0.85rem !important;
        flex-direction: column;
        align-items: flex-start !important;
        gap: 0.35rem !important;
    }
    .stat-icon {
        width: 38px;
        height: 38px;
        font-size: 1.2rem;
        border-radius: 10px;
    }
    .stat-box small {
        font-size: 0.68rem !important;
    }
    .stat-box h3 {
        font-size: 1.25rem !important;
    }
    .quick-action-card {
        padding: 0.9rem 0.5rem;
    }
    .quick-action-card i {
        font-size: 1.4rem !important;
        margin-bottom: 0.25rem !important;
    }
    .quick-action-card .action-title {
        font-size: 0.82rem !important;
    }
    .quick-action-card .action-sub {
        display: none;
    }
}
</style>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-shield-check me-1"></i> Pengawas Sekolah
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-eye-fill me-2"></i> Dashboard Pengawas
            </h3>
            <p class="mb-0 opacity-90">
                Selamat datang kembali, <strong><?= esc(session()->get('nama') ?? 'Pengawas') ?></strong>. Monitoring kegiatan pendampingan & pembinaan guru secara terpadu.
            </p>
        </div>
        <div style="z-index: 1;" class="d-flex flex-column align-items-md-end gap-1">
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-calendar-check text-primary me-1"></i>
                Tahun Ajaran: <?= esc($tahun_aktif['tahun'] ?? '-') ?> (<?= esc($tahun_aktif['semester'] ?? '-') ?>)
            </span>
            <small class="text-white-50">
                <i class="bi bi-clock me-1"></i> <?= esc($hari_ini) ?>, <?= date('d M Y') ?>
            </small>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- STAT CARDS (2 Kolom di Mobile, 4 Kolom di Desktop) -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Kegiatan Aktif</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($total_kegiatan) ?></h3>
                            <small class="text-muted">Total program</small>
                        </div>
                        <div class="stat-icon stat-indigo">
                            <i class="bi bi-calendar3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Guru Dibina</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($total_peserta) ?></h3>
                            <small class="text-muted">Peserta terdaftar</small>
                        </div>
                        <div class="stat-icon stat-emerald">
                            <i class="bi bi-person-video3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Kegiatan Hari Ini</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($total_kegiatan_hari_ini) ?></h3>
                            <small class="text-primary fw-medium"><?= esc($hari_ini) ?></small>
                        </div>
                        <div class="stat-icon stat-amber">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Presensi Bulan Ini</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($total_presensi_bulan_ini) ?></h3>
                            <small class="text-muted">Bulan <?= date('M Y') ?></small>
                        </div>
                        <div class="stat-icon stat-sky">
                            <i class="bi bi-check2-all"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MENU CEPAT (MENU YANG SUDAH ADA) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold text-dark m-0">
                        <i class="bi bi-grid-fill text-primary me-2"></i> Menu Utama Pengawas
                    </h6>
                    <small class="text-muted">Akses navigasi terpadu</small>
                </div>
                <div class="row g-2 g-md-3">
                    <div class="col-6 col-md-4 col-lg">
                        <a href="<?= base_url('pengawas/kegiatan') ?>" class="quick-action-card shadow-sm">
                            <i class="bi bi-calendar2-range-fill fs-2 text-primary mb-2"></i>
                            <span class="action-title fw-bold">Kegiatan Guru</span>
                            <span class="action-sub text-muted small">Jadwal & peserta</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg">
                        <a href="<?= base_url('pengawas/absensi') ?>" class="quick-action-card shadow-sm">
                            <i class="bi bi-clipboard2-check-fill fs-2 text-success mb-2"></i>
                            <span class="action-title fw-bold">Presensi Harian</span>
                            <span class="action-sub text-muted small">Input absen guru</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg">
                        <a href="<?= base_url('pengawas/presensi_mengajar') ?>" class="quick-action-card shadow-sm">
                            <i class="bi bi-journal-check fs-2 text-info mb-2"></i>
                            <span class="action-title fw-bold">Presensi Mapel</span>
                            <span class="action-sub text-muted small">Rekap sesi KBM</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-6 col-lg">
                        <a href="<?= base_url('pengawas/kedisiplinan') ?>" class="quick-action-card shadow-sm">
                            <i class="bi bi-award-fill fs-2 text-danger mb-2"></i>
                            <span class="action-title fw-bold">Poin Siswa</span>
                            <span class="action-sub text-muted small">Kedisiplinan aktif</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-6 col-lg">
                        <a href="<?= base_url('pengawas/evaluasi_kkm') ?>" class="quick-action-card shadow-sm">
                            <i class="bi bi-bar-chart-steps fs-2 text-warning mb-2"></i>
                            <span class="action-title fw-bold">Evaluasi KKM</span>
                            <span class="action-sub text-muted small">Bidang ilmu & mapel</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-6 col-lg">
                        <a href="<?= base_url('pengawas/evaluasi_hafalan') ?>" class="quick-action-card shadow-sm">
                            <i class="bi bi-mortarboard-fill fs-2 text-primary mb-2"></i>
                            <span class="action-title fw-bold">Evaluasi Hafalan</span>
                            <span class="action-sub text-muted small">Progres & capaian</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- KONTEN UTAMA: JADWAL HARI INI & AKTIVITAS TERBARU -->
        <div class="row g-3 g-md-4 mb-4">
            <!-- JADWAL KEGIATAN HARI INI -->
            <div class="col-12 col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">
                                <i class="bi bi-alarm text-primary me-2"></i> Jadwal Pengawasan Hari Ini
                            </h6>
                            <small class="text-muted"><?= esc($hari_ini) ?>, <?= date('d F Y') ?></small>
                        </div>
                        <a href="<?= base_url('pengawas/absensi') ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-semibold text-primary shadow-sm">
                            Buka Presensi <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <?php if (!empty($kegiatan_hari_ini)): ?>
                            <div class="list-group list-group-flush gap-2">
                                <?php foreach ($kegiatan_hari_ini as $kh): ?>
                                    <div class="list-group-item border rounded-3 p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 hover-bg-light">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-3 text-center" style="min-width: 50px;">
                                                <i class="bi bi-mortarboard-fill fs-4"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-1 text-dark"><?= esc($kh['nama_kegiatan']) ?></h6>
                                                <div class="d-flex align-items-center flex-wrap gap-2 text-muted small">
                                                    <span><i class="bi bi-clock me-1 text-primary"></i> <?= substr($kh['jam_mulai'], 0, 5) ?> - <?= substr($kh['jam_selesai'], 0, 5) ?> WIB</span>
                                                    <span>•</span>
                                                    <span><i class="bi bi-people me-1 text-success"></i> <?= esc($kh['total_guru']) ?> Guru</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <a href="<?= base_url('pengawas/absensi/input/' . $kh['id']) ?>" class="btn btn-primary btn-sm rounded-pill px-3 fw-medium shadow-sm">
                                                <i class="bi bi-pencil-square me-1"></i> Input Absen
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div class="bg-light rounded-circle d-inline-flex p-3 text-muted mb-3">
                                    <i class="bi bi-calendar-x fs-1"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Tidak Ada Jadwal Hari Ini</h6>
                                <p class="text-muted small mb-3">Tidak ada jadwal pengawasan yang berlangsung pada hari <?= esc($hari_ini) ?>.</p>
                                <a href="<?= base_url('pengawas/kegiatan') ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                    <i class="bi bi-plus-circle me-1"></i> Lihat Semua Kegiatan
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- AKTIVITAS PRESENSI TERBARU -->
            <div class="col-12 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">
                                <i class="bi bi-activity text-success me-2"></i> Presensi Terkini
                            </h6>
                            <small class="text-muted">Aktivitas absensi terbaru</small>
                        </div>
                        <a href="<?= base_url('pengawas/rekap') ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-semibold text-primary shadow-sm">
                            Rekap <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <?php if (!empty($presensi_terbaru)): ?>
                            <div class="list-group list-group-flush gap-2">
                                <?php foreach ($presensi_terbaru as $pt): ?>
                                    <div class="list-group-item border-0 border-bottom px-0 py-2 d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-circle rounded-circle bg-light text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-size: 0.85rem;">
                                                <?= strtoupper(substr($pt['nama_guru'] ?? 'G', 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-dark small mb-0"><?= esc($pt['nama_guru']) ?></div>
                                                <small class="text-muted d-block" style="font-size: 0.72rem;">
                                                    <?= esc($pt['nama_kegiatan']) ?> • <?= date('d/m/Y', strtotime($pt['tanggal'])) ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div>
                                            <?php
                                            $stBadge = 'bg-secondary';
                                            if ($pt['status'] === 'Hadir') $stBadge = 'bg-success';
                                            elseif ($pt['status'] === 'Izin') $stBadge = 'bg-info text-dark';
                                            elseif ($pt['status'] === 'Sakit') $stBadge = 'bg-warning text-dark';
                                            elseif ($pt['status'] === 'Alpha') $stBadge = 'bg-danger';
                                            ?>
                                            <span class="badge <?= $stBadge ?> rounded-pill px-2 py-1" style="font-size: 0.72rem;">
                                                <?= esc($pt['status']) ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div class="bg-light rounded-circle d-inline-flex p-3 text-muted mb-3">
                                    <i class="bi bi-clipboard-x fs-1"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Presensi</h6>
                                <p class="text-muted small mb-0">Data presensi terbaru akan ditampilkan di sini.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- DAFTAR PROGRAM PENGUKURAN & PEMBINAAN AKTIF -->
        <?php if (!empty($daftar_kegiatan)): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-journal-bookmark-fill text-indigo me-2"></i> Program Pengawasan Terjadwal
                    </h6>
                    <small class="text-muted">Daftar agenda pengawasan dan pembinaan guru aktif</small>
                </div>
                <a href="<?= base_url('pengawas/kegiatan') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    Kelola Semua Jadwal <i class="bi bi-chevron-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small fw-semibold">NAMA KEGIATAN</th>
                                <th class="py-3 text-muted small fw-semibold">HARI & WAKTU</th>
                                <th class="py-3 text-muted small fw-semibold">PESERTA GURU</th>
                                <th class="pe-4 py-3 text-end text-muted small fw-semibold">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar_kegiatan as $dk): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold text-dark"><?= esc($dk['nama_kegiatan']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-1 border">
                                            <i class="bi bi-calendar-event me-1 text-primary"></i> <?= esc($dk['hari']) ?>, <?= substr($dk['jam_mulai'], 0, 5) ?> - <?= substr($dk['jam_selesai'], 0, 5) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-semibold">
                                            <i class="bi bi-people me-1"></i> <?= esc($dk['total_guru']) ?> Guru
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <a href="<?= base_url('pengawas/absensi/input/' . $dk['id']) ?>" class="btn btn-sm btn-light rounded-pill px-3 text-primary fw-medium me-1 shadow-sm">
                                            <i class="bi bi-pencil-square"></i> Absen
                                        </a>
                                        <a href="<?= base_url('pengawas/rekap?id_kegiatan=' . $dk['id']) ?>" class="btn btn-sm btn-light rounded-pill px-3 text-secondary fw-medium shadow-sm">
                                            <i class="bi bi-bar-chart"></i> Rekap
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?= view('layout/footer') ?>
