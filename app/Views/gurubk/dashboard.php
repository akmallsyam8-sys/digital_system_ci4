<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-speedometer2 text-primary me-2"></i> Dashboard Guru BK</h3>
            <p class="text-muted mb-0">Selamat datang, <span class="fw-bold"><?= session('nama') ?></span>.</p>
        </div>
        <div class="text-end text-muted small fw-medium">
            <i class="bi bi-calendar-event text-primary"></i> <?= date('d M Y') ?>
        </div>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center me-4" style="width: 60px; height: 60px;">
                        <i class="bi bi-people-fill fs-2"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1 fw-semibold">Total Siswa</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= $totalSiswa ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center me-4" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-check fs-2"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1 fw-semibold">Hadir Hari Ini</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= $hadir ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex justify-content-center align-items-center me-4" style="width: 60px; height: 60px;">
                        <i class="bi bi-person-x fs-2"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1 fw-semibold">Belum Hadir</p>
                        <h2 class="fw-bold mb-0 text-dark"><?= $absen ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 glass-panel p-4 text-center">
                <img src="<?= base_url('images/monitor_attendance.svg') ?>" alt="Monitoring" class="img-fluid mx-auto mb-3 opacity-75" style="max-height: 200px; display:block" onerror="this.style.display='none'">
                <h4 class="fw-bold text-dark">Pantau Absensi Siswa (RFID)</h4>
                <p class="text-muted mb-4">Pastikan tingkat kehadiran siswa selalu terpantau. Anda dapat melihat log harian absensi siswa yang masuk melalui mesin tap RFID.</p>
                <a href="<?= base_url('gurubk/presensi') ?>" class="btn btn-elegant shadow-sm px-4 py-2 rounded-3">
                    <i class="bi bi-search me-1"></i> Lihat Data Presensi
                </a>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>

