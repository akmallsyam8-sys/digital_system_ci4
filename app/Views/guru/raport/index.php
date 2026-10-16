<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-file-earmark-medical me-1"></i> E-Raport Siswa
                </span>
                <h3 class="page-title text-white mb-2">E-Raport Siswa</h3>
                <p class="page-subtitle text-white-50 mb-0">Pilih kelas yang Anda ajar untuk melihat dan mencetak E-Raport siswa.</p>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="row g-3 g-md-4">
            <?php if(empty($kelas)): ?>
                <div class="col-12 text-center py-5">
                    <div class="card border-0 shadow-sm rounded-4 p-5 bg-white text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary"></i> Belum ada kelas yang ditugaskan kepada Anda pada tahun ajaran ini.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach($kelas as $k): ?>
                <div class="col-12 col-sm-6 col-lg-4 mb-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white hover-shadow transition">
                        <div class="card-body p-4 text-center">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                <i class="bi bi-diagram-3 fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1"><?= esc($k['nama_kelas']) ?></h5>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1 mb-3">Tingkat <?= esc($k['tingkat']) ?></span>
                            
                            <a href="<?= base_url('guru/raport/siswa/'.$k['id']) ?>" class="btn btn-primary rounded-pill w-100 py-2 shadow-sm d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-people"></i> Lihat Siswa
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

