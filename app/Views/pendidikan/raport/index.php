<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-file-earmark-medical text-primary me-2"></i> E-Raport Siswa</h3>
            <p class="text-muted mb-0">Pilih kelas yang Anda ajar untuk melihat dan mencetak E-Raport.</p>
        </div>
    </div>

    <div class="px-4">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="row">
            <?php if(empty($kelas)): ?>
                <div class="col-12 text-center py-5">
                    <div class="text-muted"><i class="bi bi-inbox fs-1 d-block mb-3"></i> Belum ada kelas yang ditugaskan kepada Anda pada tahun ajaran ini.</div>
                </div>
            <?php else: ?>
                <?php foreach($kelas as $k): ?>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                        <div class="card-body p-4 text-center">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-diagram-3 fs-1"></i>
                            </div>
                            <h4 class="fw-bold text-dark mb-1"><?= esc($k['nama_kelas']) ?></h4>
                            <p class="text-muted small mb-4">Tingkat <?= esc($k['tingkat']) ?></p>
                            
                            <a href="<?= base_url('pendidikan/raport/siswa/'.$k['id']) ?>" class="btn btn-primary rounded-pill w-100 shadow-sm">
                                <i class="bi bi-people me-1"></i> Lihat Siswa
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

