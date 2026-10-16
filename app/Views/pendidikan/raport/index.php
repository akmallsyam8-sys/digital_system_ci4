<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<style>
.kelas-raport-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    border-radius: 14px;
}
.kelas-raport-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
}

@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .raport-header h3 {
        font-size: 1.25rem !important;
    }
    .raport-header p {
        font-size: 0.82rem !important;
    }
    .kelas-raport-card .card-body {
        padding: 1.25rem 1rem !important;
    }
    .kelas-icon-box {
        width: 56px !important;
        height: 56px !important;
    }
    .kelas-icon-box i {
        font-size: 1.75rem !important;
    }
    .kelas-raport-card h4 {
        font-size: 1.15rem !important;
    }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-file-earmark-medical me-2"></i> E-Raport Siswa</h3>
            <p>Pilih kelas untuk melihat dan mencetak E-Raport digital.</p>
        </div>
        <div class="d-none d-sm-block">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-journal-check me-1"></i> Penilaian
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="row g-3 g-md-4 mb-4">
            <?php if(empty($kelas)): ?>
                <div class="col-12 text-center py-5">
                    <div class="text-muted"><i class="bi bi-inbox fs-1 d-block mb-3"></i> Belum ada kelas yang terdaftar pada tahun ajaran aktif ini.</div>
                </div>
            <?php else: ?>
                <?php foreach($kelas as $k): ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 bg-white kelas-raport-card">
                        <div class="card-body p-4 text-center d-flex flex-column justify-content-between">
                            <div>
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3 kelas-icon-box" style="width: 72px; height: 72px;">
                                    <i class="bi bi-diagram-3 fs-2"></i>
                                </div>
                                <h4 class="fw-bold text-dark mb-1"><?= esc($k['nama_kelas']) ?></h4>
                                <p class="text-muted small mb-3">Tingkat <?= esc($k['tingkat']) ?></p>
                            </div>
                            
                            <a href="<?= base_url('pendidikan/raport/siswa/'.$k['id']) ?>" class="btn btn-primary rounded-pill w-100 shadow-sm mt-2">
                                <i class="bi bi-people me-1"></i> Buka Kelas
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= view('layout/footer') ?>

