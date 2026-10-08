<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-card-checklist text-primary me-2"></i> Pilih Kegiatan untuk Diabsen</h3>
            <p class="text-muted mb-0">Hari ini: <strong><?= $hariIni ?>, <?= date('d M Y', strtotime($tanggal)) ?></strong></p>
        </div>
        <a href="<?= base_url('pengawas/kegiatan') ?>" class="btn btn-outline-primary rounded-pill">
            <i class="bi bi-calendar-event me-1"></i> Kelola Master
        </a>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php if (empty($kegiatans)): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                        <h5 class="mt-3 text-dark fw-bold">Tidak Ada Kegiatan Hari Ini</h5>
                        <p class="text-muted">Jadwal kegiatan untuk hari <?= $hariIni ?> masih kosong.</p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($kegiatans as $k): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2">
                                    <i class="bi bi-clock me-1"></i> <?= substr($k['jam_mulai'],0,5) ?> - <?= substr($k['jam_selesai'],0,5) ?>
                                </div>
                            </div>
                            <h5 class="fw-bold text-dark mb-2"><?= $k['nama_kegiatan'] ?></h5>
                            <p class="text-muted small mb-4">Kegiatan hari <?= $k['hari'] ?>.</p>
                            
                            <a href="<?= base_url('pengawas/absensi/input/' . $k['id']) ?>" class="btn btn-primary w-100 rounded-pill fw-medium">
                                <i class="bi bi-list-check me-1"></i> Mulai Absen
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
.hover-lift { transition: transform 0.2s, box-shadow 0.2s; }
.hover-lift:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important; }
</style>

<?= view('layout/footer') ?>

