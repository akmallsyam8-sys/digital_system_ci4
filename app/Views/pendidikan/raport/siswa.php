<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-people text-primary me-2"></i> Daftar Siswa</h3>
            <p class="text-muted mb-0">Kelas <?= esc($kelas['nama_kelas']) ?></p>
        </div>
        <div>
            <a href="<?= base_url('pendidikan/raport') ?>" class="btn btn-light shadow-sm rounded-pill px-4"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    <div class="px-4">
        <div class="card border-0 shadow-sm rounded-4 mb-5 glass-panel">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Nama Siswa</th>
                                <th class="border-0">NIS</th>
                                <th class="border-0 text-center rounded-end-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if (empty($siswa)): ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada siswa di kelas ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($siswa as $i => $s): ?>
                                    <tr>
                                        <td class="text-center text-muted"><?= $i + 1 ?></td>
                                        <td class="fw-bold text-dark"><?= esc($s['nama']) ?></td>
                                        <td><?= esc($s['nis']) ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('pendidikan/raport/detail/'.$s['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                                                <i class="bi bi-eye me-1"></i> Buka E-Raport
                                            </a>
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
<?= view('layout/footer') ?>


