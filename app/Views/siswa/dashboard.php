<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern Siswa Dashboard Styles */
.dashboard-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, #4facfe 100%);
    border-radius: 1rem;
    padding: 2.5rem;
    color: white;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
}
.stat-card {
    border-radius: 1rem;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
}
.stat-icon-box {
    width: 60px;
    height: 60px;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}
.stat-icon-primary { background: rgba(79, 172, 254, 0.1); color: #4facfe; }
.stat-icon-success { background: rgba(0, 201, 167, 0.1); color: #00c9a7; }
.stat-icon-warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
.stat-icon-purple { background: rgba(136, 96, 208, 0.1); color: #8860d0; }

.quick-action-card {
    border: 1px solid rgba(0,0,0,0.05);
    border-radius: 1rem;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.3s ease;
    text-decoration: none;
    color: inherit;
    display: block;
    background: #fff;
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
</style>

<div class="content-wrapper">
    <div class="container-fluid pt-4 px-4 pb-5">
        
        <!-- Welcome Banner -->
        <div class="dashboard-header d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div style="z-index: 1;">
                <h2 class="fw-bold mb-1">Selamat Datang, <?= esc($nama_siswa ?? 'Siswa') ?>! 👋</h2>
                <p class="mb-0 opacity-75 fs-5">Tetap semangat belajar dan raih mimpimu hari ini.</p>
            </div>
            <div style="z-index: 1;">
                <span class="badge bg-white text-primary px-3 py-2 rounded-pill fs-6 shadow-sm">
                    <i class="bi bi-person-check-fill me-1"></i> Pelajar Aktif
                </span>
            </div>
        </div>

        <!-- STAT CARDS -->
        <div class="row g-4 mb-5">
            <div class="col-12 col-sm-6 col-lg-3">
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
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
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
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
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
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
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
            </div>
        </div>

        <div class="row g-4">
            <!-- INFO LENGKAP -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle-fill text-primary"></i> Pusat Informasi Akademik
                        </h5>
                        <p class="text-muted mb-4" style="line-height: 1.8;">
                            Melalui portal ini, kamu dapat dengan mudah mengakses semua kebutuhan belajar digitalmu. 
                            Jangan lupa untuk secara rutin mengecek <strong>Materi</strong> terbaru, mengumpulkan <strong>Tugas</strong> sebelum tenggat waktu, serta melihat <strong>Raport Digital</strong> kamu untuk memantau perkembangan nilai akademikmu.
                        </p>
                        
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-bell-fill text-warning fs-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Pengingat!</h6>
                                    <small class="text-muted">Pastikan kamu selalu mengecek jadwal kelas dan menyelesaikan tugas tepat waktu untuk menjaga poin karaktermu tetap tinggi.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 bg-light" style="border-radius: 1rem;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-4 text-uppercase text-muted" style="letter-spacing: 1px;">Akses Cepat</h6>
                        
                        <div class="d-grid gap-3">
                            <a href="<?= base_url('siswa/tugas') ?>" class="quick-action-card">
                                <i class="bi bi-pencil-square fs-3 text-primary mb-2 d-block"></i>
                                <span class="fw-semibold">Lihat Tugas</span>
                            </a>
                            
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

<?= view('layout/footer') ?>
