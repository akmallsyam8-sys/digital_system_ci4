<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-award-fill me-2"></i> Hasil Imtihan Nihai (Ujian Kelulusan Akhir)</h3>
            <p>Lembar rekapitulasi capaian ujian kelulusan santri tingkat akhir dan transkrip nilai syahadah.</p>
        </div>
        <?php if ($terdaftar && $peserta): ?>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= base_url('siswa/nihai/cetak_skl/' . $peserta['id']) ?>" target="_blank" class="btn btn-warning rounded-pill px-3 py-2 shadow-sm fw-semibold text-dark">
                    <i class="bi bi-file-earmark-text-fill me-1"></i> Cetak SKL
                </a>
                <a href="<?= base_url('siswa/nihai/cetak_transkrip_arab/' . $peserta['id']) ?>" target="_blank" class="btn btn-light rounded-pill px-3 py-2 shadow-sm fw-semibold">
                    <i class="bi bi-printer me-1"></i> Transkrip Arab
                </a>
                <a href="<?= base_url('siswa/nihai/cetak_transkrip_id/' . $peserta['id']) ?>" target="_blank" class="btn btn-outline-light rounded-pill px-3 py-2 shadow-sm fw-semibold">
                    <i class="bi bi-printer me-1"></i> Transkrip Indo
                </a>
                <a href="<?= base_url('siswa/nihai/export_transkrip_word/' . $peserta['id']) ?>" class="btn btn-primary rounded-pill px-3 py-2 shadow-sm fw-semibold" style="background-color: #2b579a; border-color: #ffffff;">
                    <i class="bi bi-file-earmark-word-fill me-1"></i> Word (.docx)
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div class="px-2 px-md-4">
        <!-- FLASH MESSAGES -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <?php if (!$terdaftar): ?>
            <!-- EMPTY STATE JIKA BELUM TERDAFTAR -->
            <div class="card border-0 shadow-sm rounded-4 bg-white p-5 text-center my-4">
                <div class="mb-3 text-muted">
                    <i class="bi bi-mortarboard display-3 opacity-50"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Anda Belum Terdaftar di Ujian Akhir (Nihai)</h4>
                <p class="text-muted small mx-auto mb-0" style="max-width: 500px;">
                    Modul ini dikhususkan bagi santri tingkat akhir yang telah ditetapkan mengikuti agenda Imtihan Nihai oleh Bagian Pendidikan Pondok Pesantren. Jika Anda santri tingkat akhir namun belum terdaftar, silakan konfirmasi kepada wali kelas atau admin pendidikan.
                </p>
            </div>
        <?php else: ?>
            <!-- STATS HERO CARD -->
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-6">
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-2 fw-semibold">
                                <?= esc($peserta['nama_program']) ?> • <?= esc($peserta['nama_tahun']) ?>
                            </span>
                            <h4 class="fw-bold text-dark mb-1"><?= esc($peserta['nama_periode']) ?></h4>
                            <div class="text-muted small mb-3">
                                No. Syahadah / Ijazah: <strong class="font-monospace text-dark"><?= esc($peserta['nomor_syahadah'] ?: '-') ?></strong>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <?php if ($peserta['status_kelulusan'] === 'Lulus'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 rounded-pill fs-6 fw-semibold">
                                        <i class="bi bi-check-circle-fill me-1"></i> DINYATAKAN LULUS
                                    </span>
                                <?php elseif ($peserta['status_kelulusan'] === 'Tidak Lulus'): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2 rounded-pill fs-6 fw-semibold">
                                        <i class="bi bi-x-circle-fill me-1"></i> TIDAK LULUS
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 py-2 rounded-pill fs-6 fw-semibold">
                                        <i class="bi bi-hourglass-split me-1"></i> PROSES PENILAIAN
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($peserta['nama_predikat'])): ?>
                                    <span class="badge bg-primary px-3 py-2 rounded-pill fs-6 fw-semibold">
                                        Predikat: <?= esc($peserta['nama_predikat']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="row g-2 text-center">
                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-4">
                                        <div class="text-muted small fw-semibold">Total Poin Diraih</div>
                                        <div class="fs-3 fw-bold text-primary"><?= number_format($peserta['total_poin_akhir'], 2) ?></div>
                                        <div class="text-muted small">Min. Lulus: <?= number_format($peserta['min_total_poin_lulus'], 0) ?> Poin</div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-4">
                                        <div class="text-muted small fw-semibold">Nilai Rata-rata</div>
                                        <div class="fs-3 fw-bold text-success"><?= number_format($peserta['rata_rata_akhir'], 2) ?></div>
                                        <div class="text-muted small">Dari <?= count($ujian) ?> Mata Ujian</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL DAFTAR MATA UJIAN & NILAI -->
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-5">
                <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">Rincian Perolehan Nilai Mata Ujian</h5>
                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                        <?= count($ujian) ?> Mata Ujian
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Mata Ujian (Indonesia / Arab)</th>
                                <th>Guru Penguji</th>
                                <th class="text-center">KKM</th>
                                <th class="text-center">Nilai Angka</th>
                                <th class="text-center">Kualifikasi</th>
                                <th>Catatan Penguji</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ujian as $idx => $u): ?>
                                <?php
                                    $n_row = $nilai_map[$u['id']] ?? null;
                                    $score = $n_row ? $n_row['nilai_akhir_ujian'] : null;
                                    $catatan = $n_row ? $n_row['catatan_penguji'] : '';

                                    $pred_label = '-';
                                    if ($score !== null) {
                                        if ($score >= 90) $pred_label = 'Mumtaz';
                                        elseif ($score >= 80) $pred_label = 'Jayyid Jiddan';
                                        elseif ($score >= 70) $pred_label = 'Jayyid';
                                        elseif ($score >= 60) $pred_label = 'Maqbul';
                                        else $pred_label = 'Rasib';
                                    }
                                ?>
                                <tr>
                                    <td class="text-center text-muted fw-bold"><?= $idx + 1 ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($u['nama_ujian']) ?></div>
                                        <?php if (!empty($u['nama_ujian_arab'])): ?>
                                            <div class="text-muted small font-arabic" dir="rtl"><?= esc($u['nama_ujian_arab']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-secondary"><?= esc($u['nama_guru']) ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1">
                                            <?= number_format($u['kkm'], 0) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($score !== null): ?>
                                            <span class="fs-6 fw-bold <?= (float)$score < (float)$u['kkm'] ? 'text-danger' : 'text-primary' ?>">
                                                <?= number_format((float)$score, 1) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small">Belum Dinilai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($score !== null): ?>
                                            <span class="badge bg-light text-dark border px-2 py-1 rounded-pill">
                                                <?= $pred_label ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="text-muted small"><?= esc($catatan ?: '-') ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= view('layout/footer') ?>
