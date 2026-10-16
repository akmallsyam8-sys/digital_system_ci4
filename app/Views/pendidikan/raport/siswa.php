<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .siswa-raport-header h3 {
        font-size: 1.25rem !important;
    }
    .siswa-raport-header p {
        font-size: 0.82rem !important;
    }
    .siswa-raport-card .card-body {
        padding: 0.85rem !important;
    }
    .siswa-raport-table th, .siswa-raport-table td {
        padding: 0.65rem 0.5rem !important;
        font-size: 0.82rem !important;
    }
    .btn-raport-act {
        font-size: 0.75rem !important;
        padding: 0.35rem 0.65rem !important;
    }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-people-fill me-2"></i> Daftar Siswa</h3>
            <p>Kelas: <strong><?= esc($kelas['nama_kelas']) ?></strong></p>
        </div>
        <div>
            <a href="<?= base_url('pendidikan/raport') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white siswa-raport-card">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 siswa-raport-table">
                        <thead class="table-light">
                            <tr>
                                <th width="45" class="border-0 rounded-start-2 text-center">No</th>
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
                                        <td class="fw-semibold text-dark"><?= esc($s['nama']) ?></td>
                                        <td class="text-muted"><?= esc($s['nis']) ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('pendidikan/raport/detail/'.$s['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill btn-raport-act shadow-sm text-nowrap">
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


