<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-journal-check text-primary me-2"></i> Penilaian Siswa</h3>
            <p class="text-muted mb-0">Pilih kelas dan mata pelajaran untuk mengisi nilai.</p>
        </div>
    </div>

    <div class="px-4">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="row">
            <?php if(empty($jadwal)): ?>
                <div class="col-12 text-center py-5">
                    <div class="text-muted"><i class="bi bi-inbox fs-1 d-block mb-3"></i> Belum ada jadwal mengajar yang ditugaskan kepada Anda.</div>
                </div>
            <?php else: ?>
                <?php foreach($jadwal as $j): ?>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                                    <i class="bi bi-book fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-0"><?= esc($j['nama_mapel']) ?></h5>
                                    <span class="badge bg-secondary mt-1">Kelas <?= esc($j['nama_kelas']) ?></span>
                                </div>
                            </div>
                            <p class="text-muted small">Kelola nilai harian, kuis, UTS, dan UAS untuk kelas ini.</p>
                            <a href="<?= base_url('guru/nilai/input/'.$j['id_kelas'].'/'.$j['id_mapel']) ?>" class="btn btn-outline-primary rounded-pill w-100">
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

