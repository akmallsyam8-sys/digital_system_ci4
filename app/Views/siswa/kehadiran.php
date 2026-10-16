<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-person-check text-primary me-2"></i> Rekap Kehadiran</h3>
            <p class="text-muted mb-0">Lihat persentase kehadiran Anda pada setiap mata pelajaran.</p>
        </div>
    </div>

    <div class="px-4">
        <?php if(!isset($tahun_aktif) || !$tahun_aktif): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> Belum ada Tahun Ajaran yang aktif.</div>
        <?php else: ?>
            <div class="alert alert-info border-0 shadow-sm rounded-3">
                <i class="bi bi-info-circle-fill me-2"></i> Menampilkan rekap kehadiran untuk Tahun Ajaran: <strong><?= esc($tahun_aktif['nama_tahun']) ?> (<?= esc($tahun_aktif['semester']) ?>)</strong>
            </div>
            
            <div class="row g-4 mb-5">
                <?php foreach ($rekap as $r): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 glass-panel">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary mb-1"><?= esc($r['nama_mapel']) ?></h5>
                            <p class="card-text text-muted small border-bottom pb-2 mb-3"><i class="bi bi-person-video3 me-1"></i> <?= esc($r['nama_guru']) ?></p>
                            
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <span class="text-muted small">Persentase Kehadiran</span>
                                <span class="badge <?= $r['statistik']['Persentase'] >= 75 ? 'bg-success' : 'bg-danger' ?> rounded-pill">
                                    <?= $r['statistik']['Persentase'] ?>%
                                </span>
                            </div>
                            <div class="progress mb-4" style="height: 8px;">
                                <div class="progress-bar <?= $r['statistik']['Persentase'] >= 75 ? 'bg-success' : 'bg-danger' ?>" role="progressbar" style="width: <?= $r['statistik']['Persentase'] ?>%;"></div>
                            </div>
                            
                            <div class="row text-center g-1 small">
                                <div class="col">
                                    <div class="border rounded p-1">
                                        <div class="fw-bold text-success"><?= $r['statistik']['Hadir'] ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">Hadir</div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="border rounded p-1">
                                        <div class="fw-bold text-warning"><?= $r['statistik']['Izin'] ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">Izin</div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="border rounded p-1">
                                        <div class="fw-bold text-info"><?= $r['statistik']['Sakit'] ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">Sakit</div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="border rounded p-1">
                                        <div class="fw-bold text-secondary"><?= $r['statistik']['Pulang'] ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">Pulang</div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="border rounded p-1">
                                        <div class="fw-bold text-danger"><?= $r['statistik']['Alpa'] ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;">Alpa</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if(empty($rekap)): ?>
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-calendar-x fs-1 text-light mb-3 d-block"></i>
                    Belum ada kelas/jadwal untuk Anda di semester ini.
                </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= view('layout/footer') ?>

