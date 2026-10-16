<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern Dashboard Styling untuk Guru BK */
.dash-hero {
    background: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
    border-radius: 16px;
    padding: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.25);
}
.dash-hero::after {
    content: '';
    position: absolute;
    top: -40px;
    right: -40px;
    width: 180px;
    height: 180px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    pointer-events: none;
}
.stat-box {
    border-radius: 14px;
    border: none;
    background: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    overflow: hidden;
}
.stat-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}
.stat-indigo { background: rgba(79, 70, 229, 0.12); color: #4f46e5; }
.stat-emerald { background: rgba(16, 185, 129, 0.12); color: #10b981; }
.stat-amber { background: rgba(245, 158, 11, 0.12); color: #f59e0b; }
.stat-rose { background: rgba(244, 63, 94, 0.12); color: #f43f5e; }

.quick-btn-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.06);
    padding: 1rem;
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
.quick-btn-card:hover {
    background: #4f46e5;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(79, 70, 229, 0.2);
}
.quick-btn-card:hover i {
    color: white !important;
}

@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .dash-hero {
        padding: 1.25rem;
        margin-bottom: 1rem;
        border-radius: 12px;
    }
    .dash-hero h3 {
        font-size: 1.25rem !important;
    }
    .dash-hero p {
        font-size: 0.85rem !important;
    }
    .stat-box .card-body {
        padding: 0.75rem !important;
        flex-direction: column;
        align-items: flex-start !important;
        gap: 0.4rem !important;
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
    .quick-btn-card {
        padding: 0.85rem 0.5rem;
    }
    .quick-btn-card i {
        font-size: 1.4rem !important;
        margin-bottom: 0.25rem !important;
    }
    .quick-btn-card span {
        font-size: 0.78rem;
    }
}
</style>

<div class="content-wrapper">
    <!-- Hero Banner -->
    <div class="dash-hero d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div style="z-index: 1;">
            <h3 class="fw-bold mb-1"><i class="bi bi-shield-check me-2"></i> Panel Bimbingan & Konseling</h3>
            <p class="mb-0 opacity-90">Selamat datang, <?= esc(session('nama') ?? 'Guru BK') ?>. Pantau kedisiplinan, absensi RFID, dan pembinaan karakter siswa.</p>
        </div>
        <div style="z-index: 1;">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold shadow-sm">
                <i class="bi bi-person-badge-fill me-1"></i> Guru BK / Kedisiplinan
            </span>
        </div>
    </div>

    <!-- Stat Cards (2 Kolom di HP) -->
    <div class="row g-2 g-md-3 mb-3 mb-md-4">
        <div class="col-6 col-lg-3">
            <a href="<?= base_url('gurubk/siswa') ?>" class="text-decoration-none text-reset">
                <div class="card stat-box h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="stat-icon stat-indigo">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase d-block">Total Siswa</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($totalSiswa ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="<?= base_url('gurubk/presensi') ?>" class="text-decoration-none text-reset">
                <div class="card stat-box h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="stat-icon stat-emerald">
                            <i class="bi bi-person-check-fill"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase d-block">Hadir Hari Ini</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($hadir ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="<?= base_url('gurubk/pelanggaran') ?>" class="text-decoration-none text-reset">
                <div class="card stat-box h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="stat-icon stat-rose">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase d-block">Pelanggaran</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($totalPelanggaran ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="<?= base_url('gurubk/penghargaan') ?>" class="text-decoration-none text-reset">
                <div class="card stat-box h-100">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="stat-icon stat-amber">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase d-block">Prestasi</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($totalPenghargaan ?? 0) ?></h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Quick Navigation (Navigasi Cepat untuk HP) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">Akses Menu Cepat</h6>
            
            <div class="row g-2 g-md-3">
                <div class="col-4 col-md-2">
                    <a href="<?= base_url('gurubk/pelanggaran/input') ?>" class="quick-btn-card">
                        <i class="bi bi-exclamation-octagon-fill text-danger fs-3 mb-2"></i>
                        <span class="fw-semibold">Lapor Kasus</span>
                    </a>
                </div>
                <div class="col-4 col-md-2">
                    <a href="<?= base_url('gurubk/penghargaan/input') ?>" class="quick-btn-card">
                        <i class="bi bi-trophy-fill text-warning fs-3 mb-2"></i>
                        <span class="fw-semibold">Prestasi</span>
                    </a>
                </div>
                <div class="col-4 col-md-2">
                    <a href="<?= base_url('gurubk/presensi') ?>" class="quick-btn-card">
                        <i class="bi bi-card-checklist text-success fs-3 mb-2"></i>
                        <span class="fw-semibold">Absensi RFID</span>
                    </a>
                </div>
                <div class="col-4 col-md-2">
                    <a href="<?= base_url('gurubk/status_siswa') ?>" class="quick-btn-card">
                        <i class="bi bi-toggle-on text-primary fs-3 mb-2"></i>
                        <span class="fw-semibold">Izin/Sakit</span>
                    </a>
                </div>
                <div class="col-4 col-md-2">
                    <a href="<?= base_url('gurubk/agenda') ?>" class="quick-btn-card">
                        <i class="bi bi-clock-history text-info fs-3 mb-2"></i>
                        <span class="fw-semibold">Sholat Wajib</span>
                    </a>
                </div>
                <div class="col-4 col-md-2">
                    <a href="<?= base_url('gurubk/rekap_presensi') ?>" class="quick-btn-card">
                        <i class="bi bi-file-earmark-bar-graph text-purple fs-3 mb-2" style="color: #8b5cf6;"></i>
                        <span class="fw-semibold">Rekap Absen</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>

