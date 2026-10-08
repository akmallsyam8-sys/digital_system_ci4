<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
<div class="container-fluid pt-4 px-4 pb-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Rapor</h3>
            <p class="text-muted mb-0">Daftar arsip rapor akademik Anda dari semester-semester sebelumnya.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 glass-panel">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-archive-fill text-primary me-2"></i> Daftar Riwayat Rapor</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Tahun Ajaran</th>
                            <th class="border-0">Semester</th>
                            <th class="border-0">Kelas</th>
                            <th class="border-0">Catatan Wali Kelas</th>
                            <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($history as $h): ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++ ?></td>
                            <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 fw-semibold"><?= esc($h['tahun_ajaran']) ?></span></td>
                            <td>
                                <?php if (strtolower($h['semester']) == 'ganjil' || $h['semester'] == '1'): ?>
                                    <span class="badge bg-warning text-dark px-3 py-2">Semester Ganjil</span>
                                <?php else: ?>
                                    <span class="badge bg-info text-dark px-3 py-2">Semester Genap</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-dark"><?= esc($h['kelas'] ?? '-') ?></td>
                            <td class="text-muted fst-italic"><small><?= esc($h['catatan_wali_kelas'] ?? '-') ?></small></td>
                            <td class="text-center">
                                <a href="<?= base_url('siswa/rapor/history_detail/'.$h['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                                    <i class="bi bi-eye-fill me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($history)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat rapor.</td>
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


