<div class="row">
    <div class="col-md-12 mb-4">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill text-primary me-2"></i> Grafik Tren Kedisiplinan Lintas Tahun</h5>
            </div>
            <div style="position: relative; height:350px; width:100%">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="glass-card">
            <h5 class="fw-bold mb-4"><i class="bi bi-file-earmark-person-fill text-success me-2"></i> Rapor Karakter Histori</h5>
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Tahun Ajaran</th>
                            <th class="text-center">Penghargaan</th>
                            <th class="text-center">Pelanggaran</th>
                            <th class="text-center">Poin Akhir</th>
                            <th class="text-center">Status Karakter</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($riwayat_poin)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat kedisiplinan.</td></tr>
                        <?php else: ?>
                            <?php foreach($riwayat_poin as $rp): ?>
                            <tr>
                                <td class="fw-bold"><?= $rp['tahun_ajaran'] ?> <?= $rp['is_active'] ? '<span class="badge bg-primary ms-2">Saat Ini</span>' : '' ?></td>
                                <td class="text-center"><span class="text-success fw-bold">+<?= $rp['total_penghargaan'] ?></span></td>
                                <td class="text-center"><span class="text-danger fw-bold">-<?= $rp['total_pelanggaran'] ?></span></td>
                                <td class="text-center fw-bolder fs-5"><?= $rp['poin_akhir'] ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?= $rp['status_color'] ?> px-3 py-2 fs-6 rounded-pill shadow-sm"><?= $rp['status_karakter'] ?></span>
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

