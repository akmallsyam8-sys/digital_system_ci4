<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Pengawas Rekap */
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
                <i class="bi bi-calendar2-week me-1"></i> Kegiatan Guru
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-bar-chart-line-fill me-2"></i> Rekapitulasi Kehadiran Guru
            </h3>
            <p class="mb-0 opacity-90">
                Laporan dan evaluasi rekap presensi kehadiran guru per kegiatan dan periode bulan.
            </p>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FILTER CARD -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <form action="" method="GET" class="row g-2 g-md-3">
                    <div class="col-12 col-md-5">
                        <label class="form-label small fw-semibold text-muted mb-1">Pilih Kegiatan</label>
                        <select name="id_kegiatan" class="form-select rounded-pill" required>
                            <option value="">-- Pilih Kegiatan --</option>
                            <?php foreach($kegiatans as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= $id_kegiatan == $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_kegiatan']) ?> (<?= esc($k['hari']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">Periode Bulan</label>
                        <input type="month" name="bulan" class="form-control rounded-pill" value="<?= $bulan ?>" required>
                    </div>
                    <div class="col-12 col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-medium shadow-sm py-2">
                            <i class="bi bi-search me-1"></i> Tampilkan Rekap
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($id_kegiatan): ?>
        <!-- REKAP TABLE CARD -->
        <div class="card table-card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">
                        <?= esc($kegiatanTerpilih['nama_kegiatan']) ?>
                    </h5>
                    <small class="text-muted">
                        Periode: <strong><?= date('F Y', strtotime($bulan.'-01')) ?></strong> | Hari: <strong><?= esc($kegiatanTerpilih['hari']) ?></strong>
                    </small>
                </div>
                <button onclick="window.print()" class="btn btn-light rounded-pill px-4 fw-medium text-dark shadow-sm">
                    <i class="bi bi-printer me-1 text-primary"></i> Cetak Laporan
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center ps-4 py-3 text-muted small fw-semibold" style="width: 50px;">NO</th>
                                <th class="py-3 text-muted small fw-semibold">NAMA GURU</th>
                                <th class="py-3 text-muted small fw-semibold">NIP</th>
                                <th class="text-center py-3 text-success small fw-semibold" style="width: 90px;">HADIR</th>
                                <th class="text-center py-3 text-info small fw-semibold" style="width: 90px;">SAKIT</th>
                                <th class="text-center py-3 text-warning small fw-semibold" style="width: 90px;">IZIN</th>
                                <th class="text-center pe-4 py-3 text-danger small fw-semibold" style="width: 90px;">ALPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rekapData)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 text-muted opacity-50"></i>
                                        Tidak ada catatan kehadiran / belum ada guru peserta pada kegiatan ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($rekapData as $rd): ?>
                                <tr>
                                    <td class="text-center ps-4 text-muted fw-medium"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($rd['nama']) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-muted rounded-pill px-2 py-1 border small">
                                            <?= esc($rd['nip'] ?? '-') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold fs-6">
                                            <?= esc($rd['hadir']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-1 fw-bold fs-6">
                                            <?= esc($rd['sakit']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 fw-bold fs-6">
                                            <?= esc($rd['izin']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center pe-4">
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-bold fs-6">
                                            <?= esc($rd['alpa']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= view('layout/footer') ?>
