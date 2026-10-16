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
            <h3 class="m-0"><i class="bi bi-file-earmark-bar-graph me-2"></i> Rekapitulasi Kedisiplinan</h3>
            <p>Total akumulasi poin pelanggaran, penghargaan, dan saldo poin per siswa.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-people me-1"></i> <?= count($rekap) ?> Siswa
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <!-- REAL-TIME FILTERS -->
                <div class="row g-2 g-md-3 mb-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold text-muted small">Cari Nama / Kelas / NIS (Real-time)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-3" style="border: 1px solid #dee2e6;"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="kedisiplinanSearch" class="form-control border-start-0 rounded-end-3" style="border: 1px solid #dee2e6;" placeholder="Ketik nama, kelas, atau NIS..." onkeyup="filterKedisiplinanTable()">
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold text-muted small">Filter Status Poin (Real-time)</label>
                        <select id="statusFilter" class="form-select rounded-3" style="border: 1px solid #dee2e6;" onchange="filterKedisiplinanTable()">
                            <option value="">Semua Status</option>
                            <option value="Aman">🟢 Aman (75 - 100+)</option>
                            <option value="SP 1">🔵 SP 1 (50 - 74)</option>
                            <option value="SP 2">🟡 SP 2 (30 - 49)</option>
                            <option value="SP 3 / Kritis">🔴 SP 3 / Kritis (&lt; 30)</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Nama Siswa</th>
                                <th class="border-0 text-center">Kasus</th>
                                <th class="border-0 text-center">Minus (-)</th>
                                <th class="border-0 text-center">Plus (+)</th>
                                <th class="border-0 text-center" style="font-size:1.1em;">Saldo Poin</th>
                                <th class="border-0 rounded-end-2 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($rekap as $r): ?>
                            <?php 
                                $total_kasus = (int)$r['total_kasus'];
                                $total_minus = (int)$r['total_pelanggaran'];
                                $total_plus = (int)$r['total_penghargaan'];
                                $saldo_poin = 100 - $total_minus + $total_plus;
                                
                                $badgeClass = 'bg-success';
                                $status = 'Aman';
                                
                                if ($saldo_poin < 30) {
                                    $badgeClass = 'bg-danger';
                                    $status = 'SP 3 / Kritis';
                                } elseif ($saldo_poin < 50) {
                                    $badgeClass = 'bg-warning text-dark';
                                    $status = 'SP 2';
                                } elseif ($saldo_poin < 75) {
                                    $badgeClass = 'bg-info text-dark';
                                    $status = 'SP 1';
                                }
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($r['nama']) ?></div>
                                    <div class="text-muted small">NIS: <?= esc($r['nis']) ?> | Kelas: <?= esc($r['nama_kelas']) ?></div>
                                </td>
                                <td class="text-center"><span class="badge bg-secondary"><?= $total_kasus ?></span></td>
                                <td class="text-center text-danger fw-bold">
                                    -<?= $total_minus ?>
                                    <?php if (($r['total_pelanggaran_presensi'] ?? 0) > 0 || ($r['total_pelanggaran_agenda'] ?? 0) > 0): ?>
                                        <div class="text-muted mt-1" style="font-size:0.75rem; font-weight:normal; line-height:1.3;">
                                            <span class="d-block text-secondary" style="font-size:0.7rem;">Manual: -<?= $r['total_pelanggaran_manual'] ?></span>
                                            <span class="d-block text-danger" style="font-size:0.7rem;">Presensi: -<?= $r['total_pelanggaran_presensi'] ?></span>
                                            <span class="d-block text-warning text-dark" style="font-size:0.7rem;">Agenda: -<?= $r['total_pelanggaran_agenda'] ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-success fw-bold">+<?= $total_plus ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $saldo_poin < 50 ? 'bg-danger' : 'bg-primary' ?> fs-5 px-3 py-2 rounded-pill shadow-sm">
                                        <?= $saldo_poin ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $badgeClass ?>"><?= $status ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($rekap)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data siswa.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterKedisiplinanTable() {
    const q = document.getElementById('kedisiplinanSearch').value.toLowerCase().trim();
    const status = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('table tbody tr');
    
    rows.forEach(row => {
        if (row.querySelector('td[colspan]')) return; // Skip empty state row
        
        const namaText = row.querySelector('.fw-bold.text-dark')?.textContent.toLowerCase() || '';
        const detailText = row.querySelector('.text-muted.small')?.textContent.toLowerCase() || '';
        const statusBadge = row.querySelector('td:last-child .badge')?.textContent.trim() || '';
        
        const matchSearch = !q || namaText.includes(q) || detailText.includes(q);
        const matchStatus = !status || statusBadge === status;
        
        if (matchSearch && matchStatus) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

<?= view('layout/footer') ?>


