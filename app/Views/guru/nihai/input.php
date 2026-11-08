<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                <a href="<?= base_url('guru/nihai') ?>" class="btn-header-back">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <span class="badge-header-glass">
                    <i class="bi bi-mortarboard-fill opacity-75"></i>
                    <?= esc($ujian['nama_program']) ?> <span class="opacity-50 mx-1">&bull;</span> <?= esc($ujian['nama_periode']) ?>
                </span>
            </div>
            <h3 class="m-0"><i class="bi bi-pencil-square me-2"></i> Input Nilai: <?= esc($ujian['nama_ujian']) ?></h3>
            <?php if (!empty($ujian['nama_ujian_arab'])): ?>
                <div class="text-white-50 font-arabic mt-1" dir="rtl" style="font-size: 1.2rem;"><?= esc($ujian['nama_ujian_arab']) ?></div>
            <?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= base_url('guru/nihai/kriteria/' . $ujian['id']) ?>" class="btn btn-light rounded-pill px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-sliders me-1"></i> Atur Bobot (<?= count($kriteria) ?> Aspek)
            </a>
            <?php if (!$is_expired && !empty($peserta)): ?>
                <button type="submit" form="formNilaiNihai" class="btn btn-success rounded-pill px-4 py-2 shadow-sm fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Seluruh Nilai
                </button>
            <?php endif; ?>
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

        <!-- STATUS WARNING BANNER -->
        <?php if ($is_expired): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                <i class="bi bi-lock-fill fs-3 me-3 text-danger"></i>
                <div>
                    <h6 class="fw-bold mb-1 text-danger">Agenda Imtihan Nihai Telah Ditandai Selesai (Form Terkunci)</h6>
                    <div class="small text-muted">
                        Periode ujian ini saat ini telah ditutup oleh Administrator, sehingga form nilai berada dalam mode baca saja (Read-Only). Jika memerlukan perpanjangan waktu untuk menginput atau merevisi nilai santri, silakan hubungi Administrator agar agenda diaktifkan kembali.
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-success bg-opacity-10 border border-success-subtle text-success shadow-sm rounded-4 mb-4 d-flex align-items-center">
                <i class="bi bi-unlock-fill fs-3 me-3 text-success"></i>
                <div>
                    <h6 class="fw-bold mb-0 text-success">Periode Ujian Nihai Aktif (Penilaian Terbuka)</h6>
                    <div class="small text-muted">Silakan input dan simpan nilai santri untuk seluruh aspek penilaian.</div>
                </div>
            </div>
        <?php endif; ?>

        <!-- FORM INPUT NILAI -->
        <form action="<?= base_url('guru/nihai/save_nilai/' . $ujian['id']) ?>" method="post" id="formNilaiNihai">
            <?= csrf_field() ?>

            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-5">
                <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Daftar Santri Peserta Nihai</h5>
                        <div class="text-muted small">
                            KKM: <span class="badge bg-secondary"><?= number_format($ujian['kkm'], 0) ?></span> | Skala Penilaian: 0 &mdash; 100
                        </div>
                    </div>
                    <div>
                        <input type="text" id="filterNamaSantri" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari santri..." style="max-width: 200px;">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap" id="tableSantriNilai">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 45px;">No</th>
                                <th>Nama Santri</th>
                                <th>Kelas</th>
                                <!-- Kolom Aspek Kriteria -->
                                <?php foreach ($kriteria as $k): ?>
                                    <th class="text-center" style="min-width: 110px;">
                                        <div class="fw-bold text-dark"><?= esc($k['nama_kriteria']) ?></div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary small rounded-pill">
                                            <?= number_format($k['bobot'], 0) ?>%
                                        </span>
                                    </th>
                                <?php endforeach; ?>
                                <th class="text-center bg-light" style="min-width: 100px;">
                                    Nilai Akhir
                                </th>
                                <th style="min-width: 180px;">Catatan Penguji</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($peserta)): ?>
                                <tr>
                                    <td colspan="<?= 5 + count($kriteria) ?>" class="text-center py-5 text-muted">
                                        Belum ada peserta santri yang didaftarkan pada periode ini.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($peserta as $idx => $p): ?>
                                    <?php
                                        $final_row = $nilai_akhir_map[$p['id']] ?? null;
                                        $final_score = $final_row ? $final_row['nilai_akhir_ujian'] : null;
                                        $catatan_str = $final_row ? $final_row['catatan_penguji'] : '';
                                    ?>
                                    <tr class="row-santri" data-id-peserta="<?= $p['id'] ?>">
                                        <td class="text-center text-muted fw-bold"><?= $idx + 1 ?></td>
                                        <td>
                                            <div class="fw-bold text-dark santri-nama"><?= esc($p['nama']) ?></div>
                                            <div class="text-muted small font-monospace"><?= esc($p['nis']) ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1">
                                                <?= esc($p['nama_kelas'] ?: '-') ?>
                                            </span>
                                        </td>

                                        <!-- INPUT TIAP KRITERIA -->
                                        <?php foreach ($kriteria as $k): ?>
                                            <?php
                                                $val_crit = $nilai_kriteria_map[$p['id']][$k['id']] ?? '';
                                            ?>
                                            <td class="text-center">
                                                <input type="number" step="0.01" min="0" max="100" 
                                                       name="score[<?= $p['id'] ?>][<?= $k['id'] ?>]" 
                                                       value="<?= $val_crit !== '' ? number_format((float)$val_crit, 1, '.', '') : '' ?>"
                                                       data-bobot="<?= (float)$k['bobot'] ?>"
                                                       class="form-control form-control-sm text-center input-kriteria-score <?= $val_crit !== '' && (float)$val_crit < (float)$ujian['kkm'] ? 'border-danger text-danger' : '' ?>"
                                                       placeholder="0 - 100"
                                                       <?= $is_expired ? 'disabled' : '' ?>>
                                            </td>
                                        <?php endforeach; ?>

                                        <!-- NILAI AKHIR (Dihitung Real-time) -->
                                        <td class="text-center bg-light">
                                            <span class="fw-bold fs-6 label-nilai-akhir text-primary">
                                                <?= $final_score !== null ? number_format((float)$final_score, 1) : '-' ?>
                                            </span>
                                        </td>

                                        <!-- CATATAN -->
                                        <td>
                                            <input type="text" name="catatan[<?= $p['id'] ?>]" value="<?= esc($catatan_str) ?>" 
                                                   class="form-control form-control-sm" placeholder="Catatan penguji (opsional)"
                                                   <?= $is_expired ? 'disabled' : '' ?>>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-light py-3 px-4 d-flex justify-content-between align-items-center">
                    <span class="small text-muted">
                        Total santri: <?= count($peserta) ?> peserta. Nilai akhir dihitung otomatis berdasarkan bobot.
                    </span>
                    <div>
                        <?php if ($is_expired): ?>
                            <button type="button" class="btn btn-secondary rounded-pill px-4 shadow-sm" disabled>
                                <i class="bi bi-lock-fill me-1"></i> Penilaian Terkunci
                            </button>
                        <?php else: ?>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Seluruh Nilai
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Live Calculation per Row
    function calcRow(row) {
        const inputs = row.querySelectorAll('.input-kriteria-score');
        const labelFinal = row.querySelector('.label-nilai-akhir');
        let totalWeighted = 0;
        let hasAnyInput = false;

        inputs.forEach(inp => {
            const val = inp.value;
            const bobot = parseFloat(inp.dataset.bobot) || 100.0;
            if (val !== '' && !isNaN(val)) {
                hasAnyInput = true;
                const score = parseFloat(val);
                totalWeighted += (score * bobot / 100.0);
            }
        });

        if (hasAnyInput) {
            labelFinal.textContent = totalWeighted.toFixed(1);
            if (totalWeighted < <?= (float)$ujian['kkm'] ?>) {
                labelFinal.className = 'fw-bold fs-6 label-nilai-akhir text-danger';
            } else {
                labelFinal.className = 'fw-bold fs-6 label-nilai-akhir text-primary';
            }
        } else {
            labelFinal.textContent = '-';
            labelFinal.className = 'fw-bold fs-6 label-nilai-akhir text-muted';
        }
    }

    document.querySelectorAll('.row-santri').forEach(row => {
        row.querySelectorAll('.input-kriteria-score').forEach(inp => {
            inp.addEventListener('input', function() {
                calcRow(row);
            });
        });
    });

    // 2. Filter / Search Santri
    const searchInp = document.getElementById('filterNamaSantri');
    if (searchInp) {
        searchInp.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            document.querySelectorAll('.row-santri').forEach(row => {
                const name = row.querySelector('.santri-nama').textContent.toLowerCase();
                if (name.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});
</script>

<?= view('layout/footer') ?>
