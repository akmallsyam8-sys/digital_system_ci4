<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-bar-chart-fill text-primary me-2"></i> Rekap Absensi</h3>
            <p class="text-muted mb-0">Laporan kehadiran guru pada kegiatan.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-medium">Pilih Kegiatan</label>
                    <select name="id_kegiatan" class="form-select rounded-3" required>
                        <option value="">-- Pilih Kegiatan --</option>
                        <?php foreach($kegiatans as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= $id_kegiatan == $k['id'] ? 'selected' : '' ?>><?= $k['nama_kegiatan'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-medium">Pilih Bulan</label>
                    <input type="month" name="bulan" class="form-control rounded-3" value="<?= $bulan ?>" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill"><i class="bi bi-search me-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($id_kegiatan): ?>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <h5 class="fw-bold m-0 text-dark">Rekap: <?= $kegiatanTerpilih['nama_kegiatan'] ?> (Bulan <?= date('M Y', strtotime($bulan.'-01')) ?>)</h5>
                <button onclick="window.print()" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-printer me-1"></i> Cetak
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th class="text-center text-success">Hadir</th>
                            <th class="text-center text-info">Sakit</th>
                            <th class="text-center text-warning">Izin</th>
                            <th class="text-center text-danger">Alpa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($rekapData)): ?>
                            <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data rekap / belum ada peserta.</td></tr>
                        <?php else: ?>
                            <?php $no=1; foreach($rekapData as $rd): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="fw-medium text-dark"><?= $rd['nama'] ?></td>
                                <td class="text-muted"><?= $rd['nip'] ?></td>
                                <td class="text-center fw-bold text-success"><?= $rd['hadir'] ?></td>
                                <td class="text-center fw-bold text-info"><?= $rd['sakit'] ?></td>
                                <td class="text-center fw-bold text-warning"><?= $rd['izin'] ?></td>
                                <td class="text-center fw-bold text-danger"><?= $rd['alpa'] ?></td>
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

<style>
@media print {
    .sidebar, .navbar, .btn, form { display: none !important; }
    .content-wrapper { margin-left: 0 !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: none !important; }
}
</style>

<?= view('layout/footer') ?>

