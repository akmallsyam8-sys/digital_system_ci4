<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-trophy-fill text-success me-2"></i> Rekap Penghargaan Santri</h3>
            <p class="text-muted mb-0">Daftar riwayat penghargaan dan penambahan poin santri.</p>
        </div>
    </div>

    <div class="px-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 glass-panel">
            <div class="card-body p-4">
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


