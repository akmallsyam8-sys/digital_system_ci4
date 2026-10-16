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
    <div class="page-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-people me-1"></i> E-Raport Siswa
                </span>
                <h3 class="page-title text-white mb-2">Daftar Siswa Kelas <?= esc($kelas['nama_kelas']) ?></h3>
                <p class="page-subtitle text-white-50 mb-0">Pilih siswa untuk melihat dan mencetak lembar E-Raport.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= base_url('guru/raport') ?>" class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas
                </a>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="60" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Nama Siswa</th>
                                <th class="border-0">NIS</th>
                                <th class="border-0 text-center rounded-end-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if (empty($siswa)): ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>Belum ada siswa di kelas ini.</td></tr>
                            <?php else: ?>
                                <?php foreach ($siswa as $i => $s): ?>
                                    <tr>
                                        <td class="text-center text-muted"><?= $i + 1 ?></td>
                                        <td class="fw-bold text-dark"><?= esc($s['nama']) ?></td>
                                        <td><span class="badge bg-light text-dark border px-2 py-1"><?= esc($s['nis']) ?></span></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('guru/raport/detail/'.$s['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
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


