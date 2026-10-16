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
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-journal-check me-2"></i> Penilaian Siswa</h3>
            <p>Pilih kelas dan mata pelajaran untuk mengisi serta mengelola nilai siswa.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-collection me-1"></i> <?= count($jadwal) ?> Kelas
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="row g-3">
            <?php if(empty($jadwal)): ?>
                <div class="col-12 text-center py-5">
                    <div class="text-muted"><i class="bi bi-inbox fs-1 d-block mb-3"></i> Belum ada jadwal mengajar yang ditugaskan kepada Anda.</div>
                </div>
            <?php else: ?>
                <?php foreach($jadwal as $j): ?>
                <div class="col-12 col-md-6 col-lg-4 mb-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="bi bi-book fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0"><?= esc($j['nama_mapel']) ?></h5>
                                        <span class="badge bg-light text-dark border mt-1">Kelas <?= esc($j['nama_kelas']) ?></span>
                                    </div>
                                </div>
                                <p class="text-muted small">Kelola nilai harian, kuis, tugas, PTS, dan PAS/UAS untuk kelas ini.</p>
                            </div>
                            <a href="<?= base_url('guru/nilai/input/'.$j['id_kelas'].'/'.$j['id_mapel']) ?>" class="btn btn-outline-primary rounded-pill w-100 fw-semibold mt-2">
                                <i class="bi bi-pencil-square me-1"></i> Input Nilai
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

