<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* ── Hero Header ── */
.dashboard-header {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 55%, #1e40af 100%);
    border-radius: 20px;
    padding: 2.2rem 2.5rem;
    color: white;
    margin-bottom: 1.5rem;
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.15);
}
.dashboard-header::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 320px; height: 320px;
    background: radial-gradient(circle, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0) 70%);
    border-radius: 50%;
}
.dashboard-header .header-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.18);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* ── Filter Card ── */
.filter-card {
    background: #ffffff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    margin-bottom: 1.5rem;
}

/* ── Tab Pills ── */
.nav-pills-custom {
    gap: 8px;
    margin-bottom: 1.25rem;
}
.nav-pills-custom .nav-link {
    border-radius: 50px;
    padding: 10px 22px;
    font-weight: 600;
    font-size: 0.9rem;
    color: #64748b;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    transition: all 0.25s ease;
}
.nav-pills-custom .nav-link:hover {
    background: #f8fafc;
    color: #1e293b;
}
.nav-pills-custom .nav-link.active#pelanggaran-tab {
    background: #ef4444;
    color: #ffffff;
    border-color: #ef4444;
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.25);
}
.nav-pills-custom .nav-link.active#penghargaan-tab {
    background: #10b981;
    color: #ffffff;
    border-color: #10b981;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.25);
}

/* ── Table Modern ── */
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
    background: #f8fafc;
}
.table-modern tbody tr {
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    border: 1px solid #f1f5f9;
    transition: transform 0.2s, box-shadow 0.2s;
}
.table-modern tbody tr:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.05);
}
.table-modern tbody td {
    border: none;
    padding: 1.1rem 1rem;
    vertical-align: middle;
}
.table-modern tbody td:first-child { border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
.table-modern tbody td:last-child { border-top-right-radius: 12px; border-bottom-right-radius: 12px; }

/* ── Mobile Item Card View ── */
.mobile-history-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 16px;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    transition: all 0.2s ease;
}
.mobile-history-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* ── Responsive Rules ── */
@media (max-width: 768px) {
    .dashboard-header {
        padding: 18px 16px;
        border-radius: 16px;
        margin-bottom: 1rem;
    }
    .dashboard-header .header-icon {
        width: 48px;
        height: 48px;
        font-size: 22px;
        border-radius: 14px;
    }
    .dashboard-header h3 {
        font-size: 1.3rem;
    }
    .dashboard-header p {
        font-size: 0.8rem;
    }
    .filter-card .card-body {
        padding: 16px !important;
    }
    .nav-pills-custom {
        display: flex;
        flex-wrap: nowrap !important;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding-bottom: 4px;
    }
    .nav-pills-custom::-webkit-scrollbar {
        display: none;
    }
    .nav-pills-custom .nav-item {
        flex-shrink: 0;
    }
    .nav-pills-custom .nav-link {
        padding: 8px 16px;
        font-size: 0.82rem;
    }
    .desktop-table-container {
        display: none !important;
    }
    .mobile-cards-container {
        display: block !important;
    }
}
@media (min-width: 769px) {
    .desktop-table-container {
        display: block !important;
    }
    .mobile-cards-container {
        display: none !important;
    }
}
</style>

<div class="content-wrapper">
    <div class="container-fluid px-2 px-md-4 py-2">
        <!-- Hero Header -->
        <div class="dashboard-header">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-1">Histori Kedisiplinan Lintas Tahun</h3>
                    <p class="mb-0 opacity-80 small">Pantau jejak rekam kedisiplinan dan penghargaan Anda dari semester ke semester.</p>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card filter-card">
            <div class="card-body p-3 p-md-4">
                <form action="" method="GET" class="row g-2 align-items-center">
                    <div class="col-12 col-md-5 col-lg-4">
                        <label class="form-label fw-bold small text-muted mb-1 d-flex align-items-center gap-1">
                            <i class="bi bi-funnel text-primary"></i> Filter Tahun Ajaran
                        </label>
                        <select class="form-select rounded-3 shadow-none border-2" name="ta" onchange="this.form.submit()">
                            <option value="all" <?= $id_ta == 'all' ? 'selected' : '' ?>>-- Tampilkan Semua Tahun Ajaran --</option>
                            <?php foreach($semua_ta as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= $id_ta == $t['id'] ? 'selected' : '' ?>>
                                    <?= esc($t['nama_tahun']) ?> <?= esc($t['semester']) ?> <?= $t['is_active'] ? '🌟 (Aktif)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (!empty($id_ta) && $id_ta != 'all'): ?>
                        <div class="col-12 col-md-auto align-self-end mt-2 mt-md-0">
                            <a href="<?= base_url('siswa/histori_kedisiplinan') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="bi bi-x-circle me-1"></i> Reset Filter
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Tabs Navigasi Pelanggaran & Penghargaan -->
        <div class="row">
            <div class="col-12">
                <ul class="nav nav-pills nav-pills-custom" id="historiTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active d-flex align-items-center gap-2" id="pelanggaran-tab" data-bs-toggle="pill" data-bs-target="#pelanggaran" type="button" role="tab">
                            <i class="bi bi-exclamation-octagon-fill"></i>
                            <span>Histori Pelanggaran</span>
                            <span class="badge rounded-pill bg-white text-danger fw-bold ms-1" style="font-size: 0.75rem;"><?= count($histori_pelanggaran) ?></span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-flex align-items-center gap-2" id="penghargaan-tab" data-bs-toggle="pill" data-bs-target="#penghargaan" type="button" role="tab">
                            <i class="bi bi-trophy-fill"></i>
                            <span>Histori Penghargaan</span>
                            <span class="badge rounded-pill bg-white text-success fw-bold ms-1" style="font-size: 0.75rem;"><?= count($histori_penghargaan) ?></span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="historiTabsContent">
                    <!-- TAB 1: PELANGGARAN -->
                    <div class="tab-pane fade show active" id="pelanggaran" role="tabpanel">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 p-md-4 mb-4">
                            <?php if(empty($histori_pelanggaran)): ?>
                                <div class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="bi bi-shield-check text-success" style="font-size: 3.5rem;"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-1">Alhamdulillah, Tidak Ada Pelanggaran!</h5>
                                    <p class="text-muted small mb-0">Tidak tercatat poin minus pada periode yang dipilih. Pertahankan sikap disiplin kamu!</p>
                                </div>
                            <?php else: ?>
                                <!-- Desktop Table View -->
                                <div class="desktop-table-container table-responsive">
                                    <table class="table table-modern" id="dtPelanggaran">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Tahun Ajaran</th>
                                                <th>Kasus / Pelanggaran</th>
                                                <th>Keterangan</th>
                                                <th class="text-end">Poin Minus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($histori_pelanggaran as $p): ?>
                                            <tr>
                                                <td class="text-nowrap fw-bold text-dark">
                                                    <i class="bi bi-calendar3 me-1 text-muted small"></i>
                                                    <?= date('d M Y', strtotime($p['tanggal'])) ?>
                                                </td>
                                                <td class="text-nowrap">
                                                    <span class="badge bg-light text-dark border px-2.5 py-1.5"><?= esc($p['nama_tahun'] ?: '-') ?></span>
                                                </td>
                                                <td class="fw-bold text-danger"><?= esc($p['nama_pelanggaran']) ?></td>
                                                <td>
                                                    <div style="max-width:320px; white-space:normal;" class="small text-muted">
                                                        <?= esc($p['keterangan'] ?: '-') ?>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1.5 fw-bold fs-6">
                                                        -<?= esc($p['poin']) ?> Poin
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards View (Touch-Friendly) -->
                                <div class="mobile-cards-container">
                                    <?php foreach($histori_pelanggaran as $p): ?>
                                    <div class="mobile-history-card border-start border-4 border-danger">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="fw-bold text-danger mb-0"><?= esc($p['nama_pelanggaran']) ?></h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($p['tanggal'])) ?>
                                                </small>
                                            </div>
                                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1 fw-bold">
                                                -<?= esc($p['poin']) ?>
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top border-light-subtle small">
                                            <span class="badge bg-light text-secondary border">
                                                <?= esc($p['nama_tahun'] ?: '-') ?>
                                            </span>
                                            <span class="text-muted text-truncate ms-2" style="max-width: 200px;">
                                                <?= esc($p['keterangan'] ?: 'Tidak ada keterangan') ?>
                                            </span>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- TAB 2: PENGHARGAAN -->
                    <div class="tab-pane fade" id="penghargaan" role="tabpanel">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-3 p-md-4 mb-4">
                            <?php if(empty($histori_penghargaan)): ?>
                                <div class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="bi bi-trophy text-secondary opacity-50" style="font-size: 3.5rem;"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-1">Belum Ada Catatan Penghargaan</h5>
                                    <p class="text-muted small mb-0">Terus ukir prestasi, berbuat kebaikan, dan tingkatkan kedisiplinan Anda!</p>
                                </div>
                            <?php else: ?>
                                <!-- Desktop Table View -->
                                <div class="desktop-table-container table-responsive">
                                    <table class="table table-modern" id="dtPenghargaan">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Tahun Ajaran</th>
                                                <th>Nama Penghargaan</th>
                                                <th>Keterangan</th>
                                                <th class="text-end">Poin Bonus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($histori_penghargaan as $p): ?>
                                            <tr>
                                                <td class="text-nowrap fw-bold text-dark">
                                                    <i class="bi bi-calendar3 me-1 text-muted small"></i>
                                                    <?= date('d M Y', strtotime($p['tanggal'])) ?>
                                                </td>
                                                <td class="text-nowrap">
                                                    <span class="badge bg-light text-dark border px-2.5 py-1.5"><?= esc($p['nama_tahun'] ?: '-') ?></span>
                                                </td>
                                                <td class="fw-bold text-success"><?= esc($p['nama_penghargaan']) ?></td>
                                                <td>
                                                    <div style="max-width:320px; white-space:normal;" class="small text-muted">
                                                        <?= esc($p['keterangan'] ?: '-') ?>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1.5 fw-bold fs-6">
                                                        +<?= esc($p['poin']) ?> Poin
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Mobile Cards View (Touch-Friendly) -->
                                <div class="mobile-cards-container">
                                    <?php foreach($histori_penghargaan as $p): ?>
                                    <div class="mobile-history-card border-start border-4 border-success">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="fw-bold text-success mb-0"><?= esc($p['nama_penghargaan']) ?></h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($p['tanggal'])) ?>
                                                </small>
                                            </div>
                                            <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 fw-bold">
                                                +<?= esc($p['poin']) ?>
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top border-light-subtle small">
                                            <span class="badge bg-light text-secondary border">
                                                <?= esc($p['nama_tahun'] ?: '-') ?>
                                            </span>
                                            <span class="text-muted text-truncate ms-2" style="max-width: 200px;">
                                                <?= esc($p['keterangan'] ?: 'Tidak ada keterangan') ?>
                                            </span>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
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
    if ($('#dtPelanggaran').length) {
        $('#dtPelanggaran').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
            pageLength: 15,
            ordering: false
        });
    }
    if ($('#dtPenghargaan').length) {
        $('#dtPenghargaan').DataTable({
            language: { url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
            pageLength: 15,
            ordering: false
        });
    }
});
</script>

<?= view('layout/footer') ?>
