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
            <h3 class="m-0"><i class="bi bi-bar-chart-fill me-2"></i> Rekapitulasi Presensi</h3>
            <p>Papan klasemen &amp; laporan rekapitulasi kedisiplinan per siswa.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-calendar-event me-1"></i> <?= date('d M Y', strtotime($tanggal_awal)) ?>
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
    <!-- FILTER TANGGAL -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <form action="" method="GET" class="row g-2 g-md-3 align-items-end">
                <div class="col-6 col-md-2">
                    <label class="form-label fw-bold text-muted small">Tgl Awal</label>
                    <input type="date" name="tanggal_awal" class="form-control rounded-3" value="<?= $tanggal_awal ?>" required>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label fw-bold text-muted small">Tgl Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control rounded-3" value="<?= $tanggal_akhir ?>" required>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label fw-bold text-muted small">Cari Nama</label>
                    <input type="text" name="nama" class="form-control rounded-3" value="<?= esc($namaFilter) ?>" placeholder="Filter nama siswa...">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label fw-bold text-muted small">Filter Status</label>
                    <select name="status" class="form-select rounded-3">
                        <option value="" <?= ($statusFilter === '') ? 'selected' : '' ?>>Semua Status</option>
                        <option value="alpa" <?= ($statusFilter === 'alpa') ? 'selected' : '' ?>>Ada Alpa</option>
                        <option value="sakit" <?= ($statusFilter === 'sakit') ? 'selected' : '' ?>>Ada Sakit</option>
                        <option value="izin" <?= ($statusFilter === 'izin') ? 'selected' : '' ?>>Ada Izin</option>
                        <option value="bolos" <?= ($statusFilter === 'bolos') ? 'selected' : '' ?>>Ada Bolos</option>
                        <option value="terlambat" <?= ($statusFilter === 'terlambat') ? 'selected' : '' ?>>Ada Terlambat</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-primary rounded-pill w-100 shadow-sm fw-semibold">
                        <i class="bi bi-filter me-1"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="fw-bold text-dark m-0"><i class="bi bi-table text-primary me-2"></i> Rekapitulasi Presensi</h5>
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
                            <th class="border-0">Nama Siswa</th>
                            <th class="border-0">Kelas</th>
                            <th class="border-0 text-center"><i class="bi bi-check-circle text-success me-1"></i> Hadir Tepat</th>
                            <th class="border-0 text-center"><i class="bi bi-exclamation-circle text-warning me-1"></i> Terlambat</th>
                            <th class="border-0 text-center"><i class="bi bi-x-circle text-danger me-1"></i> Bolos</th>
                            <th class="border-0 text-center"><i class="bi bi-envelope-paper text-info me-1"></i> Izin</th>
                            <th class="border-0 text-center"><i class="bi bi-bandaid text-warning me-1"></i> Sakit</th>
                            <th class="border-0 text-center"><i class="bi bi-dash-circle text-secondary me-1"></i> Alpa</th>
                            <th class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php $no=1; foreach($rekap as $r): ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center fw-medium text-dark">
                                    <?php if(!empty($r['gambar'])): ?>
                                        <img src="<?= base_url('uploads/siswa/'.$r['gambar']) ?>" class="rounded-circle me-3 shadow-sm" style="width:40px; height:40px; object-fit:cover;">
                                    <?php else: ?>
                                        <i class="bi bi-person-circle text-muted me-3" style="font-size: 35px;"></i>
                                    <?php endif; ?>
                                    <div>
                                        <?= $r['nama'] ?>
                                        <?php if(isset($r['score']) && $r['score'] > 0): ?>
                                            <br><small class="text-danger fw-normal" style="font-size:11px;"><i class="bi bi-exclamation-triangle-fill"></i> Skor Penalti: <?= $r['score'] ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1"><?= $r['kelas'] ?></span></td>
                            
                            <td class="text-center">
                                <?php if($r['stats']['hadir'] > 0): ?>
                                    <span class="fw-bold text-success fs-5"><?= $r['stats']['hadir'] ?></span><small class="text-muted ms-1">x</small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($r['stats']['terlambat'] > 0): ?>
                                    <span class="fw-bold text-warning fs-5"><?= $r['stats']['terlambat'] ?></span><small class="text-muted ms-1">x</small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($r['stats']['bolos'] > 0): ?>
                                    <span class="fw-bold text-danger fs-5"><?= $r['stats']['bolos'] ?></span><small class="text-muted ms-1">x</small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($r['stats']['izin'] > 0): ?>
                                    <span class="fw-bold text-info fs-5"><?= $r['stats']['izin'] ?></span><small class="text-muted ms-1">x</small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($r['stats']['sakit'] > 0): ?>
                                    <span class="fw-bold text-warning fs-5"><?= $r['stats']['sakit'] ?></span><small class="text-muted ms-1">x</small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($r['stats']['tidak_hadir'] > 0): ?>
                                    <span class="fw-bold text-secondary fs-5"><?= $r['stats']['tidak_hadir'] ?></span><small class="text-muted ms-1">x</small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="text-center">
                                <a href="<?= base_url('gurubk/presensi/detail/'.$r['id_siswa']) . '?tanggal_awal='.$tanggal_awal.'&tanggal_akhir='.$tanggal_akhir ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-search me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($rekap)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-clipboard-x fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada siswa yang cocok dengan filter.</h6>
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


