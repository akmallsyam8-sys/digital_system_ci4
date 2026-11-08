<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-binoculars-fill me-2"></i> Monitoring Imtihan Nihai</h3>
            <p>Pengawasan progres penginputan nilai ujian akhir santri oleh guru penguji dan kepatuhan batas waktu.</p>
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
        <!-- STATS CARDS -->
        <?php
            $total_exams = count($monitoring);
            $completed_exams = 0;
            $pending_exams = 0;

            foreach ($monitoring as $m) {
                $pct = $m['total_peserta'] > 0 ? round(($m['total_dinilai'] / $m['total_peserta']) * 100) : 0;
                if ($pct >= 100) {
                    $completed_exams++;
                } else {
                    $pending_exams++;
                }
            }
        ?>
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-3 d-flex flex-row align-items-center gap-3">
                    <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-calendar3 fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Agenda Periode</div>
                        <div class="fs-4 fw-bold text-dark"><?= count($periode) ?> Agenda</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-3 d-flex flex-row align-items-center gap-3">
                    <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info rounded-3 p-3">
                        <i class="bi bi-journal-check fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Mata Ujian</div>
                        <div class="fs-4 fw-bold text-dark"><?= $total_exams ?> Ujian</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-3 d-flex flex-row align-items-center gap-3">
                    <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-check2-circle fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Penilaian Selesai 100%</div>
                        <div class="fs-4 fw-bold text-success"><?= $completed_exams ?> Ujian</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-3 d-flex flex-row align-items-center gap-3">
                    <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-hourglass-split fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Belum Tuntas</div>
                        <div class="fs-4 fw-bold text-warning"><?= $pending_exams ?> Ujian</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL MONITORING PROGRESS GURU -->
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-5">
            <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Daftar Mata Ujian & Kepatuhan Guru Penguji</h5>
                    <p class="text-muted small mb-0">Pantau guru yang belum menyelesaikan penginputan nilai santri.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Mata Ujian & Program</th>
                            <th>Guru Penguji</th>
                            <th class="text-center">Status Agenda</th>
                            <th style="min-width: 180px;">Progres Penilaian</th>
                            <th class="text-center">Status Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($monitoring)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Belum ada mata ujian Nihai yang tercatat pada semester/tahun ajaran aktif ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($monitoring as $idx => $m): ?>
                                <?php
                                    $pct = $m['total_peserta'] > 0 ? round(($m['total_dinilai'] / $m['total_peserta']) * 100) : 0;
                                ?>
                                <tr>
                                    <td class="text-center text-muted fw-bold"><?= $idx + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($m['nama_ujian']) ?></div>
                                        <div class="text-muted small">
                                            <span class="badge bg-light text-secondary border"><?= esc($m['nama_program']) ?></span>
                                            <?= esc($m['nama_periode']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= esc($m['nama_guru']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($m['status_periode'] === 'Aktif'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-1">
                                                <i class="bi bi-unlock-fill me-1"></i> Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border rounded-pill px-3 py-1">
                                                <i class="bi bi-lock-fill me-1"></i> Selesai
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-between text-muted small mb-1">
                                            <span><?= $m['total_dinilai'] ?> dari <?= $m['total_peserta'] ?> Santri</span>
                                            <span class="fw-bold <?= $pct >= 100 ? 'text-success' : 'text-primary' ?>"><?= $pct ?>%</span>
                                        </div>
                                        <div class="progress rounded-pill" style="height: 7px;">
                                            <div class="progress-bar <?= $pct >= 100 ? 'bg-success' : 'bg-primary' ?>" style="width: <?= $pct ?>%"></div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($pct >= 100): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-1 fw-semibold">
                                                <i class="bi bi-check-circle me-1"></i> Tuntas
                                            </span>
                                        <?php elseif ($m['status_periode'] === 'Selesai'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-semibold">
                                                <i class="bi bi-lock-fill me-1"></i> Belum Selesai (Terkunci)
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle rounded-pill px-3 py-1 fw-semibold">
                                                <i class="bi bi-hourglass-split me-1"></i> Berlangsung
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>
