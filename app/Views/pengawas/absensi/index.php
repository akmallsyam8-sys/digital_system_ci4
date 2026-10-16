<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Pengawas Absensi */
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
.kegiatan-card {
    border: none;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    overflow: hidden;
}
.kegiatan-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(67, 56, 202, 0.12);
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
}
</style>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-calendar2-week me-1"></i> Kegiatan Guru
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-card-checklist me-2"></i> Input Presensi Kegiatan
            </h3>
            <p class="mb-0 opacity-90">
                Pilih kegiatan yang dijadwalkan hari ini untuk mengisi daftar kehadiran guru pembinaan.
            </p>
        </div>
        <div style="z-index: 1;" class="d-flex flex-column align-items-md-end gap-1">
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-calendar3 text-primary me-1"></i> <?= esc($hariIni) ?>, <?= date('d M Y', strtotime($tanggal)) ?>
            </span>
            <a href="<?= base_url('pengawas/kegiatan') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-medium mt-1">
                <i class="bi bi-gear me-1"></i> Master Kegiatan
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div><?= session()->getFlashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <div class="row g-3 g-md-4 mb-5">
            <?php if (empty($kegiatans)): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 text-center py-5 bg-white">
                        <div class="card-body">
                            <div class="bg-light rounded-circle d-inline-flex p-4 text-muted mb-3">
                                <i class="bi bi-calendar-x fs-1 opacity-50"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Tidak Ada Kegiatan Hari Ini</h5>
                            <p class="text-muted small mb-3">Belum ada agenda kegiatan pengawasan yang terjadwal untuk hari <strong><?= esc($hariIni) ?></strong>.</p>
                            <a href="<?= base_url('pengawas/kegiatan') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm fw-medium">
                                <i class="bi bi-calendar-plus me-1"></i> Kelola Jadwal Kegiatan
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($kegiatans as $k): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card kegiatan-card h-100">
                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">
                                            <i class="bi bi-clock me-1"></i> <?= substr($k['jam_mulai'], 0, 5) ?> - <?= substr($k['jam_selesai'], 0, 5) ?> WIB
                                        </span>
                                        <span class="badge bg-light text-muted rounded-pill px-2 py-1 border small">
                                            <?= esc($k['hari']) ?>
                                        </span>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2"><?= esc($k['nama_kegiatan']) ?></h5>
                                    <p class="text-muted small mb-4">
                                        Kegiatan rutin terjadwal pembinaan dan evaluasi guru.
                                    </p>
                                </div>
                                
                                <div>
                                    <a href="<?= base_url('pengawas/absensi/input/' . $k['id']) ?>" class="btn btn-primary w-100 rounded-pill fw-medium shadow-sm py-2">
                                        <i class="bi bi-pencil-square me-1"></i> Mulai Presensi
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>
