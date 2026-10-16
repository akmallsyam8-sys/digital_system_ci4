<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Pengawas Histori Kedisiplinan */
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
    .table-card { box-shadow: none !important; border: none !important; }
}
</style>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-clock-history me-1"></i> Kedisiplinan Siswa
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-journal-text me-2"></i> Histori & Rekam Jejak Poin Siswa
            </h3>
            <p class="mb-0 opacity-90">
                Pencarian dan peninjauan riwayat poin kedisiplinan serta penghargaan lintas semester & tahun ajaran.
            </p>
        </div>
        <div style="z-index: 1;" class="d-flex align-items-center gap-2">
            <button onclick="window.print()" class="btn btn-light rounded-pill px-4 fw-medium text-dark shadow-sm">
                <i class="bi bi-printer me-1 text-primary"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FILTER CARD -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <form action="" method="GET" class="row g-2 g-md-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">Pilih Tahun Ajaran</label>
                        <select name="ta" class="form-select rounded-pill" onchange="this.form.submit()">
                            <option value="all" <?= $idTa === 'all' ? 'selected' : '' ?>>Semua Periode (Lintas Tahun)</option>
                            <?php foreach ($semuaTa as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= $idTa == $t['id'] ? 'selected' : '' ?>>
                                    <?= esc($t['nama_tahun'] ?? $t['tahun'] ?? '-') ?> (Semester <?= esc($t['semester']) ?>) <?= $t['is_active'] ? '• [Aktif]' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Filter Kelas</label>
                        <select name="kelas" class="form-select rounded-pill" onchange="this.form.submit()">
                            <option value="">Semua Kelas</option>
                            <?php foreach ($kelasList as $kls): ?>
                                <option value="<?= $kls['id'] ?>" <?= $filterKelas == $kls['id'] ? 'selected' : '' ?>>
                                    <?= esc($kls['nama_kelas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Pencarian</label>
                        <input type="text" name="q" value="<?= esc($filterKeyword ?? '') ?>" class="form-control rounded-pill" placeholder="Nama atau NIS...">
                    </div>
                    <div class="col-12 col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-medium shadow-sm py-2">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2 STAT HIGHLIGHTS: KATEGORI PELANGGARAN & PRESTASI PALING SERING -->
        <div class="row g-3 g-md-4 mb-4">
            <!-- PELANGGARAN PALING SERING -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-pie-chart-fill text-danger me-2"></i> Pelanggaran Paling Sering Terjadi
                        </h6>
                        <small class="text-muted">Distribusi kasus pelanggaran dominan pada periode terpilih</small>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <?php if (empty($topKategori)): ?>
                            <p class="text-muted text-center py-3 mb-0">Tidak ada data pelanggaran.</p>
                        <?php else: ?>
                            <?php $maxKasusH = max(array_column($topKategori, 'total_kasus')) ?: 1; ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($topKategori as $tk): ?>
                                    <?php $pctH = round(($tk['total_kasus'] / $maxKasusH) * 100); ?>
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold text-dark small"><?= esc($tk['nama_pelanggaran']) ?></span>
                                            <div>
                                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 fw-bold">
                                                    <?= esc($tk['total_kasus']) ?> Kejadian
                                                </span>
                                                <span class="badge bg-light text-muted border rounded-pill px-2 py-1 ms-1">
                                                    -<?= esc($tk['total_poin'] ?? 0) ?> Poin
                                                </span>
                                            </div>
                                        </div>
                                        <div class="progress rounded-pill" style="height: 6px;">
                                            <div class="progress-bar bg-danger" style="width: <?= $pctH ?>%"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- PRESTASI PALING SERING -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-award-fill text-success me-2"></i> Prestasi Paling Sering Diraih
                        </h6>
                        <small class="text-muted">Distribusi kategori penghargaan & apresiasi positif</small>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <?php if (empty($topKategoriPrestasi)): ?>
                            <p class="text-muted text-center py-3 mb-0">Tidak ada data penghargaan.</p>
                        <?php else: ?>
                            <?php $maxKasusPrH = max(array_column($topKategoriPrestasi, 'total_kasus')) ?: 1; ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($topKategoriPrestasi as $tkp): ?>
                                    <?php $pctPrH = round(($tkp['total_kasus'] / $maxKasusPrH) * 100); ?>
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold text-dark small"><?= esc($tkp['nama_penghargaan']) ?></span>
                                            <div>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 fw-bold">
                                                    <?= esc($tkp['total_kasus']) ?> Diraih
                                                </span>
                                                <span class="badge bg-light text-muted border rounded-pill px-2 py-1 ms-1">
                                                    +<?= esc($tkp['total_poin'] ?? 0) ?> Poin
                                                </span>
                                            </div>
                                        </div>
                                        <div class="progress rounded-pill" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: <?= $pctPrH ?>%"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- SISWA PELANGGAR TERBANYAK -->
        <?php if (!empty($topSiswa)): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-person-x-fill text-danger me-2"></i> Siswa Akumulasi Poin Minus Tertinggi (Lintas Periode)
                </h6>
                <small class="text-muted">Siswa yang paling sering tercatat melakukan pelanggaran</small>
            </div>
            <div class="card-body p-4 pt-2">
                <div class="row g-2 g-md-3">
                    <?php $rankS = 1; foreach ($topSiswa as $ts): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center bg-light bg-opacity-50">
                                <div>
                                    <div class="fw-bold text-dark"><?= esc($ts['nama']) ?></div>
                                    <small class="text-muted">NIS: <?= esc($ts['nis']) ?> • <?= esc($ts['nama_kelas'] ?? '-') ?></small>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-danger rounded-pill px-2 py-1 fw-bold">
                                        -<?= esc($ts['total_poin_minus']) ?>
                                    </span>
                                    <small class="d-block text-muted" style="font-size: 0.72rem;"><?= esc($ts['total_kasus']) ?> kasus</small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- TAB NAVIGATION: PELANGGARAN VS PENGHARGAAN -->
        <div class="card table-card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <ul class="nav nav-tabs border-bottom-0 gap-2" id="historiTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active rounded-pill px-4 fw-semibold" id="tab-pelanggaran-link" data-bs-toggle="tab" data-bs-target="#tab-pelanggaran" type="button">
                            <i class="bi bi-exclamation-triangle text-danger me-2"></i> Log Pelanggaran (<?= $totalPelanggaran ?>)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-pill px-4 fw-semibold" id="tab-penghargaan-link" data-bs-toggle="tab" data-bs-target="#tab-penghargaan" type="button">
                            <i class="bi bi-award text-success me-2"></i> Log Penghargaan (<?= $totalPenghargaan ?>)
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-0 pt-3">
                <div class="tab-content" id="historiTabsContent">
                    <!-- TAB 1: LOG PELANGGARAN -->
                    <div class="tab-pane fade show active" id="tab-pelanggaran">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 py-3 text-muted small fw-semibold">TANGGAL</th>
                                        <th class="py-3 text-muted small fw-semibold">NAMA SISWA</th>
                                        <th class="py-3 text-muted small fw-semibold">KELAS</th>
                                        <th class="py-3 text-muted small fw-semibold">PELANGGARAN</th>
                                        <th class="py-3 text-muted small fw-semibold">TAHUN AJARAN</th>
                                        <th class="text-center py-3 text-muted small fw-semibold">POIN</th>
                                        <th class="pe-4 py-3 text-muted small fw-semibold">KETERANGAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($historiPelanggaran)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2 text-muted opacity-50"></i>
                                                Tidak ada riwayat pelanggaran ditemukan.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($historiPelanggaran as $hp): ?>
                                            <tr>
                                                <td class="ps-4 text-muted small">
                                                    <?= date('d/m/Y', strtotime($hp['tanggal'])) ?>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= esc($hp['nama_siswa']) ?></div>
                                                    <small class="text-muted">NIS: <?= esc($hp['nis']) ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark rounded-pill px-2 py-1 border small">
                                                        <?= esc($hp['nama_kelas'] ?? '-') ?>
                                                    </span>
                                                </td>
                                                <td class="fw-semibold text-danger">
                                                    <?= esc($hp['nama_pelanggaran']) ?>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?= esc($hp['nama_tahun'] ?? '-') ?> (Sem <?= esc($hp['semester'] ?? '-') ?>)
                                                    </small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold">
                                                        -<?= esc($hp['poin']) ?>
                                                    </span>
                                                </td>
                                                <td class="pe-4 text-muted small">
                                                    <?= esc($hp['keterangan'] ?: '-') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: LOG PENGHARGAAN -->
                    <div class="tab-pane fade" id="tab-penghargaan">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 py-3 text-muted small fw-semibold">TANGGAL</th>
                                        <th class="py-3 text-muted small fw-semibold">NAMA SISWA</th>
                                        <th class="py-3 text-muted small fw-semibold">KELAS</th>
                                        <th class="py-3 text-muted small fw-semibold">PENGHARGAAN</th>
                                        <th class="py-3 text-muted small fw-semibold">TAHUN AJARAN</th>
                                        <th class="text-center py-3 text-muted small fw-semibold">POIN</th>
                                        <th class="pe-4 py-3 text-muted small fw-semibold">KETERANGAN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($historiPenghargaan)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2 text-muted opacity-50"></i>
                                                Tidak ada riwayat penghargaan ditemukan.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($historiPenghargaan as $hph): ?>
                                            <tr>
                                                <td class="ps-4 text-muted small">
                                                    <?= date('d/m/Y', strtotime($hph['tanggal'])) ?>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= esc($hph['nama_siswa']) ?></div>
                                                    <small class="text-muted">NIS: <?= esc($hph['nis']) ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark rounded-pill px-2 py-1 border small">
                                                        <?= esc($hph['nama_kelas'] ?? '-') ?>
                                                    </span>
                                                </td>
                                                <td class="fw-semibold text-success">
                                                    <?= esc($hph['nama_penghargaan']) ?>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?= esc($hph['nama_tahun'] ?? '-') ?> (Sem <?= esc($hph['semester'] ?? '-') ?>)
                                                    </small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-success rounded-pill px-3 py-1 fw-bold">
                                                        +<?= esc($hph['poin']) ?>
                                                    </span>
                                                </td>
                                                <td class="pe-4 text-muted small">
                                                    <?= esc($hph['keterangan'] ?: '-') ?>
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
    </div>
</div>

<?= view('layout/footer') ?>
