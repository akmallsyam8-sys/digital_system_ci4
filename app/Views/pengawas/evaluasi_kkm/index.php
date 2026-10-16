<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Evaluasi KKM Pengawas */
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
.stat-box {
    border-radius: 16px;
    border: none;
    background: #fff;
    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    overflow: hidden;
}
.stat-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    flex-shrink: 0;
}
.stat-indigo { background: rgba(79, 70, 229, 0.12); color: #4f46e5; }
.stat-emerald { background: rgba(16, 185, 129, 0.12); color: #10b981; }
.stat-rose { background: rgba(244, 63, 94, 0.12); color: #f43f5e; }
.stat-amber { background: rgba(245, 158, 11, 0.12); color: #f59e0b; }

.bidang-card {
    border: none;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: all 0.25s ease;
    overflow: hidden;
}
.bidang-card:hover {
    box-shadow: 0 8px 28px rgba(0,0,0,0.08);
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
@media print {
    .sidebar, .navbar, .btn, form, .page-header-card { display: none !important; }
    .content-wrapper { margin-left: 0 !important; padding: 0 !important; }
    .bidang-card { box-shadow: none !important; border: 1px solid #ccc !important; break-inside: avoid; margin-bottom: 20px !important; }
    .collapse { display: block !important; }
}
</style>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-bar-chart-steps me-1"></i> Evaluasi Akademik
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-award me-2"></i> Evaluasi Ketuntasan KKM Bidang Ilmu & Mapel
            </h3>
            <p class="mb-0 opacity-90">
                Analisis capaian ketuntasan santri per rumpun keilmuan dan mata pelajaran resmi rapor (Semester Aktif).
            </p>
        </div>
        <div style="z-index: 1;" class="d-flex flex-column align-items-md-end gap-2">
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-calendar-check text-primary me-1"></i>
                Tahun Ajaran: <?= esc($tahun_aktif['nama_tahun'] ?? $tahun_aktif['tahun'] ?? '-') ?> (Semester <?= esc($tahun_aktif['semester'] ?? '-') ?>)
            </span>
            <button onclick="window.print()" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-medium">
                <i class="bi bi-printer me-1"></i> Cetak Evaluasi
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FILTER TINGKATAN (LEVEL 3: EVALUASI KELAS) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <form action="" method="GET" class="row g-2 g-md-3 align-items-center">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-tag-fill text-primary me-1"></i> Rumpun Program
                        </label>
                        <select name="program" class="form-select rounded-pill" onchange="this.form.submit()">
                            <option value="">Semua Program (Gabungan)</option>
                            <?php foreach ($masterPrograms as $mp): ?>
                                <option value="<?= $mp['id'] ?>" <?= $filterProgram == $mp['id'] ? 'selected' : '' ?>>
                                    Program <?= esc($mp['nama_program']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-door-open-fill text-primary me-1"></i> Cakupan Evaluasi Kelas
                        </label>
                        <select name="kelas" class="form-select rounded-pill" onchange="this.form.submit()">
                            <option value="">
                                <?= !empty($programTerpilih) ? 'Semua Kelas (Program ' . esc($programTerpilih['nama_program']) . ')' : 'Semua Kelas (Seluruh Pesantren)' ?>
                            </option>
                            <?php foreach ($kelasList as $kls): ?>
                                <option value="<?= $kls['id'] ?>" <?= $filterKelas == $kls['id'] ? 'selected' : '' ?>>
                                    Kelas <?= esc($kls['nama_kelas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-md-4 text-md-end pt-md-4">
                        <span class="badge bg-light text-muted border rounded-pill px-3 py-2 small">
                            <i class="bi bi-info-circle text-primary me-1"></i>
                            Mode: <strong>
                                <?php if (!empty($kelasTerpilih)): ?>
                                    Kelas <?= esc($kelasTerpilih['nama_kelas']) ?><?= !empty($programTerpilih) ? ' (' . esc($programTerpilih['nama_program']) . ')' : '' ?>
                                <?php elseif (!empty($programTerpilih)): ?>
                                    Program <?= esc($programTerpilih['nama_program']) ?> (Semua Kelas)
                                <?php else: ?>
                                    Gabungan Seluruh Program
                                <?php endif; ?>
                            </strong>
                        </span>
                        <?php if (!empty($filterKelas) || !empty($filterProgram)): ?>
                            <a href="<?= base_url('pengawas/evaluasi_kkm') ?>" class="btn btn-sm btn-link text-decoration-none ms-2">
                                <i class="bi bi-x-circle me-1"></i> Reset ke Gabungan
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- 4 STAT BOXES GLOBAL -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Ketuntasan Global</small>
                            <h3 class="fw-bold mb-0 <?= $persentaseGlobal >= 75 ? 'text-success' : 'text-danger' ?>">
                                <?= $persentaseGlobal ?>%
                            </h3>
                            <small class="text-muted"><?= esc($totalEntitasTuntas) ?> / <?= esc($totalEntitasNilai) ?> lulus KKM</small>
                        </div>
                        <div class="stat-icon stat-emerald">
                            <i class="bi bi-pie-chart"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Rumpun Bidang Ilmu</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= count($bidangIlmuData) ?></h3>
                            <small class="text-muted">Rumpun keilmuan</small>
                        </div>
                        <div class="stat-icon stat-indigo">
                            <i class="bi bi-collection"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Bidang Terbaik</small>
                            <h5 class="fw-bold mb-0 text-success text-truncate" style="max-width: 140px;" title="<?= esc($bidangTerbaik['nama_bidang'] ?? '-') ?>">
                                <?= esc($bidangTerbaik['nama_bidang'] ?? '-') ?>
                            </h5>
                            <small class="text-muted"><?= esc($bidangTerbaik['persentase_tuntas'] ?? 0) ?>% Tuntas</small>
                        </div>
                        <div class="stat-icon stat-emerald">
                            <i class="bi bi-trophy"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Prioritas Peningkatan</small>
                            <h5 class="fw-bold mb-0 text-danger text-truncate" style="max-width: 140px;" title="<?= esc($bidangPerluPerhatian['nama_bidang'] ?? '-') ?>">
                                <?= esc($bidangPerluPerhatian['nama_bidang'] ?? '-') ?>
                            </h5>
                            <small class="text-muted"><?= esc($bidangPerluPerhatian['persentase_tuntas'] ?? 0) ?>% Tuntas</small>
                        </div>
                        <div class="stat-icon stat-rose">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DAFTAR KARTU BIDANG ILMU & BREAKDOWN MAPEL (LEVEL 1 & LEVEL 2) -->
        <?php if (empty($bidangIlmuData)): ?>
            <div class="card border-0 shadow-sm rounded-4 text-center py-5 bg-white mb-5">
                <div class="card-body">
                    <i class="bi bi-journal-x fs-1 d-block mb-3 text-muted opacity-50"></i>
                    <h5 class="fw-bold text-dark mb-1">Belum Ada Data Nilai Rapor</h5>
                    <p class="text-muted small mb-0">
                        Belum ditemukan data nilai santri yang terinput untuk mata pelajaran resmi rapor pada semester aktif ini.
                    </p>
                </div>
            </div>
        <?php else: ?>
            <!-- HEADING CARD -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-body p-3 p-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-diagram-3-fill text-primary me-2"></i> Peta Mutu per Rumpun Bidang Ilmu & Mata Pelajaran
                            </h6>
                            <?php if (!empty($programTerpilih)): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-semibold">
                                    <i class="bi bi-tag-fill me-1"></i> Program <?= esc($programTerpilih['nama_program']) ?>
                                </span>
                            <?php else: ?>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1 fw-semibold">
                                    <i class="bi bi-grid-fill me-1"></i> Semua Program (Gabungan)
                                </span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">Klik bidang ilmu untuk membuka rincian mata pelajaran</small>
                    </div>
                    <div>
                        <span class="badge bg-light text-muted border rounded-pill px-3 py-2 small">
                            <i class="bi bi-collection me-1 text-primary"></i> <?= count($bidangIlmuData) ?> Rumpun Ilmu
                        </span>
                    </div>
                </div>
            </div>

            <!-- ACCORDION LIST BIDANG ILMU -->
            <div class="accordion d-flex flex-column gap-3 mb-5" id="accordionBidangIlmu">
                <?php foreach ($bidangIlmuData as $idx => $bi): ?>
                <?php 
                    $pct = (float)$bi['persentase_tuntas'];
                    $badgeClass = 'bg-success';
                    $badgeText = 'Tuntas Sangat Baik';
                    $progressColor = 'bg-success';

                    if ($pct < 70) {
                        $badgeClass = 'bg-danger';
                        $badgeText = 'Perlu Peningkatan';
                        $progressColor = 'bg-danger';
                    } elseif ($pct < 85) {
                        $badgeClass = 'bg-warning text-dark';
                        $badgeText = 'Waspada / Pantau';
                        $progressColor = 'bg-warning';
                    }

                    $idCollapse = 'collapse_bidang_' . $idx;
                    $mapelList = $mapelDetailData[$bi['id_bidang_ilmu']] ?? [];
                ?>
                <div class="card bidang-card">
                    <!-- HEADER KARTU BIDANG ILMU (LEVEL 1) -->
                    <div class="card-body p-4">
                        <div class="row g-3 align-items-center">
                            <div class="col-12 col-md-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 46px; height: 46px; font-size: 1.1rem;">
                                        <?= strtoupper(substr($bi['nama_bidang'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-1"><?= esc($bi['nama_bidang']) ?></h5>
                                        <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-1 fw-semibold small">
                                            <?= $badgeText ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-5">
                                <div class="mb-1 d-flex justify-content-between align-items-center">
                                    <span class="small fw-semibold text-muted">Ketuntasan KKM:</span>
                                    <span class="fw-bold <?= $pct >= 75 ? 'text-success' : 'text-danger' ?>">
                                        <?= $pct ?>% (<?= esc($bi['total_tuntas']) ?> dari <?= esc($bi['total_santri_nilai']) ?> santri)
                                    </span>
                                </div>
                                <div class="progress rounded-pill bg-light" style="height: 10px;">
                                    <div class="progress-bar <?= $progressColor ?>" role="progressbar" style="width: <?= $pct ?>%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1 text-muted" style="font-size: 0.75rem;">
                                    <span>Rata-rata Nilai: <strong><?= esc($bi['rata_rata_nilai']) ?></strong></span>
                                    <span>Ambang KKM: <strong><?= esc($bi['rata_rata_kkm']) ?></strong></span>
                                </div>
                            </div>

                            <div class="col-12 col-md-3 text-md-end">
                                <button class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-medium shadow-sm collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $idCollapse ?>" aria-expanded="false">
                                    <i class="bi bi-chevron-down me-1"></i> Rincian Mapel (<?= count($mapelList) ?>)
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ACCORDION DETAIL MATA PELAJARAN (LEVEL 2) -->
                    <div id="<?= $idCollapse ?>" class="collapse" data-bs-parent="#accordionBidangIlmu">
                        <div class="card-footer bg-light bg-opacity-50 p-0 border-top">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4 py-3 text-muted small fw-semibold" style="width: 50px;">NO</th>
                                            <th class="py-3 text-muted small fw-semibold">MATA PELAJARAN</th>
                                            <th class="text-center py-3 text-muted small fw-semibold" style="width: 100px;">STANDAR KKM</th>
                                            <th class="text-center py-3 text-muted small fw-semibold" style="width: 110px;">RATA-RATA NILAI</th>
                                            <th class="text-center py-3 text-success small fw-semibold" style="width: 120px;">TUNTAS (&ge; KKM)</th>
                                            <th class="text-center py-3 text-danger small fw-semibold" style="width: 120px;">BELUM TUNTAS</th>
                                            <th class="pe-4 py-3 text-center text-muted small fw-semibold" style="width: 180px;">% KETUNTASAN</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($mapelList)): ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted small">
                                                    Belum ada rincian mata pelajaran untuk rumpun ini.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php $noM = 1; foreach ($mapelList as $m): ?>
                                            <?php 
                                                $pctM = (float)$m['persentase_tuntas'];
                                                $isPrioritas = ($pctM < 70);
                                            ?>
                                            <tr class="<?= $isPrioritas ? 'table-danger bg-opacity-25' : '' ?>">
                                                <td class="ps-4 text-muted small fw-medium"><?= $noM++ ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= esc($m['nama_mapel']) ?></div>
                                                    <?php if (!empty($m['kode_mapel'])): ?>
                                                        <small class="text-muted">Kode: <?= esc($m['kode_mapel']) ?></small>
                                                    <?php endif; ?>
                                                    <?php if ($isPrioritas): ?>
                                                        <span class="badge bg-danger rounded-pill px-2 py-1 ms-1 fw-bold" style="font-size: 0.68rem;">
                                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Prioritas Remedial
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-semibold">
                                                        <?= esc($m['kkm']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center fw-bold text-dark">
                                                    <?= esc($m['rata_rata_nilai']) ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold">
                                                        <?= esc($m['total_tuntas']) ?> Santri
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <?php if ($m['total_belum_tuntas'] > 0): ?>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-bold">
                                                            <?= esc($m['total_belum_tuntas']) ?> Santri
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted small">0</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="pe-4 text-center">
                                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                                        <div class="progress rounded-pill flex-grow-1" style="height: 6px; max-width: 80px;">
                                                            <div class="progress-bar <?= $pctM >= 75 ? 'bg-success' : ($pctM >= 60 ? 'bg-warning' : 'bg-danger') ?>" style="width: <?= $pctM ?>%"></div>
                                                        </div>
                                                        <span class="fw-bold small <?= $pctM >= 75 ? 'text-success' : 'text-danger' ?>">
                                                            <?= $pctM ?>%
                                                        </span>
                                                    </div>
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
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<?= view('layout/footer') ?>
