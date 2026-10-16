<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Pengawas Kedisiplinan */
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
.stat-rose { background: rgba(244, 63, 94, 0.12); color: #f43f5e; }
.stat-emerald { background: rgba(16, 185, 129, 0.12); color: #10b981; }
.stat-amber { background: rgba(245, 158, 11, 0.12); color: #f59e0b; }
.stat-indigo { background: rgba(79, 70, 229, 0.12); color: #4f46e5; }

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
    .stat-box .card-body {
        padding: 0.85rem !important;
        flex-direction: column;
        align-items: flex-start !important;
        gap: 0.35rem !important;
    }
    .stat-icon {
        width: 38px;
        height: 38px;
        font-size: 1.2rem;
        border-radius: 10px;
    }
    .stat-box small {
        font-size: 0.68rem !important;
    }
    .stat-box h3 {
        font-size: 1.25rem !important;
    }
}
</style>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-shield-check me-1"></i> Kedisiplinan Siswa
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-award-fill me-2"></i> Poin Kedisiplinan Semester Aktif
            </h3>
            <p class="mb-0 opacity-90">
                Monitoring analitik poin pelanggaran dan penghargaan siswa khusus semester berjalan (Read-Only).
            </p>
        </div>
        <div style="z-index: 1;" class="d-flex flex-column align-items-md-end gap-1">
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-calendar-check text-primary me-1"></i>
                Tahun Ajaran: <?= esc($tahun_aktif['nama_tahun'] ?? $tahun_aktif['tahun'] ?? '-') ?> (Semester <?= esc($tahun_aktif['semester'] ?? '-') ?>)
            </span>
            <a href="<?= base_url('pengawas/histori_kedisiplinan') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-medium mt-1">
                <i class="bi bi-clock-history me-1"></i> Lihat Histori Lintas Periode
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FILTER PENCARIAN (PROGRAM, KELAS, KEYWORD) -->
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
                                <?= !empty($programTerpilih) ? 'Semua Kelas (Program ' . esc($programTerpilih['nama_program']) . ')' : 'Semua Kelas (Seluruh Pesantren)' ?>
                            </option>
                            <?php foreach ($kelasList as $kls): ?>
                                <option value="<?= $kls['id'] ?>" <?= $filterKelas == $kls['id'] ? 'selected' : '' ?>>
                                    Kelas <?= esc($kls['nama_kelas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-search text-primary me-1"></i> Cari Siswa
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-pill text-muted px-3"><i class="bi bi-search"></i></span>
                            <input type="text" name="q" value="<?= esc($filterKeyword ?? '') ?>" class="form-control bg-light border-0 rounded-end-pill py-2" placeholder="Ketik nama siswa atau NIS...">
                        </div>
                    </div>

                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-medium shadow-sm py-2">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                        <?php if (!empty($filterProgram) || !empty($filterKelas) || !empty($filterKeyword)): ?>
                            <a href="<?= base_url('pengawas/kedisiplinan') ?>" class="btn btn-light rounded-pill py-2 px-3 border" title="Reset ke Gabungan">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                <!-- MODE ANALITIK BADGE -->
                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top flex-wrap gap-2">
                    <span class="badge bg-light text-muted border rounded-pill px-3 py-2 small">
                        <i class="bi bi-info-circle text-primary me-1"></i>
                        Mode Analitik: <strong>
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
                        Statistik pelanggaran, penghargaan, dan rekapitulasi poin mengikuti cakupan filter di atas.
                    </small>
                </div>
            </div>
        </div>

        <!-- 4 STAT BOXES (2 Kolom Mobile, 4 Kolom Desktop) -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Poin Pelanggaran</small>
                            <h3 class="fw-bold mb-0 text-danger"><?= esc($stat_pelanggaran['total_poin'] ?? 0) ?></h3>
                            <small class="text-muted"><?= esc($stat_pelanggaran['total_kasus'] ?? 0) ?> kasus tercatat</small>
                        </div>
                        <div class="stat-icon stat-rose">
                            <i class="bi bi-exclamation-octagon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Poin Prestasi</small>
                            <h3 class="fw-bold mb-0 text-success"><?= esc($stat_penghargaan['total_poin'] ?? 0) ?></h3>
                            <small class="text-muted"><?= esc($stat_penghargaan['total_kasus'] ?? 0) ?> penghargaan</small>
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
                            <small class="text-muted fw-semibold d-block">Perlu Pembinaan</small>
                            <h3 class="fw-bold mb-0 text-warning"><?= esc($total_siswa_perhatian) ?></h3>
                            <small class="text-muted">Poin minus &ge; 20</small>
                        </div>
                        <div class="stat-icon stat-amber">
                            <i class="bi bi-person-exclamation"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Siswa Terdata</small>
                            <h3 class="fw-bold mb-0 text-primary"><?= count($daftarSiswa) ?></h3>
                            <small class="text-muted">Memiliki catatan poin</small>
                        </div>
                        <div class="stat-icon stat-indigo">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STATISTIK KATEGORI PALING SERING: PELANGGARAN VS PRESTASI -->
        <div class="row g-3 g-md-4 mb-4">
            <!-- PELANGGARAN PALING SERING -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-pie-chart-fill text-danger me-2"></i> Pelanggaran Paling Sering Terjadi
                            </h6>
                            <small class="text-muted">Distribusi jenis pelanggaran paling dominan di semester aktif</small>
                        </div>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <?php if (empty($top_kategori_pelanggaran)): ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-shield-check text-success fs-1 d-block mb-2"></i>
                                Belum ada catatan pelanggaran di semester ini.
                            </div>
                        <?php else: ?>
                            <?php 
                            $maxKasusPel = max(array_column($top_kategori_pelanggaran, 'total_frekuensi')) ?: 1;
                            ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($top_kategori_pelanggaran as $tkp): ?>
                                    <?php $pctPel = round(($tkp['total_frekuensi'] / $maxKasusPel) * 100); ?>
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold text-dark small">
                                                <?= esc($tkp['nama_pelanggaran']) ?>
                                            </span>
                                            <div>
                                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 fw-bold">
                                                    <?= esc($tkp['total_frekuensi']) ?> Kasus
                                                </span>
                                                <span class="badge bg-light text-muted border rounded-pill px-2 py-1 ms-1">
                                                    -<?= esc($tkp['total_poin']) ?> Poin
                                                </span>
                                            </div>
                                        </div>
                                        <div class="progress rounded-pill" style="height: 7px;">
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: <?= $pctPel ?>%"></div>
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
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-award-fill text-success me-2"></i> Prestasi Paling Sering Diraih
                            </h6>
                            <small class="text-muted">Distribusi kategori penghargaan & apresiasi positif siswa</small>
                        </div>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <?php if (empty($top_kategori_prestasi)): ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-award fs-1 d-block mb-2 text-muted opacity-50"></i>
                                Belum ada catatan penghargaan di semester ini.
                            </div>
                        <?php else: ?>
                            <?php 
                            $maxKasusPres = max(array_column($top_kategori_prestasi, 'total_frekuensi')) ?: 1;
                            ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($top_kategori_prestasi as $tkpr): ?>
                                    <?php $pctPres = round(($tkpr['total_frekuensi'] / $maxKasusPres) * 100); ?>
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold text-dark small">
                                                <?= esc($tkpr['nama_penghargaan']) ?>
                                            </span>
                                            <div>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 fw-bold">
                                                    <?= esc($tkpr['total_frekuensi']) ?> Diraih
                                                </span>
                                                <span class="badge bg-light text-muted border rounded-pill px-2 py-1 ms-1">
                                                    +<?= esc($tkpr['total_poin']) ?> Poin
                                                </span>
                                            </div>
                                        </div>
                                        <div class="progress rounded-pill" style="height: 7px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: <?= $pctPres ?>%"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 KOLOM HIGHLIGHT: TOP PELANGGAR & TOP PRESTASI -->
        <div class="row g-3 g-md-4 mb-4">
            <!-- TOP PELANGGAR (PERLU PERHATIAN) -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Poin Pelanggaran Tertinggi
                            </h6>
                            <small class="text-muted">Siswa yang memerlukan bimbingan & evaluasi intensif</small>
                        </div>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <?php if (empty($top_pelanggar)): ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-check-circle text-success fs-1 d-block mb-2"></i>
                                Tidak ada catatan pelanggaran di semester ini.
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush gap-2">
                                <?php $rank = 1; foreach ($top_pelanggar as $tp): ?>
                                    <div class="list-group-item border rounded-3 p-3 d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-circle p-2 fw-bold" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                #<?= $rank++ ?>
                                            </span>
                                            <div>
                                                <div class="fw-bold text-dark"><?= esc($tp['nama']) ?></div>
                                                <small class="text-muted">
                                                    NIS: <?= esc($tp['nis']) ?> • Kelas: <?= esc($tp['nama_kelas'] ?? '-') ?>
                                                    <?php if (!empty($tp['nama_program'])): ?>
                                                        • <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-0 small"><?= esc($tp['nama_program']) ?></span>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold fs-6">
                                                -<?= esc($tp['total_poin_minus']) ?> Poin
                                            </span>
                                            <small class="d-block text-muted"><?= esc($tp['total_kasus']) ?> kasus</small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- TOP PRESTASI (TELADAN) -->
            <div class="col-12 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-trophy-fill text-success me-2"></i> Siswa Teladan & Berprestasi
                            </h6>
                            <small class="text-muted">Akumulasi poin penghargaan & perilaku positif</small>
                        </div>
                    </div>
                    <div class="card-body p-4 pt-2">
                        <?php if (empty($top_prestasi)): ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-award fs-1 d-block mb-2 text-muted opacity-50"></i>
                                Belum ada poin penghargaan tercatat di semester ini.
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush gap-2">
                                <?php $rankP = 1; foreach ($top_prestasi as $tpr): ?>
                                    <div class="list-group-item border rounded-3 p-3 d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-circle p-2 fw-bold" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                #<?= $rankP++ ?>
                                            </span>
                                            <div>
                                                <div class="fw-bold text-dark"><?= esc($tpr['nama']) ?></div>
                                                <small class="text-muted">
                                                    NIS: <?= esc($tpr['nis']) ?> • Kelas: <?= esc($tpr['nama_kelas'] ?? '-') ?>
                                                    <?php if (!empty($tpr['nama_program'])): ?>
                                                        • <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0 small"><?= esc($tpr['nama_program']) ?></span>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-success rounded-pill px-3 py-1 fw-bold fs-6">
                                                +<?= esc($tpr['total_poin_plus']) ?> Poin
                                            </span>
                                            <small class="d-block text-muted"><?= esc($tpr['total_kasus']) ?> penghargaan</small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>


        <!-- TABEL DATA LENGKAP POIN SISWA -->
        <div class="card table-card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-1 text-dark">
                        <i class="bi bi-card-list text-primary me-2"></i> Rekapitulasi Poin Siswa (Semester Aktif)
                    </h6>
                    <small class="text-muted">Daftar siswa yang memiliki catatan poin di semester ini</small>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small fw-semibold" style="width: 50px;">NO</th>
                                <th class="py-3 text-muted small fw-semibold">NAMA SISWA</th>
                                <th class="py-3 text-muted small fw-semibold">KELAS</th>
                                <th class="text-center py-3 text-danger small fw-semibold">PELANGGARAN</th>
                                <th class="text-center py-3 text-success small fw-semibold">PENGHARGAAN</th>
                                <th class="text-center py-3 text-muted small fw-semibold">POIN BERSIH</th>
                                <th class="pe-4 py-3 text-end text-muted small fw-semibold">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftarSiswa)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-check2-circle fs-1 d-block mb-2 text-success opacity-75"></i>
                                        Tidak ditemukan catatan poin siswa untuk kriteria yang dipilih.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($daftarSiswa as $ds): ?>
                                <?php 
                                    $net = (int)$ds['poin_plus'] - (int)$ds['poin_minus']; 
                                ?>
                                <tr>
                                    <td class="ps-4 text-muted fw-medium"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($ds['nama']) ?></div>
                                        <small class="text-muted">NIS: <?= esc($ds['nis']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark rounded-pill px-3 py-1 border fw-semibold">
                                            <?= esc($ds['nama_kelas'] ?? '-') ?>
                                        </span>
                                        <?php if (!empty($ds['nama_program'])): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1 ms-1 small" style="font-size: 0.75rem;">
                                                <?= esc($ds['nama_program']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($ds['poin_minus'] > 0): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-bold fs-6">
                                                -<?= esc($ds['poin_minus']) ?>
                                            </span>
                                            <small class="d-block text-muted" style="font-size: 0.72rem;"><?= esc($ds['kasus_minus']) ?> kasus</small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($ds['poin_plus'] > 0): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold fs-6">
                                                +<?= esc($ds['poin_plus']) ?>
                                            </span>
                                            <small class="d-block text-muted" style="font-size: 0.72rem;"><?= esc($ds['kasus_plus']) ?> apresiasi</small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($net > 0): ?>
                                            <span class="badge bg-success rounded-pill px-2 py-1 fw-bold">+<?= $net ?></span>
                                        <?php elseif ($net < 0): ?>
                                            <span class="badge bg-danger rounded-pill px-2 py-1 fw-bold"><?= $net ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary rounded-pill px-2 py-1">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <button class="btn btn-sm btn-light rounded-pill px-3 fw-medium text-primary shadow-sm" onclick="showDetailSiswa(<?= $ds['id'] ?>)">
                                            <i class="bi bi-eye-fill me-1"></i> Detail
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

<!-- MODAL DETAIL SISWA (READ-ONLY) -->
<div class="modal fade" id="modalDetailSiswa" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold" id="detailNamaSiswa">-</h5>
                    <p class="text-muted small mb-0" id="detailInfoSiswa">-</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div id="detailLoading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-muted small mt-2">Memuat riwayat kedisiplinan...</p>
                </div>

                <div id="detailContent" style="display: none;">
                    <!-- Nav Tabs Pelanggaran vs Penghargaan -->
                    <ul class="nav nav-pills mb-3 gap-2" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active rounded-pill px-3" id="pills-pelanggaran-tab" data-bs-toggle="pill" data-bs-target="#pills-pelanggaran" type="button">
                                <i class="bi bi-exclamation-triangle me-1"></i> Pelanggaran (<span id="countPelanggaran">0</span>)
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link rounded-pill px-3" id="pills-penghargaan-tab" data-bs-toggle="pill" data-bs-target="#pills-penghargaan" type="button">
                                <i class="bi bi-award me-1"></i> Penghargaan (<span id="countPenghargaan">0</span>)
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="pills-tabContent">
                        <!-- TAB PELANGGARAN -->
                        <div class="tab-pane fade show active" id="pills-pelanggaran">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Pelanggaran</th>
                                            <th>Keterangan</th>
                                            <th class="text-center">Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listPelanggaran"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB PENGHARGAAN -->
                        <div class="tab-pane fade" id="pills-penghargaan">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Penghargaan</th>
                                            <th>Keterangan</th>
                                            <th class="text-center">Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listPenghargaan"></tbody>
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
async function showDetailSiswa(idSiswa) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetailSiswa'));
    modal.show();

    document.getElementById('detailLoading').style.display = 'block';
    document.getElementById('detailContent').style.display = 'none';

    try {
        const res = await fetch('<?= base_url('pengawas/kedisiplinan/detail_siswa') ?>/' + idSiswa);
        const data = await res.json();

        if (data.status === 'success') {
            document.getElementById('detailNamaSiswa').innerText = data.siswa.nama;
            document.getElementById('detailInfoSiswa').innerText = 'NIS: ' + data.siswa.nis + ' • Kelas: ' + (data.siswa.nama_kelas || '-');

            // Render Pelanggaran
            const listPel = document.getElementById('listPelanggaran');
            listPel.innerHTML = '';
            document.getElementById('countPelanggaran').innerText = data.pelanggaran.length;
            if (data.pelanggaran.length === 0) {
                listPel.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Tidak ada riwayat pelanggaran.</td></tr>';
            } else {
                data.pelanggaran.forEach(p => {
                    listPel.innerHTML += `
                        <tr>
                            <td><small class="text-muted">${p.tanggal}</small></td>
                            <td class="fw-semibold text-dark">${p.nama_pelanggaran}</td>
                            <td><small class="text-muted">${p.keterangan || '-'}</small></td>
                            <td class="text-center"><span class="badge bg-danger rounded-pill">-${p.poin}</span></td>
                        </tr>
                    `;
                });
            }

            // Render Penghargaan
            const listPeng = document.getElementById('listPenghargaan');
            listPeng.innerHTML = '';
            document.getElementById('countPenghargaan').innerText = data.penghargaan.length;
            if (data.penghargaan.length === 0) {
                listPeng.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Tidak ada riwayat penghargaan.</td></tr>';
            } else {
                data.penghargaan.forEach(ph => {
                    listPeng.innerHTML += `
                        <tr>
                            <td><small class="text-muted">${ph.tanggal}</small></td>
                            <td class="fw-semibold text-dark">${ph.nama_penghargaan}</td>
                            <td><small class="text-muted">${ph.keterangan || '-'}</small></td>
                            <td class="text-center"><span class="badge bg-success rounded-pill">+${ph.poin}</span></td>
                        </tr>
                    `;
                });
            }

            document.getElementById('detailLoading').style.display = 'none';
            document.getElementById('detailContent').style.display = 'block';
        }
    } catch (e) {
        console.error(e);
        document.getElementById('detailLoading').innerHTML = '<p class="text-danger">Gagal memuat data.</p>';
    }
}
</script>

<?= view('layout/footer') ?>
