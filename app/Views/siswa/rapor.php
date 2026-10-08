<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<style>
    @media print {
        body { visibility: hidden; }
        #print-area, #print-area * { visibility: visible; }
        #print-area { position: absolute; left: 0; top: 0; width: 100%; padding: 20px; }
        .no-print { display: none !important; }
    }
    .table-responsive table th,
    .table-responsive table td,
    .table-responsive table div {
        white-space: nowrap !important;
    }
</style>
<div class="content-wrapper">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center align-items-md-start gap-3 mb-4 pt-3 px-2 px-md-4 text-center text-md-start">
        <div>
            <h3 class="fw-bold m-0 text-gradient"><i class="bi bi-person-lines-fill text-primary me-2"></i> Rapor Digital (Report Card)</h3>
            <p class="text-muted mb-0 mt-2">Capaian akademik Anda untuk semester saat ini.</p>
        </div>
        <div class="d-flex justify-content-center gap-2 w-100" style="max-width: 350px;">
            <?php if (isset($is_history) && $is_history): ?>
                <a href="<?= base_url('siswa/rapor/history') ?>" class="btn btn-light shadow-sm rounded-pill px-4 w-100"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <?php endif; ?>
            <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm w-100" onclick="window.print()">
                <i class="bi bi-printer me-2"></i> Cetak / Save PDF
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div id="print-area">
            <!-- Header Raport -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
                <div class="card-body p-3 p-md-4">
                    <div class="row text-dark">
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0" data-no-pagination="true">
                                <tr><td width="150" class="fw-bold text-muted">Nama Siswa</td><td>: <strong><?= esc($siswa['nama']) ?></strong></td></tr>
                                <tr><td class="fw-bold text-muted">NIS</td><td>: <?= esc($siswa['nis']) ?></td></tr>
                                <tr><td class="fw-bold text-muted">Kelas</td><td>: <?= esc($siswa['nama_kelas']) ?></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless table-sm mb-0" data-no-pagination="true">
                                <tr><td width="150" class="fw-bold text-muted">Tahun Ajaran</td><td>: <?= esc($tahun_aktif['nama_tahun']) ?></td></tr>
                                <tr><td class="fw-bold text-muted">Semester</td><td>: <?= esc($tahun_aktif['semester']) ?></td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Nilai -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4">
                    <h5 class="fw-bold text-dark"><i class="bi bi-journal-text text-primary me-2"></i> Capaian Hasil Belajar</h5>
                    <h6 class="fw-bold mb-2">A. Pelajaran Pokok </h6>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 50px;">No</th>
                                    <th>Mata Pelajaran</th>
                                    <th class="text-center">KKM</th>
                                    <th class="text-center">Kuis</th>
                                    <th class="text-center">UAS (PAS)</th>
                                    <th class="text-center bg-light fw-bold">Nilai Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1; 
                                if(empty($rekap_nilai)): 
                                ?>
                                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data nilai.</td></tr>
                                <?php else: 
                                    foreach($rekap_nilai as $mapel => $n): 
                                        $kuis = $n['Kuis'] ?? 0;
                                        $uas = $n['UAS'] ?? 0;
                                        
                                        $b_kuis = $pengaturan_rapor['bobot_kuis'] / 100;
                                        $b_uas = $pengaturan_rapor['bobot_uas'] / 100;
                                        $b_poin = $pengaturan_rapor['bobot_poin'] / 100;
                                        $poin_siswa = min(max((float)$poin['poin_akhir'], 0), 100);
                                        
                                        $rata = ($kuis * $b_kuis) + ($uas * $b_uas) + ($poin_siswa * $b_poin);
                                        $rata = round($rata, 1);
                                        $is_lulus = $rata >= ($n['kkm'] ?? 75);
                                ?>
                                    <tr>
                                        <td class="text-center text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold"><?= esc($n['asli'] ?? $mapel) ?></div>
                                            <?php if(strpos($mapel, '(') !== false): 
                                                $bidang = substr($mapel, strpos($mapel, '('));
                                            ?>
                                                <small class="text-muted"><?= esc($bidang) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center fw-bold text-muted"><?= esc($n['kkm'] ?? 75) ?></td>
                                        <td class="text-center"><?= $kuis > 0 ? $kuis : '-' ?></td>
                                        <td class="text-center"><?= $uas > 0 ? $uas : '-' ?></td>
                                        <td class="text-center bg-light fw-bold <?= $is_lulus ? 'text-primary' : 'text-danger' ?>">
                                            <?= $rata > 0 ? $rata : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <?php if (!empty($ujian_lisan) || !empty($ujian_praktek) || !empty($ujian_lainnya)): ?>
            <!-- Tabel Ujian Khusus -->
            <div class="row mb-4">
                <?php if (!empty($ujian_lisan)): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">B. Ujian Lisan (Syafahi)</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 50px;">No</th>
                                            <th>Materi Ujian</th>
                                            <th class="text-center">KKM</th>
                                            <th class="text-center">Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $nu = 1; foreach($ujian_lisan as $ul): ?>
                                        <tr>
                                            <td class="text-center text-muted"><?= $nu++ ?></td>
                                            <td>
                                                <div class="fw-bold"><?= esc($ul['nama_ujian']) ?></div>
                                            </td>
                                            <td class="text-center fw-bold text-success"><?= esc($ul['kkm']) ?></td>
                                            <td class="text-center fw-bold text-primary"><?= esc($ul['nilai']) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($ujian_praktek)): ?>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">C. Ujian Praktek (Amali)</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 50px;">No</th>
                                            <th>Materi Ujian</th>
                                            <th class="text-center">KKM</th>
                                            <th class="text-center">Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $nu = 1; foreach($ujian_praktek as $up): ?>
                                        <tr>
                                            <td class="text-center text-muted"><?= $nu++ ?></td>
                                            <td>
                                                <div class="fw-bold"><?= esc($up['nama_ujian']) ?></div>
                                            </td>
                                            <td class="text-center fw-bold text-success"><?= esc($up['kkm']) ?></td>
                                            <td class="text-center fw-bold text-primary"><?= esc($up['nilai']) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($ujian_lainnya)): ?>
                <div class="col-md-6 mt-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3">C. Ujian Lainnya</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 50px;">No</th>
                                            <th>Materi Ujian</th>
                                            <th class="text-center">KKM</th>
                                            <th class="text-center">Nilai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $nu = 1; foreach($ujian_lainnya as $ulain): ?>
                                        <tr>
                                            <td class="text-center text-muted"><?= $nu++ ?></td>
                                            <td>
                                                <div class="fw-bold"><?= esc($ulain['nama_ujian']) ?></div>
                                            </td>
                                            <td class="text-center fw-bold text-success"><?= esc($ulain['kkm']) ?></td>
                                            <td class="text-center fw-bold text-primary"><?= esc($ulain['nilai']) ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="row">
                <!-- Tabel Kedisiplinan -->
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold text-dark"><i class="bi bi-person-badge text-warning me-2"></i> Kedisiplinan & Prestasi</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-6">
                                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Absensi</h6>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 bg-transparent border-bottom px-0 py-2">
                                            <span><i class="bi bi-check-circle text-success me-2"></i> Hadir</span>
                                            <span class="badge bg-success rounded-pill"><?= $rekap_presensi['Hadir'] ?> hari</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 bg-transparent border-bottom px-0 py-2">
                                            <span><i class="bi bi-thermometer-half text-warning me-2"></i> Sakit</span>
                                            <span class="badge bg-warning rounded-pill"><?= $rekap_presensi['Sakit'] ?> hari</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 bg-transparent border-bottom px-0 py-2">
                                            <span><i class="bi bi-envelope-paper text-info me-2"></i> Izin</span>
                                            <span class="badge bg-info rounded-pill"><?= $rekap_presensi['Izin'] ?> hari</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 bg-transparent px-0 py-2">
                                            <span><i class="bi bi-x-circle text-danger me-2"></i> Alpha</span>
                                            <span class="badge bg-danger rounded-pill"><?= $rekap_presensi['Alpha'] ?> hari</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-6 border-start ps-3">
                                    <h6 class="fw-bold mb-3 small text-muted text-uppercase">Ringkasan</h6>
                                    
                                    <div class="mb-4">
                                        <div class="text-muted small mb-1">Poin Santri</div>
                                        <div class="fs-3 fw-bold <?= $poin['poin_akhir'] < 0 ? 'text-danger' : 'text-success' ?>">
                                            <?= (float)$poin['poin_akhir'] ?>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <div class="text-muted small mb-1">Jumlah Total Nilai</div>
                                        <div class="fs-3 fw-bold text-primary">
                                            <?= round($total_nilai_akhir, 1) ?>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="text-muted small mb-1">Peringkat Kelas</div>
                                        <div class="fs-3 fw-bold text-warning">
                                            #<?= $peringkat ?> <span class="fs-6 text-muted fw-normal">dari <?= $total_siswa_kelas ?> siswa</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Catatan Wali Kelas -->
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold text-dark"><i class="bi bi-chat-left-text text-info me-2"></i> Catatan Wali Kelas</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="border rounded-3 p-3 text-dark fst-italic h-100" style="min-height: 100px;">
                                <?= empty($catatan) ? 'Belum ada catatan dari Wali Kelas.' : nl2br(esc($catatan)) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik Hafalan -->
            <div class="row mt-2">
                <div class="col-12 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 glass-panel">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold text-dark"><i class="bi bi-book text-success me-2"></i> Capaian Hafalan (Tahun Ini)</h5>
                        </div>
                        <div class="card-body p-4">
                            <?php if (empty($statistik_hafalan)): ?>
                                <p class="text-muted mb-0">Belum ada data setoran hafalan pada tahun ajaran ini.</p>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach ($statistik_hafalan as $nama_bagian => $stat): 
                                        $capaian = (int)$stat['capaian_terakhir'];
                                        $total = (int)$stat['total_satuan_kecil'];
                                        $persen = $total > 0 ? round(($capaian / $total) * 100) : 0;
                                        if($persen > 100) $persen = 100;
                                        
                                        $color = 'bg-primary';
                                        if($persen < 40) $color = 'bg-danger';
                                        elseif($persen < 75) $color = 'bg-warning';
                                        elseif($persen == 100) $color = 'bg-success';
                                    ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                                            <span class="fw-semibold text-dark"><?= esc($nama_bagian) ?></span>
                                            <span class="small text-muted fw-bold"><?= $persen ?>% (<?= $capaian ?>/<?= $total ?>)</span>
                                        </div>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar <?= $color ?>" role="progressbar" style="width: <?= $persen ?>%;" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1">
                                            <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-calendar-check me-1"></i> Terakhir: <?= date('d M', strtotime($stat['setoran_terakhir'])) ?></small>
                                            <small class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-arrow-repeat me-1"></i> <?= $stat['total_setoran'] ?> setoran</small>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-none d-print-flex justify-content-between mt-5 pt-5 text-center">
                <div style="width: 250px;">
                    <p class="mb-5 pb-4">Mengetahui,<br>Orang Tua/Wali</p>
                    <p class="border-bottom border-dark mb-0"></p>
                </div>
                <div style="width: 250px;">
                    <p class="mb-5 pb-4">Wali Kelas,</p>
                    <p class="border-bottom border-dark mb-0"></p>
                </div>
            </div>
            
        </div>
    </div>
</div>
<?= view('layout/footer') ?>



