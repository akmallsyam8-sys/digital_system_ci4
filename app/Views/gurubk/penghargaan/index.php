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
            <h3 class="m-0"><i class="bi bi-trophy-fill me-2"></i> Rekap Penghargaan</h3>
            <p>Daftar riwayat penghargaan, prestasi, dan penambahan poin siswa.</p>
        </div>
        <div>
            <a href="<?= base_url('gurubk/penghargaan/input') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold">
                <i class="bi bi-plus-circle me-1"></i> Input Penghargaan
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2">No</th>
                                <th class="border-0">Tanggal</th>
                                <th class="border-0">Nama Santri</th>
                                <th class="border-0">Penghargaan</th>
                                <th class="border-0">Keterangan Tambahan</th>
                                <th class="border-0 text-center">Poin Plus</th>
                                <th width="100" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($penghargaan as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="text-muted"><?= date('d M Y', strtotime($p['tanggal'])) ?></span></td>
                                <td><span class="fw-bold text-dark"><?= esc($p['nama_siswa']) ?></span></td>
                                <td><span class="fw-semibold text-primary"><?= esc($p['nama_penghargaan']) ?></span></td>
                                <td><?= esc($p['keterangan']) ?: '-' ?></td>
                                <td class="text-center"><span class="badge bg-success fs-6">+<?= esc($p['poin']) ?> Poin</span></td>
                                <td class="text-center">
                                    <form action="<?= base_url('gurubk/penghargaan/deletePenghargaan') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus riwayat penghargaan ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($penghargaan)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat penghargaan santri.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>


