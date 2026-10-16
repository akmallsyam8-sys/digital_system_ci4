<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern Siswa Dashboard Styles */
.dashboard-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, #4facfe 100%);
    border-radius: 1rem;
    padding: 2.2rem;
    color: white;
    margin-bottom: 1.5rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
}
.dashboard-header::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    transform: rotate(45deg);
    pointer-events: none;
}
.stat-card {
    border-radius: 1rem;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
    background: #fff;
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.09);
}
.stat-icon-box {
    width: 54px;
    height: 54px;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    flex-shrink: 0;
}
.stat-icon-primary { background: rgba(79, 172, 254, 0.12); color: #4facfe; }
.stat-icon-success { background: rgba(0, 201, 167, 0.12); color: #00c9a7; }
.stat-icon-warning { background: rgba(255, 193, 7, 0.12); color: #ffc107; }
.stat-icon-purple  { background: rgba(136, 96, 208, 0.12); color: #8860d0; }

.quick-action-card {
    border: 1px solid rgba(0,0,0,0.06);
    border-radius: 1rem;
    padding: 1.25rem;
    text-align: center;
    transition: all 0.25s ease;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #fff;
    height: 100%;
}
.quick-action-card:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
.quick-action-card:hover i {
    color: white !important;
}

/* Responsif Khusus Mobile (HP) */
@media (max-width: 767.98px) {
    .dashboard-header {
        padding: 1.25rem;
        margin-bottom: 1.25rem;
        border-radius: 0.85rem;
    }
    .dashboard-header h2 {
        font-size: 1.25rem;
    }
    .dashboard-header p {
        font-size: 0.85rem !important;
    }
    .dashboard-header .badge {
        font-size: 0.75rem !important;
        padding: 0.35rem 0.75rem !important;
    }

    /* Grid Stat Card 2 Kolom di HP */
    .stat-card .card-body {
        padding: 0.85rem;
        flex-direction: column;
        align-items: flex-start !important;
        gap: 0.5rem !important;
    }
    .stat-icon-box {
        width: 42px;
        height: 42px;
        font-size: 1.35rem;
        border-radius: 0.75rem;
    }
    .stat-card small {
        font-size: 0.68rem !important;
        display: block;
        line-height: 1.2;
    }
    .stat-card h3 {
        font-size: 1.3rem !important;
    }
    .stat-card h5 {
        font-size: 0.95rem !important;
    }

    .quick-action-card {
        padding: 1rem 0.75rem;
    }
    .quick-action-card i {
        font-size: 1.5rem !important;
        margin-bottom: 0.35rem !important;
    }
    .quick-action-card span {
        font-size: 0.82rem;
    }

    .info-card-body {
        padding: 1.1rem !important;
    }
    .info-reminder {
        padding: 0.85rem !important;
    }
    .info-reminder i {
        font-size: 1.4rem !important;
    }
}
</style>

<div class="content-wrapper">
    <div class="container-fluid pt-3 pt-md-4 px-2 px-md-4 pb-5">
        
        <!-- Welcome Banner -->
        <div class="dashboard-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div style="z-index: 1;">
                <h2 class="fw-bold mb-1">Selamat Datang, <?= esc($nama_siswa ?? 'Siswa') ?>! 👋</h2>
                <p class="mb-0 opacity-90 fs-6">Tetap semangat belajar dan raih mimpimu hari ini.</p>
            </div>
            <div style="z-index: 1;" class="d-flex align-items-center gap-2">
                <?php if (($status_absen ?? 'aktif') === 'pulang'): ?>
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fs-6 shadow-sm border border-white">
                        <i class="bi bi-house-door-fill me-1"></i> Sedang Izin Pulang
                    </span>
                <?php elseif (($status_absen ?? 'aktif') === 'sakit'): ?>
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fs-6 shadow-sm">
                        <i class="bi bi-bandaid me-1"></i> Sedang Sakit
                    </span>
                <?php elseif (($status_absen ?? 'aktif') === 'izin'): ?>
                    <span class="badge bg-info text-dark px-3 py-2 rounded-pill fs-6 shadow-sm">
                        <i class="bi bi-info-circle me-1"></i> Sedang Izin
                    </span>
                <?php else: ?>
                    <span class="badge bg-white text-primary px-3 py-2 rounded-pill fs-6 shadow-sm">
                        <i class="bi bi-building-check me-1"></i> Aktif di Pondok
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- STAT CARDS (2 Kolom di HP, 4 Kolom di Desktop) -->
        <div class="row g-2 g-md-4 mb-4 mb-md-5">
            <!-- Poin Karakter -->
            <div class="col-6 col-lg-3">
                <a href="<?= base_url('siswa/kedisiplinan') ?>" class="text-decoration-none text-reset">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="stat-icon-box stat-icon-primary">
                                <i class="bi bi-shield-fill-check"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 0.5px;">Poin Karakter</small>
                                <h3 class="fw-bold mb-0 text-dark"><?= esc($poin_data['poin_akhir'] ?? 100) ?></h3>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Kehadiran -->
            <div class="col-6 col-lg-3">
                <a href="<?= base_url('siswa/kehadiran') ?>" class="text-decoration-none text-reset">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="stat-icon-box stat-icon-success">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 0.5px;">Kehadiran</small>
                                <h3 class="fw-bold mb-0 text-dark"><?= esc($persentaseHadir ?? 0) ?>%</h3>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Tugas Selesai -->
            <div class="col-6 col-lg-3">
                <a href="<?= base_url('siswa/tugas') ?>" class="text-decoration-none text-reset">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="stat-icon-box stat-icon-warning">
                                <i class="bi bi-check2-square"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 0.5px;">Tugas Selesai</small>
                                <h3 class="fw-bold mb-0 text-dark"><?= esc($tugasSelesai ?? 0) ?></h3>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- E-Perpus -->
            <div class="col-6 col-lg-3">
                <a href="<?= base_url('siswa/ebook') ?>" class="text-decoration-none text-reset">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="stat-icon-box stat-icon-purple">
                                <i class="bi bi-book-half"></i>
                            </div>
                            <div>
                                <small class="text-muted fw-bold text-uppercase" style="letter-spacing: 0.5px;">E-Perpus</small>
                                <h5 class="fw-bold mb-0 text-dark mt-1">Akses Buku</h5>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-3 g-md-4">
            <!-- INFO LENGKAP -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                    <div class="card-body p-3 p-md-4 info-card-body">
                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2 fs-6 fs-md-5">
                            <i class="bi bi-info-circle-fill text-primary"></i> Pusat Informasi Akademik
                        </h5>
                        <p class="text-muted mb-3 mb-md-4" style="line-height: 1.7; font-size: 0.92rem;">
                            Melalui portal ini, kamu dapat dengan mudah mengakses semua kebutuhan belajar digitalmu. 
                            Jangan lupa untuk secara rutin mengecek <strong>Materi</strong> terbaru, mengumpulkan <strong>Tugas</strong> sebelum tenggat waktu, serta melihat <strong>Raport Digital</strong> kamu untuk memantau perkembangan nilai akademikmu.
                        </p>
                        
                        <div class="p-3 bg-light rounded-3 border info-reminder">
                            <div class="d-flex align-items-start align-items-sm-center gap-3">
                                <i class="bi bi-bell-fill text-warning fs-4 flex-shrink-0"></i>
                                <div>
                                    <h6 class="fw-bold mb-1" style="font-size: 0.95rem;">Pengingat!</h6>
                                    <small class="text-muted d-block" style="line-height: 1.4;">Pastikan kamu selalu mengecek jadwal kelas dan menyelesaikan tugas tepat waktu untuk menjaga poin karaktermu tetap tinggi.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 bg-light" style="border-radius: 1rem;">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="fw-bold mb-3 text-uppercase text-muted" style="letter-spacing: 1px; font-size: 0.8rem;">Akses Cepat</h6>
                        
                        <!-- Grid 2 kolom di HP, 1 kolom di Desktop -->
                        <div class="row g-2 g-md-3">
                            <div class="col-6 col-lg-12">
                                <a href="<?= base_url('siswa/tugas') ?>" class="quick-action-card">
                                    <i class="bi bi-pencil-square fs-3 text-primary mb-2 d-block"></i>
                                    <span class="fw-semibold">Lihat Tugas</span>
                                </a>
                            </div>
                            
                            <div class="col-6 col-lg-12">
                                <a href="<?= base_url('siswa/rapor') ?>" class="quick-action-card">
                                    <i class="bi bi-award fs-3 text-success mb-2 d-block"></i>
                                    <span class="fw-semibold">Rapor Digital</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?= view('layout/footer') ?>
