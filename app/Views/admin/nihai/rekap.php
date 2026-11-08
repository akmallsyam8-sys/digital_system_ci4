<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                <a href="<?= base_url('admin/nihai') ?>" class="btn-header-back">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <span class="badge-header-glass">
                    <i class="bi bi-mortarboard-fill opacity-75"></i>
                    <?= esc($periode['nama_program']) ?> <span class="opacity-50 mx-1">&bull;</span> <?= esc($periode['nama_tahun']) ?> (<?= esc($periode['semester']) ?>)
                </span>
            </div>
            <h3 class="m-0 text-white fw-bold"><i class="bi bi-table me-2"></i> Rekapitulasi Nilai & Kelulusan Nihai</h3>
            <p class="text-white-50 mb-0 small">Matriks perolehan nilai seluruh mata ujian, total akumulasi poin, rata-rata, dan status predikat kelulusan santri.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if (!empty($semua_periode) && count($semua_periode) > 1): ?>
                <div class="header-select-agenda">
                    <span class="agenda-label"><i class="bi bi-calendar3"></i> Agenda:</span>
                    <select class="form-select form-select-sm" onchange="location.href='<?= base_url('admin/nihai/rekap/') ?>/' + this.value">
                        <?php foreach ($semua_periode as $sp): ?>
                            <option value="<?= $sp['id'] ?>" <?= $sp['id'] == $periode['id'] ? 'selected' : '' ?>>
                                <?= esc($sp['nama_program']) ?> - <?= esc($sp['nama_periode']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <a href="<?= base_url('admin/nihai/export_excel/' . $periode['id']) ?>" class="btn btn-header-excel">
                <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
            </a>
            <a href="<?= base_url('admin/nihai/cetak_rekap/' . $periode['id']) ?>" target="_blank" class="btn btn-header-light">
                <i class="bi bi-printer-fill me-1"></i> Cetak Lembar Rekap
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FLASH MESSAGES -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('success') ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <!-- NAV TABS PERIODE (Segmented Control Modern) -->
        <div class="nihai-tabs-container mb-4">
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/ujian/' . $periode['id']) ?>">
                <i class="bi bi-journal-check"></i> 1. Daftar Mata Ujian
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/peserta/' . $periode['id']) ?>">
                <i class="bi bi-people-fill"></i> 2. Ploting Peserta
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/predikat/' . $periode['id']) ?>">
                <i class="bi bi-trophy"></i> 3. Pengaturan Predikat
            </a>
            <a class="nihai-tab-link active" href="<?= base_url('admin/nihai/rekap/' . $periode['id']) ?>">
                <i class="bi bi-table"></i> 4. Rekap dan Cetak <span class="nihai-tab-badge"><?= count($peserta) ?></span>
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/pengaturan/' . $periode['id']) ?>">
                <i class="bi bi-file-earmark-text-fill"></i> 5. Pengaturan Dokumen & SKL
            </a>
        </div>

        <!-- MATRIKS TABLE CARD -->
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
            <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Matriks Nilai Ujian Kelulusan Nihai</h5>
                    <div class="text-muted small d-flex align-items-center gap-2 flex-wrap">
                        <span>Standar Lulus Minimal: <span class="badge bg-secondary"><?= number_format($periode['min_total_poin_lulus'], 2) ?> Poin</span></span>
                        <span>&bull;</span>
                        <span>Mata Ujian: <span class="badge bg-primary"><?= count($ujian_list) ?> Ujian</span></span>
                        <span>&bull;</span>
                        <span>Peserta: <span class="badge bg-dark"><?= count($peserta) ?> Santri</span></span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm" style="max-width: 260px;">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchSantriRekap" class="form-control border-start-0 rounded-end-pill" placeholder="Cari nama santri / NIS...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" id="tableMatriksRekap" data-no-pagination="true" style="font-size: 0.875rem;">
                    <thead class="table-light text-center">
                        <tr>
                            <th rowspan="2" class="align-middle bg-light text-center" style="width: 45px;">No</th>
                            <th rowspan="2" class="align-middle bg-light" style="min-width: 140px;">No. Syahadah</th>
                            <th rowspan="2" class="align-middle bg-light text-start" style="min-width: 180px;">Nama Santri</th>
                            <th colspan="<?= max(1, count($ujian_list)) ?>" class="text-center table-header-matrix-group py-2">
                                <i class="bi bi-journal-check me-1"></i> Mata Ujian Nihai (Skala 0 - 100)
                            </th>
                            <th rowspan="2" class="align-middle bg-light text-primary fw-bold" style="min-width: 100px;">Total Poin</th>
                            <th rowspan="2" class="align-middle bg-light" style="min-width: 85px;">Rata-rata</th>
                            <th rowspan="2" class="align-middle bg-light" style="min-width: 120px;">Predikat</th>
                            <th rowspan="2" class="align-middle bg-light" style="min-width: 110px;">Status</th>
                            <th rowspan="2" class="align-middle bg-light text-center" style="min-width: 150px;">Cetak Transkrip</th>
                        </tr>
                        <tr>
                            <?php if (empty($ujian_list)): ?>
                                <th class="text-muted py-2 bg-light fst-italic">(Belum ada mata ujian)</th>
                            <?php else: ?>
                                <?php foreach ($ujian_list as $u): ?>
                                    <th class="py-2 px-2 bg-light text-center" style="font-size: 0.8rem; font-weight: 600; min-width: 100px;" title="<?= esc($u['nama_ujian']) ?>">
                                        <div class="text-dark fw-bold"><?= esc($u['nama_ujian']) ?></div>
                                        <?php if (!empty($u['nama_ujian_arab'])): ?>
                                            <div class="text-muted small font-arabic fw-normal" dir="rtl"><?= esc($u['nama_ujian_arab']) ?></div>
                                        <?php endif; ?>
                                        <span class="badge bg-secondary-subtle text-secondary border mt-1" style="font-size: 0.7rem;">KKM: <?= number_format($u['kkm'], 0) ?></span>
                                    </th>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($peserta)): ?>
                            <tr>
                                <td colspan="<?= 8 + max(1, count($ujian_list)) ?>" class="text-center py-5 text-muted">
                                    <i class="bi bi-people display-6 d-block mb-2 text-secondary opacity-50"></i>
                                    Belum ada peserta santri yang didaftarkan pada periode ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($peserta as $idx => $p): ?>
                                <tr class="row-rekap-santri">
                                    <td class="text-center text-muted fw-bold"><?= $idx + 1 ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-monospace px-2 py-1">
                                            <?= esc($p['nomor_syahadah'] ?: '-') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($p['nama']) ?></div>
                                        <div class="text-muted small font-monospace"><?= esc($p['nis']) ?> • <?= esc($p['nama_kelas']) ?></div>
                                    </td>

                                    <!-- KOLOM NILAI PER UJIAN -->
                                    <?php if (empty($ujian_list)): ?>
                                        <td class="text-center text-muted fst-italic">-</td>
                                    <?php else: ?>
                                        <?php foreach ($ujian_list as $u): ?>
                                            <?php 
                                                $n_val = $nilai_map[$p['id']][$u['id']] ?? null;
                                            ?>
                                            <td class="text-center font-monospace">
                                                <?php if ($n_val !== null): ?>
                                                    <span class="<?= (float)$n_val < (float)$u['kkm'] ? 'text-danger fw-bold' : 'text-dark fw-semibold' ?>">
                                                        <?= number_format((float)$n_val, 1) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted opacity-50">-</span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <!-- TOTAL POIN -->
                                    <td class="text-center fw-bold text-primary fs-6 bg-light">
                                        <?= number_format($p['total_poin_akhir'], 2) ?>
                                    </td>

                                    <!-- RATA-RATA -->
                                    <td class="text-center fw-semibold">
                                        <?= number_format($p['rata_rata_akhir'], 2) ?>
                                    </td>

                                    <!-- PREDIKAT -->
                                    <td class="text-center">
                                        <?php if (!empty($p['nama_predikat']) && $p['nama_predikat'] !== '-'): ?>
                                            <div class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1 rounded-pill">
                                                <?= esc($p['nama_predikat']) ?>
                                            </div>
                                            <?php if (!empty($p['nama_predikat_arab']) && $p['nama_predikat_arab'] !== '-'): ?>
                                                <div class="text-muted small font-arabic" dir="rtl"><?= esc($p['nama_predikat_arab']) ?></div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- STATUS KELULUSAN -->
                                    <td class="text-center">
                                        <?php if ($p['status_kelulusan'] === 'Lulus'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-1 rounded-pill fw-semibold">
                                                <i class="bi bi-check-circle me-1"></i> Lulus
                                            </span>
                                        <?php elseif ($p['status_kelulusan'] === 'Tidak Lulus'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1 rounded-pill fw-semibold">
                                                <i class="bi bi-x-circle me-1"></i> Tidak Lulus
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-2 py-1 rounded-pill fw-semibold">
                                                <i class="bi bi-hourglass-split me-1"></i> Belum Selesai
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- CETAK TRANSKRIP & SKL -->
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            <a href="<?= base_url('admin/nihai/cetak_skl/' . $p['id']) ?>" target="_blank" class="btn-action-skl" title="Cetak Surat Keterangan Kelulusan (SKL - Hal 1)">
                                                <i class="bi bi-file-earmark-text-fill me-1"></i> SKL
                                            </a>
                                            <a href="<?= base_url('admin/nihai/cetak_transkrip_arab/' . $p['id']) ?>" target="_blank" class="btn-action-print" title="Cetak Transkrip Arab (Kasyful Darajat)">
                                                <i class="bi bi-printer-fill me-1"></i> Arab
                                            </a>
                                            <a href="<?= base_url('admin/nihai/cetak_transkrip_id/' . $p['id']) ?>" target="_blank" class="btn-action-print-indo" title="Cetak Transkrip Bahasa Indonesia">
                                                <i class="bi bi-printer-fill me-1"></i> Indo
                                            </a>
                                            <a href="<?= base_url('admin/nihai/export_transkrip_word/' . $p['id']) ?>" class="btn-action-word" title="Export Transkrip Word (.docx)">
                                                <i class="bi bi-file-earmark-word-fill me-1"></i> Word
                                            </a>
                                        </div>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchSantriRekap');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.row-rekap-santri');
            rows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }
});
</script>

<?= view('layout/footer') ?>
