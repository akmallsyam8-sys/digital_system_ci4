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
            <h3 class="m-0"><i class="bi bi-person-lines-fill me-2"></i> Detail Presensi</h3>
            <p>Statistik dan rekaman log kehadiran individual siswa.</p>
        </div>
        <div>
            <a href="<?= base_url('gurubk/presensi') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
    <!-- PROFILE CARD -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3 p-md-4 d-flex align-items-center">
            <?php if(!empty($siswa['gambar'])): ?>
                <img src="<?= base_url('uploads/siswa/'.$siswa['gambar']) ?>" class="rounded-circle me-3 me-md-4 shadow-sm" style="width:70px; height:70px; object-fit:cover;">
            <?php else: ?>
                <i class="bi bi-person-circle text-muted me-3 me-md-4" style="font-size: 60px;"></i>
            <?php endif; ?>
            <div>
                <h4 class="fw-bold mb-1"><?= $siswa['nama'] ?></h4>
                <div class="text-muted mb-2 small">NIS: <span class="fw-semibold text-dark"><?= $siswa['nis'] ?></span></div>
                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-1 rounded-pill">
                    Kelas <?= $siswa['kelas'] ?>
                </span>
            </div>
        </div>
    </div>

    <!-- FILTER TANGGAL -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <form action="" method="GET" class="row g-2 g-md-3 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label fw-bold text-muted small">Tgl Awal</label>
                    <input type="date" name="tanggal_awal" class="form-control rounded-3" value="<?= $tanggal_awal ?>" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-bold text-muted small">Tgl Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control rounded-3" value="<?= $tanggal_akhir ?>" required>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-primary rounded-pill w-100 shadow-sm fw-semibold">
                        <i class="bi bi-filter me-1"></i> Evaluasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- STATISTICS SUMMARY -->
    <div class="row g-2 g-md-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 bg-success bg-opacity-10">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-success fw-bold small">Hadir</div>
                        <h3 class="mb-0 fw-bolder text-success"><?= $stats['hadir'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 bg-warning bg-opacity-10">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                    <div>
                        <div class="text-warning fw-bold small">Terlambat</div>
                        <h3 class="mb-0 fw-bolder text-warning"><?= $stats['terlambat'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 bg-danger bg-opacity-10">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                        <i class="bi bi-x-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-danger fw-bold small">Bolos</div>
                        <h3 class="mb-0 fw-bolder text-danger"><?= $stats['bolos'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 bg-info bg-opacity-10">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                        <i class="bi bi-envelope fs-4"></i>
                    </div>
                    <div>
                        <div class="text-info fw-bold small">Izin</div>
                        <h3 class="mb-0 fw-bolder text-info"><?= $stats['izin'] ?? 0 ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 bg-warning bg-opacity-25">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                        <i class="bi bi-capsule fs-4"></i>
                    </div>
                    <div>
                        <div class="text-warning fw-bold small">Sakit</div>
                        <h3 class="mb-0 fw-bolder text-warning"><?= $stats['sakit'] ?? 0 ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 bg-secondary bg-opacity-10">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                        <i class="bi bi-dash-circle fs-4"></i>
                    </div>
                    <div>
                        <div class="text-secondary fw-bold small">Alpa</div>
                        <h3 class="mb-0 fw-bolder text-secondary"><?= $stats['tidak_hadir'] ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="fw-bold text-dark m-0"><i class="bi bi-table text-primary me-2"></i> Riwayat Absensi</h5>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-3">
                <i class="bi bi-calendar me-1"></i> <?= date('d M Y', strtotime($tanggal_awal)) ?> <?= $tanggal_awal !== $tanggal_akhir ? '- ' . date('d M Y', strtotime($tanggal_akhir)) : '' ?>
            </span>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Tanggal</th>
                            <th class="border-0 text-center">Jam Masuk</th>
                            <th class="border-0 text-center">Jam Keluar</th>
                            <th class="border-0 rounded-end-2 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php $no=1; foreach($presensi as $p): ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++ ?></td>
                            <td><span class="fw-medium text-dark"><?= date('l, d M Y', strtotime($p['tanggal'])) ?></span></td>
                            <td class="text-center">
                                <?php if(empty($p['jam_masuk']) || $p['jam_masuk'] === '00:00:00'): ?>
                                    <span class="text-muted fw-bold">Tidak Tap</span>
                                <?php else: ?>
                                    <?php $isTerlambat = ($p['jam_masuk'] > $batasMasuk); ?>
                                    <span class="fw-bold <?= $isTerlambat ? 'text-warning' : 'text-success' ?>">
                                        <?= substr($p['jam_masuk'],0,5) ?>
                                        <br><small class="text-muted"><?= $isTerlambat ? 'Terlambat' : 'Tepat Waktu' ?></small>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($p['jam_keluar'] && $p['jam_keluar'] !== '00:00:00'): ?>
                                    <span class="fw-bold text-primary">
                                        <?= substr($p['jam_keluar'],0,5) ?>
                                        <br><small class="text-muted">Pulang</small>
                                    </span>
                                <?php else: ?>
                                    <?php if($p['status'] == 'bolos'): ?>
                                        <span class="fw-bold text-danger">Bolos / Tidak Tap</span>
                                    <?php else: ?>
                                        <span class="text-muted fw-bold">-</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($p['status'] == 'hadir'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i class="bi bi-check-circle me-1"></i> Hadir</span>
                                <?php elseif($p['status'] == 'terlambat'): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1"><i class="bi bi-exclamation-circle me-1"></i> Terlambat</span>
                                <?php elseif($p['status'] == 'bolos'): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i class="bi bi-x-circle me-1"></i> Bolos</span>
                                <?php elseif(empty($p['status']) || $p['status'] == 'alpa'): ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1"><i class="bi bi-dash-circle me-1"></i> Belum/Tidak Hadir</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1"><?= $p['status'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($presensi)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-clipboard-x fs-1"></i></div>
                                <h6 class="fw-semibold">Belum ada data presensi pada rentang tanggal ini.</h6>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
</div>

<?= view('layout/footer') ?>


