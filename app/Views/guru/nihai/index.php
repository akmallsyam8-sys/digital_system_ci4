<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-award-fill me-2"></i> Penilaian Ujian Nihai (Akhir)</h3>
            <p>Daftar mata ujian kelulusan tingkat akhir yang ditugaskan kepada Anda sebagai Guru Penguji.</p>
        </div>
        <div>
            <?php if ($tahun_aktif): ?>
                <span class="badge bg-white bg-opacity-25 text-white border border-white-subtle px-3 py-2 rounded-pill fs-6">
                    <i class="bi bi-calendar-check me-1"></i> <?= esc($tahun_aktif['nama_tahun']) ?> (<?= esc($tahun_aktif['semester']) ?>)
                </span>
            <?php endif; ?>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FLASH MESSAGES -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('success') ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <!-- GRID DAFTAR UJIAN GURU -->
        <div class="row g-4">
            <?php if (empty($ujian)): ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 bg-white p-5 text-center">
                        <i class="bi bi-clipboard-x display-4 text-muted mb-3 opacity-50"></i>
                        <h5 class="fw-bold text-dark">Belum Ada Tugas Penguji Nihai</h5>
                        <p class="text-muted small mb-0">
                            Saat ini belum ada mata ujian Nihai yang ditugaskan kepada akun Anda pada tahun ajaran aktif ini (<?= esc($tahun_aktif['nama_tahun'] ?? '-') ?> - <?= esc($tahun_aktif['semester'] ?? '-') ?>).
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($ujian as $u): ?>
                    <?php
                        $is_locked = ($u['status_periode'] === 'Selesai');
                        $pct_completed = $u['total_peserta'] > 0 ? round(($u['total_dinilai'] / $u['total_peserta']) * 100) : 0;
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100 d-flex flex-column overflow-hidden transition-all">
                            <div class="card-header bg-white p-4 border-0 pb-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-semibold">
                                        <?= esc($u['nama_program']) ?>
                                    </span>
                                    <?php if ($is_locked): ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill">
                                            <i class="bi bi-lock-fill me-1"></i> Terkunci (Selesai)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill">
                                            <i class="bi bi-unlock-fill me-1"></i> Terbuka (Aktif)
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <h5 class="fw-bold text-dark mb-1"><?= esc($u['nama_ujian']) ?></h5>
                                <?php if (!empty($u['nama_ujian_arab'])): ?>
                                    <div class="text-primary font-arabic mb-2" dir="rtl" style="font-size: 1.15rem;"><?= esc($u['nama_ujian_arab']) ?></div>
                                <?php endif; ?>
                                <div class="text-muted small">
                                    <i class="bi bi-calendar-event me-1"></i> <?= esc($u['nama_periode']) ?>
                                </div>
                            </div>

                            <div class="card-body p-4 pt-3 flex-grow-1">
                                <!-- STATUS PENILAIAN INFO -->
                                <div class="p-2 px-3 bg-light rounded-3 mb-3 small d-flex justify-content-between align-items-center">
                                    <span class="text-muted"><i class="bi bi-shield-check me-1"></i> Status Penilaian:</span>
                                    <span class="fw-bold <?= $is_locked ? 'text-danger' : 'text-success' ?>">
                                        <?= $is_locked ? 'Ditutup / Terkunci' : 'Terbuka untuk Dinilai' ?>
                                    </span>
                                </div>

                                <!-- PROGRESS PENILAIAN -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between text-muted small fw-semibold mb-1">
                                        <span>Progres Penilaian</span>
                                        <span><?= $u['total_dinilai'] ?> / <?= $u['total_peserta'] ?> Santri</span>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 8px;">
                                        <div class="progress-bar <?= $pct_completed >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $pct_completed ?>%"></div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center text-muted small">
                                    <span><i class="bi bi-sliders me-1"></i> Kriteria: <strong><?= $u['total_kriteria'] ?> Kriteria</strong></span>
                                    <span><i class="bi bi-award me-1"></i> KKM: <strong><?= number_format($u['kkm'], 0) ?></strong></span>
                                </div>
                            </div>

                            <div class="card-footer bg-light p-3 border-0 d-flex gap-2">
                                <a href="<?= base_url('guru/nihai/kriteria/' . $u['id']) ?>" class="btn btn-outline-secondary rounded-pill flex-grow-1 small py-2 fw-semibold">
                                    <i class="bi bi-gear me-1"></i> Atur Bobot
                                </a>
                                <a href="<?= base_url('guru/nihai/input/' . $u['id']) ?>" class="btn btn-primary rounded-pill flex-grow-1 small py-2 fw-semibold">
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
