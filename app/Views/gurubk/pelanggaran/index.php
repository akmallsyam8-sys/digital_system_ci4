<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Pelanggaran Siswa</h3>
            <p class="text-muted mb-0">Pantau seluruh pelanggaran yang dilakukan oleh siswa.</p>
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
                                <th class="border-0 rounded-start-2">Tanggal</th>
                                <th class="border-0">Nama Siswa</th>
                                <th class="border-0">Pelanggaran</th>
                                <th class="border-0 text-center">Poin</th>
                                <th class="border-0">Keterangan</th>
                                <th class="border-0">Pelapor</th>
                                <th width="80" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($pelanggaran as $p): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark border"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($p['tanggal'])) ?></span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($p['nama_siswa']) ?></div>
                                    <div class="text-muted small">NIS: <?= esc($p['nis']) ?></div>
                                </td>
                                <td><span class="text-danger fw-bold"><?= esc($p['nama_pelanggaran']) ?></span></td>
                                <td class="text-center"><span class="badge bg-danger"><?= esc($p['poin']) ?> Poin</span></td>
                                <td><?= esc($p['keterangan']) ?></td>
                                <td>
                                    <span class="badge bg-secondary text-uppercase"><?= esc($p['pelapor_role']) ?></span>
                                </td>
                                <td class="text-center">
                                    <form action="<?= base_url('gurubk/pelanggaran/deletePelanggaran') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus riwayat pelanggaran ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($pelanggaran)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pelanggaran yang dilaporkan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('layout/footer') ?>


