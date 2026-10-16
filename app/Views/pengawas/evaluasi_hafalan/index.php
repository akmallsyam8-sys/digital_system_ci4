<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Evaluasi Hafalan Pengawas */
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
.stat-sky { background: rgba(14, 165, 233, 0.12); color: #0284c7; }
.stat-amber { background: rgba(245, 158, 11, 0.12); color: #f59e0b; }
.stat-rose { background: rgba(244, 63, 94, 0.12); color: #f43f5e; }

.evaluasi-card {
    border: none;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: all 0.25s ease;
    overflow: hidden;
}
.evaluasi-card:hover {
    box-shadow: 0 8px 28px rgba(0,0,0,0.08);
}

.table-card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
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
    .evaluasi-card, .table-card { box-shadow: none !important; border: 1px solid #ccc !important; break-inside: avoid; margin-bottom: 20px !important; }
}
</style>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-book-half me-1"></i> Evaluasi Pembelajaran
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-mortarboard-fill me-2"></i> Evaluasi & Capaian Hafalan Santri
            </h3>
            <p class="mb-0 opacity-90">
                Monitoring persentase ketercapaian target hafalan Al-Qur'an dan kitab (Gabungan & per Rumpun Program).
            </p>
        </div>
        <div style="z-index: 1;" class="d-flex flex-column align-items-md-end gap-2">
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-calendar-check text-primary me-1"></i>
                Tahun Ajaran: <?= esc($tahun_aktif['nama_tahun'] ?? $tahun_aktif['tahun'] ?? '-') ?> (Semester <?= esc($tahun_aktif['semester'] ?? '-') ?>)
            </span>
            <button onclick="window.print()" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-medium">
                <i class="bi bi-printer me-1"></i> Cetak Laporan Evaluasi
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FILTER CARD (PROGRAM, KELAS, JENIS HAFALAN, SEARCH) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <form action="" method="GET" class="row g-2 g-md-3 align-items-end">
                    <div class="col-12 col-md-3">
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

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-door-open-fill text-primary me-1"></i> Filter Kelas
                        </label>
                        <select name="kelas" class="form-select rounded-pill" onchange="this.form.submit()">
                            <option value="">
                                <?= !empty($programTerpilih) ? 'Semua Kelas (Program ' . esc($programTerpilih['nama_program']) . ')' : 'Semua Kelas (Pesantren)' ?>
                            </option>
                            <?php foreach ($kelasList as $kls): ?>
                                <option value="<?= $kls['id'] ?>" <?= $filterKelas == $kls['id'] ? 'selected' : '' ?>>
                                    Kelas <?= esc($kls['nama_kelas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-journal-bookmark-fill text-primary me-1"></i> Jenis Hafalan
                        </label>
                        <select name="jenis" class="form-select rounded-pill" onchange="this.form.submit()">
                            <option value="">Semua Target (Gabungan)</option>
                            <?php foreach ($masterJenisHafalan as $mj): ?>
                                <option value="<?= $mj['id'] ?>" <?= $filterJenis == $mj['id'] ? 'selected' : '' ?>>
                                    <?= esc($mj['nama_jenis']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-search text-primary me-1"></i> Cari Santri
                        </label>
                        <div class="input-group">
                            <input type="text" name="q" value="<?= esc($filterKeyword ?? '') ?>" class="form-control rounded-start-pill py-2" placeholder="Nama atau NIS...">
                            <button type="submit" class="btn btn-primary rounded-end-pill px-3 shadow-sm">
                                <i class="bi bi-funnel-fill"></i>
                            </button>
                            <?php if (!empty($filterProgram) || !empty($filterKelas) || !empty($filterJenis) || !empty($filterKeyword)): ?>
                                <a href="<?= base_url('pengawas/evaluasi_hafalan') ?>" class="btn btn-light border rounded-pill ms-1 py-2 px-3" title="Reset ke Gabungan">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- MODE ANALITIK BADGE -->
                    <div class="col-12 d-flex justify-content-between align-items-center mt-3 pt-2 border-top flex-wrap gap-2">
                        <span class="badge bg-light text-muted border rounded-pill px-3 py-2 small">
                            <i class="bi bi-info-circle text-primary me-1"></i>
                            Cakupan Evaluasi: <strong>
                                <?php if (!empty($kelasTerpilih)): ?>
                                    Kelas <?= esc($kelasTerpilih['nama_kelas']) ?><?= !empty($programTerpilih) ? ' (' . esc($programTerpilih['nama_program']) . ')' : '' ?>
                                <?php elseif (!empty($programTerpilih)): ?>
                                    Program <?= esc($programTerpilih['nama_program']) ?> (Semua Kelas)
                                <?php else: ?>
                                    Gabungan Seluruh Program (Makro Pesantren)
                                <?php endif; ?>
                            </strong>
                        </span>
                        <small class="text-muted">
                            Total Santri Terdata: <strong><?= esc($totalSantri) ?> Orang</strong>
                        </small>
                    </div>
                </form>
            </div>
        </div>

        <!-- 4 STAT BOXES GLOBAL KETERCAPAIAN -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Rata-rata Capaian</small>
                            <h3 class="fw-bold mb-0 <?= $rataRataGlobal >= 75 ? 'text-success' : ($rataRataGlobal >= 40 ? 'text-warning' : 'text-danger') ?>">
                                <?= $rataRataGlobal ?>%
                            </h3>
                            <small class="text-muted">Ketercapaian seluruh santri</small>
                        </div>
                        <div class="stat-icon stat-indigo">
                            <i class="bi bi-pie-chart-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Khatam / Tuntas</small>
                            <h3 class="fw-bold mb-0 text-success"><?= esc($santriTuntas100) ?></h3>
                            <small class="text-muted">Capaian 100% target</small>
                        </div>
                        <div class="stat-icon stat-emerald">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Sedang Berjalan</small>
                            <h3 class="fw-bold mb-0 text-warning"><?= esc($santriSedangBerjalan) ?></h3>
                            <small class="text-muted">Progres 1% - 99%</small>
                        </div>
                        <div class="stat-icon stat-amber">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Belum Setoran</small>
                            <h3 class="fw-bold mb-0 text-danger"><?= esc($santriBelumSetor) ?></h3>
                            <small class="text-muted">Perlu dorongan & motivasi</small>
                        </div>
                        <div class="stat-icon stat-rose">
                            <i class="bi bi-exclamation-octagon-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BREAKDOWN TINGKAT PROGRAM (JIKA MEMILIH GABUNGAN) -->
        <?php if (empty($filterProgram)): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-diagram-3-fill text-primary me-2"></i> Perbandingan Ketercapaian Antar Program
                    </h6>
                    <small class="text-muted">Tinjauan agregasi capaian hafalan santri per rumpun program pendidikan</small>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="row g-3">
                    <?php foreach ($evaluasiProgram as $ep): ?>
                    <?php 
                        $pctProg = $ep['rata_rata_persen'];
                        $progColor = $pctProg >= 75 ? 'bg-success' : ($pctProg >= 40 ? 'bg-warning' : 'bg-primary');
                    ?>
                    <div class="col-12 col-md-4">
                        <div class="border rounded-4 p-3 bg-light bg-opacity-50 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark fs-6">Program <?= esc($ep['nama_program']) ?></span>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-bold">
                                    <?= esc($ep['total_santri']) ?> Santri
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small text-muted fw-semibold">Rata-rata Capaian:</span>
                                <span class="fw-bold <?= $pctProg >= 75 ? 'text-success' : ($pctProg >= 40 ? 'text-warning' : 'text-primary') ?>">
                                    <?= $pctProg ?>%
                                </span>
                            </div>
                            <div class="progress rounded-pill mb-3" style="height: 8px;">
                                <div class="progress-bar <?= $progColor ?>" role="progressbar" style="width: <?= $pctProg ?>%"></div>
                            </div>
                            <div class="d-flex justify-content-between text-muted small" style="font-size: 0.78rem;">
                                <span><i class="bi bi-check2 text-success me-1"></i> Khatam: <strong><?= esc($ep['santri_tuntas']) ?></strong></span>
                                <span><i class="bi bi-clock text-warning me-1"></i> Aktif: <strong><?= esc($ep['santri_aktif']) ?></strong></span>
                                <span><i class="bi bi-x text-danger me-1"></i> Belum: <strong><?= esc($ep['santri_nol']) ?></strong></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- KARTU STATISTIK PER JENIS HAFALAN (AL-QUR'AN, SAFINAH, AWAMIL, DLL) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-collection-fill text-indigo me-2"></i> Statistik per Jenis Hafalan / Kitab
                    </h6>
                    <small class="text-muted">Progres keseluruhan santri berdasarkan jenis kitab yang ditargetkan</small>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="row g-3">
                    <?php if (empty($evaluasiJenisHafalan)): ?>
                        <div class="col-12 text-center py-4 text-muted">
                            Belum ada master jenis hafalan yang terkonfigurasi.
                        </div>
                    <?php else: ?>
                        <?php foreach ($evaluasiJenisHafalan as $ej): ?>
                        <?php 
                            $pctJ = $ej['rata_rata_persen'];
                            $colorJ = $pctJ >= 75 ? 'bg-success' : ($pctJ >= 40 ? 'bg-warning' : 'bg-info');
                        ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="border rounded-4 p-3 h-100 bg-white shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold text-dark mb-0"><?= esc($ej['nama_jenis']) ?></h6>
                                    <span class="badge bg-light text-muted border rounded-pill px-2 py-1 small">
                                        <?= esc($ej['total_bagian']) ?> <?= esc($ej['satuan_besar']) ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small text-muted">Target per santri:</span>
                                    <span class="fw-semibold small text-dark"><?= esc($ej['target_maks_per_santri']) ?> <?= esc($ej['satuan_kecil']) ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small text-muted">Persentase Kolektif:</span>
                                    <span class="fw-bold <?= $pctJ >= 75 ? 'text-success' : ($pctJ >= 40 ? 'text-warning' : 'text-primary') ?>">
                                        <?= $pctJ ?>%
                                    </span>
                                </div>
                                <div class="progress rounded-pill mb-2" style="height: 8px;">
                                    <div class="progress-bar <?= $colorJ ?>" role="progressbar" style="width: <?= $pctJ ?>%"></div>
                                </div>
                                <div class="d-flex justify-content-between text-muted small" style="font-size: 0.76rem;">
                                    <span>Terselesaikan: <strong><?= number_format($ej['total_capaian_satuan'], 0, ',', '.') ?> <?= esc($ej['satuan_kecil']) ?></strong></span>
                                    <span>Khatam: <strong class="text-success"><?= esc($ej['santri_khatam']) ?> Santri</strong></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- TABEL REKAPITULASI PROGRES SELURUH SANTRI -->
        <div class="card table-card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-people-fill text-primary me-2"></i> Rekapitulasi Capaian Santri
                    </h6>
                    <small class="text-muted">Peringkat ketercapaian target hafalan seluruh santri (berdasarkan filter aktif)</small>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small fw-semibold" style="width: 50px;">NO</th>
                                <th class="py-3 text-muted small fw-semibold">NAMA SANTRI</th>
                                <th class="py-3 text-muted small fw-semibold">KELAS / PROGRAM</th>
                                <th class="py-3 text-muted small fw-semibold">RINCIAN CAPAIAN</th>
                                <th class="text-center py-3 text-muted small fw-semibold" style="width: 170px;">% KETERCAPAIAN</th>
                                <th class="pe-4 py-3 text-end text-muted small fw-semibold" style="width: 110px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($santriEvaluasi)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-person-x fs-1 d-block mb-2 text-muted opacity-50"></i>
                                        Tidak ditemukan data santri untuk kriteria yang dipilih.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($santriEvaluasi as $se): ?>
                                <?php 
                                    $pctS = $se['persentase'];
                                    $badgeS = $pctS >= 100 ? 'bg-success' : ($pctS >= 75 ? 'bg-primary' : ($pctS >= 40 ? 'bg-warning text-dark' : ($pctS > 0 ? 'bg-info text-dark' : 'bg-secondary')));
                                    $statusText = $pctS >= 100 ? 'Khatam' : ($pctS > 0 ? $pctS . '%' : 'Belum Mulai');
                                ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-medium"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($se['nama']) ?></div>
                                        <small class="text-muted">NIS: <?= esc($se['nis']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-1 border fw-semibold">
                                            <?= esc($se['nama_kelas'] ?? '-') ?>
                                        </span>
                                        <?php if (!empty($se['nama_program'])): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 ms-1 small" style="font-size: 0.75rem;">
                                                <?= esc($se['nama_program']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (empty($se['rincian_jenis'])): ?>
                                            <small class="text-muted fst-italic">Belum ada target jenis hafalan diatur</small>
                                        <?php else: ?>
                                            <div class="d-flex flex-wrap gap-1">
                                                <?php foreach ($se['rincian_jenis'] as $rj): ?>
                                                    <span class="badge bg-light text-dark border rounded-pill px-2 py-1 small" style="font-size: 0.72rem;">
                                                        <?= esc($rj['nama_jenis']) ?>: <strong><?= esc($rj['capaian']) ?>/<?= esc($rj['target']) ?></strong> (<?= esc($rj['persen']) ?>%)
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <div class="progress rounded-pill flex-grow-1" style="height: 7px; max-width: 75px;">
                                                <div class="progress-bar <?= $pctS >= 100 ? 'bg-success' : ($pctS >= 75 ? 'bg-primary' : ($pctS >= 40 ? 'bg-warning' : 'bg-info')) ?>" style="width: <?= $pctS ?>%"></div>
                                            </div>
                                            <span class="badge <?= $badgeS ?> rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.75rem;">
                                                <?= $statusText ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <button class="btn btn-sm btn-light rounded-pill px-3 fw-medium text-primary shadow-sm" onclick="showDetailSantri(<?= $se['id'] ?>)">
                                            <i class="bi bi-eye-fill me-1"></i> Rincian
                                        </button>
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
</div>

<!-- MODAL RINCIAN HAFALAN SANTRI (READ-ONLY) -->
<div class="modal fade" id="modalDetailSantri" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold" id="detailNamaSantri">-</h5>
                    <p class="text-muted small mb-0" id="detailInfoSantri">-</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="detailLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-muted small mt-2">Memuat progress hafalan santri...</p>
                </div>

                <div id="detailContent" style="display: none;">
                    <!-- Nav Tabs Bagian vs Riwayat -->
                    <ul class="nav nav-pills mb-3 gap-2" id="detailTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active rounded-pill px-3" data-bs-toggle="pill" data-bs-target="#tabProgressBagian" type="button">
                                <i class="bi bi-bar-chart-fill me-1"></i> Progress Target Bagian
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link rounded-pill px-3" data-bs-toggle="pill" data-bs-target="#tabRiwayatSetoran" type="button">
                                <i class="bi bi-clock-history me-1"></i> Riwayat Log Setoran (<span id="countSetoran">0</span>)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- TAB PROGRESS BAGIAN -->
                        <div class="tab-pane fade show active" id="tabProgressBagian">
                            <div id="containerBagianProgress"></div>
                        </div>

                        <!-- TAB RIWAYAT LOG SETORAN -->
                        <div class="tab-pane fade" id="tabRiwayatSetoran">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Bagian / Target</th>
                                            <th>Satuan Awal - Akhir</th>
                                            <th>Predikat</th>
                                            <th>Penyimak (Guru)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listLogSetoran"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
async function showDetailSantri(idSiswa) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetailSantri'));
    modal.show();

    document.getElementById('detailLoading').style.display = 'block';
    document.getElementById('detailContent').style.display = 'none';

    try {
        const res = await fetch('<?= base_url('pengawas/evaluasi_hafalan/detail_santri') ?>/' + idSiswa);
        const data = await res.json();

        if (data.status === 'success') {
            document.getElementById('detailNamaSantri').innerText = data.siswa.nama;
            document.getElementById('detailInfoSantri').innerText = 'NIS: ' + data.siswa.nis + ' • Kelas: ' + (data.siswa.nama_kelas || '-') + ' • Program: ' + (data.siswa.nama_program || '-');

            // Render Tab Progress Bagian
            const cont = document.getElementById('containerBagianProgress');
            cont.innerHTML = '';

            if (data.jenis_hafalan.length === 0) {
                cont.innerHTML = '<div class="text-center py-4 text-muted">Belum ada target kurikulum hafalan yang diatur untuk santri ini.</div>';
            } else {
                data.jenis_hafalan.forEach(j => {
                    const bagians = data.master_bagian_by_jenis[j.id] || [];
                    let htmlJ = `
                        <div class="border rounded-4 p-3 mb-3 bg-light bg-opacity-50">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-tag-fill text-primary me-1"></i> ${j.nama_jenis} (${bagians.length} ${j.satuan_besar || 'Bagian'})</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered bg-white align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 50px;">Urutan</th>
                                            <th>Nama ${j.satuan_besar || 'Bagian'}</th>
                                            <th style="width: 150px;">Capaian (${j.satuan_kecil || 'Hal'})</th>
                                            <th style="width: 140px;">Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                    `;

                    if (bagians.length === 0) {
                        htmlJ += `<tr><td colspan="4" class="text-center text-muted py-2">Belum ada daftar bagian.</td></tr>`;
                    } else {
                        bagians.forEach(b => {
                            const maxHal = Number(b.total_satuan_kecil);
                            const rawDisetor = Number(data.progress[b.id] || 0);
                            const disetor = rawDisetor > maxHal ? maxHal : rawDisetor;
                            const pct = maxHal > 0 ? Math.round((disetor / maxHal) * 100) : 0;
                            const bgP = pct === 100 ? 'bg-success' : 'bg-primary';

                            htmlJ += `
                                <tr>
                                    <td class="text-center text-muted fw-bold">#${b.urutan}</td>
                                    <td class="fw-semibold text-dark">${b.nama_bagian}</td>
                                    <td>${disetor} / ${maxHal} ${j.satuan_kecil || 'Hal'}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress rounded-pill flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar ${bgP}" style="width: ${pct}%"></div>
                                            </div>
                                            <span class="small fw-bold ${pct === 100 ? 'text-success' : 'text-primary'}">${pct}%</span>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        });
                    }

                    htmlJ += `</tbody></table></div></div>`;
                    cont.innerHTML += htmlJ;
                });
            }

            // Render Tab Riwayat Log Setoran
            const logTbody = document.getElementById('listLogSetoran');
            logTbody.innerHTML = '';
            document.getElementById('countSetoran').innerText = data.hafalan.length;

            if (data.hafalan.length === 0) {
                logTbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">Belum ada log riwayat setoran hafalan santri ini.</td></tr>';
            } else {
                data.hafalan.forEach(h => {
                    logTbody.innerHTML += `
                        <tr>
                            <td><small class="text-muted">${h.tanggal}</small></td>
                            <td class="fw-semibold text-dark">${h.nama_bagian || '-'}</td>
                            <td>${h.satuan_awal} s/d ${h.satuan_akhir}</td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2.5 py-1">${h.predikat_nilai}</span></td>
                            <td><small class="text-muted"><i class="bi bi-person me-1"></i>${h.nama_guru || '-'}</small></td>
                        </tr>
                    `;
                });
            }

            document.getElementById('detailLoading').style.display = 'none';
            document.getElementById('detailContent').style.display = 'block';
        }
    } catch (e) {
        console.error(e);
        document.getElementById('detailLoading').innerHTML = '<p class="text-danger">Gagal memuat rincian santri.</p>';
    }
}
</script>

<?= view('layout/footer') ?>
