<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<style>
    @media print {
        body { visibility: hidden; }
        #print-area, #print-area * { visibility: visible; }
        #print-area { position: absolute; left: 0; top: 0; width: 100%; padding: 20px; }
        .no-print { display: none !important; }
    }
    @media (max-width: 767.98px) {
        .content-wrapper { padding: 10px 8px !important; }
        .detail-header h3 { font-size: 1.25rem !important; }
        .detail-header p { font-size: 0.82rem !important; }
        .card-body { padding: 1rem !important; }
    }
</style>
<div class="content-wrapper">
    <div class="page-header-card no-print">
        <div>
            <h3 class="m-0"><i class="bi bi-person-lines-fill me-2"></i> E-Raport Detail (Histori)</h3>
            <p>Rincian nilai siswa pada tahun ajaran <?= esc($rapor['tahun_ajaran']) ?> Semester <?= esc($rapor['semester']) ?>.</p>
        </div>
        <div>
            <a href="<?= base_url('pendidikan/histori_raport') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold me-1"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            
            <div class="btn-group shadow-sm">
                <button type="button" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-dark fw-semibold" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Print
                </button>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <div id="print-area">
            <!-- Header Raport -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
                <div class="card-body p-4">
                    <div class="row text-dark">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0" data-no-pagination="true">
                                <tr><td width="150" class="fw-bold text-muted">Nama Siswa</td><td>: <strong><?= esc($siswa['nama'] ?? '-') ?></strong></td></tr>
                                <tr><td class="fw-bold text-muted">NIS</td><td>: <?= esc($siswa['nis'] ?? '-') ?></td></tr>
                                <tr><td class="fw-bold text-muted">Kelas Saat Itu</td><td>: <?= esc($kelas['nama_kelas'] ?? '-') ?></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0" data-no-pagination="true">
                                <tr><td width="150" class="fw-bold text-muted">Tahun Ajaran</td><td>: <?= esc($rapor['tahun_ajaran']) ?></td></tr>
                                <tr><td class="fw-bold text-muted">Semester</td><td>: <?= esc($rapor['semester']) ?></td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Capaian Akademik (Dari Arsip) -->
            <div class="card border-0 shadow-sm rounded-4 glass-panel mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-journal-text text-primary me-2"></i> Capaian Akademik (Arsip)</h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="text-center">No</th>
                                    <th>Mata Pelajaran</th>
                                    <th class="text-center" width="80">KKM</th>
                                    <th class="text-center" width="120">Kuis</th>
                                    <th class="text-center" width="120">UAS (PAS)</th>
                                    <th class="text-center fw-bold" width="120">Nilai Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $nilaiData = json_decode($rapor['data_nilai_json'] ?? '[]', true);
                                if (!empty($nilaiData)):
                                    $no = 1;
                                    foreach ($nilaiData as $item):
                                ?>
                                <tr>
                                    <td class="text-center text-muted"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold"><?= esc($item['nama_mapel']) ?></div>
                                    </td>
                                    <td class="text-center fw-bold text-muted"><?= esc($item['kkm'] ?? 75) ?></td>
                                    <td class="text-center"><?= esc($item['rata_tugas'] ?? $item['kuis'] ?? '-') ?></td>
                                    <td class="text-center"><?= esc($item['rata_ujian'] ?? $item['uas'] ?? '-') ?></td>
                                    <td class="text-center fw-bold text-primary"><?= esc($item['nilai_akhir'] ?? '-') ?></td>
                                </tr>
                                <?php 
                                    endforeach;
                                else: 
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Data nilai tidak tersedia.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Catatan Wali Kelas (Dari Arsip) -->
            <div class="card border-0 shadow-sm rounded-4 glass-panel mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-chat-quote-fill text-primary fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-0 text-dark">Catatan Wali Kelas</h5>
                    </div>
                    <div class="p-3 bg-light rounded-3 border fst-italic text-dark">
                        <?= nl2br(esc($rapor['catatan_wali_kelas'] ?? 'Tidak ada catatan.')) ?>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?= view('layout/footer') ?>


