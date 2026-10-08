<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
.dashboard-header {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-radius: 1rem;
    padding: 2.5rem;
    color: white;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
}
.dashboard-header::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    transform: rotate(45deg);
}
.table-modern {
    border-collapse: separate;
    border-spacing: 0 8px;
}
.table-modern thead th {
    border-bottom: none;
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.5px;
    color: #64748b;
    padding: 1rem;
}
.table-modern tbody tr {
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    transition: transform 0.2s;
}
.table-modern tbody tr:hover {
    transform: scale(1.01);
    z-index: 10;
    position: relative;
}
.table-modern tbody td {
    border: none;
    padding: 1.25rem 1rem;
    vertical-align: middle;
}
.table-modern tbody td:first-child { border-top-left-radius: 0.75rem; border-bottom-left-radius: 0.75rem; }
.table-modern tbody td:last-child { border-top-right-radius: 0.75rem; border-bottom-right-radius: 0.75rem; }
</style>

<div class="content-wrapper">
    <div class="dashboard-header">
        <h2 class="fw-bold mb-2">Histori Kedisiplinan Lintas Tahun</h2>
        <p class="mb-0 opacity-75">Pantau jejak rekam kedisiplinan saya di tahun-tahun sebelumnya</p>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="" method="GET" class="d-flex align-items-end gap-3">
                <div style="flex-grow: 1; max-width: 300px;">
                    <label class="form-label fw-bold small text-muted">Filter Tahun Ajaran</label>
                    <select class="form-select border-2" name="ta" onchange="this.form.submit()">
                        <option value="all" <?= $id_ta == 'all' ? 'selected' : '' ?>>-- Tampilkan Semua --</option>
                        <?php foreach($semua_ta as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= $id_ta == $t['id'] ? 'selected' : '' ?>>
                                <?= $t['nama_tahun'] ?> <?= $t['semester'] ?> <?= $t['is_active'] ? '(Saat Ini)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="bi bi-funnel-fill me-1"></i> Terapkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Tables -->
    <div class="row">
        <div class="col-12">
            <ul class="nav nav-pills mb-3 gap-2" id="historiTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 rounded-pill fw-bold" id="pelanggaran-tab" data-bs-toggle="pill" data-bs-target="#pelanggaran" type="button" role="tab">
                        <i class="bi bi-x-circle me-1"></i> Histori Pelanggaran
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 rounded-pill fw-bold" id="penghargaan-tab" data-bs-toggle="pill" data-bs-target="#penghargaan" type="button" role="tab">
                        <i class="bi bi-check-circle me-1"></i> Histori Penghargaan
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="historiTabsContent">
                <!-- TAB PELANGGARAN -->
                <div class="tab-pane fade show active" id="pelanggaran" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <?php if(empty($histori_pelanggaran)): ?>
                                <div class="text-center py-5">
                                    <h5 class="text-muted fw-bold">Tidak ada catatan pelanggaran.</h5>
                                    <p class="text-muted small">Pertahankan sikap disiplin kamu!</p>
                                </div>
                            <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-modern" id="dtPelanggaran">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Tahun Ajaran</th>
                                            <th>Pelanggaran / Kasus</th>
                                            <th>Keterangan</th>
                                            <th>Poin Minus</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($histori_pelanggaran as $p): ?>
                                        <tr>
                                            <td class="text-nowrap fw-bold"><?= date('d M Y', strtotime($p['tanggal'])) ?></td>
                                            <td class="text-nowrap"><span class="badge bg-light text-dark border"><?= $p['nama_tahun'] ?: '-' ?></span></td>
                                            <td class="fw-bold text-danger"><?= esc($p['nama_pelanggaran']) ?></td>
                                            <td><div style="max-width:300px; white-space:normal;" class="small text-muted"><?= esc($p['keterangan']) ?></div></td>
                                            <td class="text-danger fw-bold fs-5">-<?= $p['poin'] ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- TAB PENGHARGAAN -->
                <div class="tab-pane fade" id="penghargaan" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <?php if(empty($histori_penghargaan)): ?>
                                <div class="text-center py-5">
                                    <h5 class="text-muted fw-bold">Belum ada catatan penghargaan.</h5>
                                    <p class="text-muted small">Terus ukir prestasi dan dapatkan penghargaan!</p>
                                </div>
                            <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-modern" id="dtPenghargaan">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Tahun Ajaran</th>
                                            <th>Penghargaan</th>
                                            <th>Keterangan</th>
                                            <th>Poin Bonus</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($histori_penghargaan as $p): ?>
                                        <tr>
                                            <td class="text-nowrap fw-bold"><?= date('d M Y', strtotime($p['tanggal'])) ?></td>
                                            <td class="text-nowrap"><span class="badge bg-light text-dark border"><?= $p['nama_tahun'] ?: '-' ?></span></td>
                                            <td class="fw-bold text-success"><?= esc($p['nama_penghargaan']) ?></td>
                                            <td><div style="max-width:300px; white-space:normal;" class="small text-muted"><?= esc($p['keterangan']) ?></div></td>
                                            <td class="text-success fw-bold fs-5">+<?= $p['poin'] ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#dtPelanggaran').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
        pageLength: 15,
        ordering: false
    });
    $('#dtPenghargaan').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
        pageLength: 15,
        ordering: false
    });
});
</script>

<?= view('layout/footer') ?>
