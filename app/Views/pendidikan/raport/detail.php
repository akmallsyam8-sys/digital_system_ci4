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
        .raport-detail-header h3 { font-size: 1.25rem !important; }
        .raport-detail-header p { font-size: 0.82rem !important; }
        .card-body { padding: 1rem !important; }
        .table-responsive table { font-size: 0.82rem !important; }
    }
</style>
<div class="content-wrapper">
    <div class="page-header-card no-print">
        <div>
            <h3 class="m-0"><i class="bi bi-person-lines-fill me-2"></i> E-Raport Detail</h3>
            <p>Rincian capaian nilai akademik dan absensi siswa.</p>
        </div>
        <div class="d-flex align-items-center gap-1 gap-md-2">
            <?php if(isset($is_history) && $is_history): ?>
                <a href="<?= base_url('pendidikan/histori_raport') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <?php else: ?>
                <a href="<?= base_url('pendidikan/raport/siswa/'.$siswa['id_kelas']) ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <?php endif; ?>
            
            <div class="btn-group shadow-sm position-relative">
                <button type="button" class="btn btn-light shadow-sm rounded-start-pill px-3 py-1 py-md-2 btn-sm text-dark fw-semibold" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Print
                </button>
                <button type="button" class="btn btn-light shadow-sm dropdown-toggle dropdown-toggle-split rounded-end-pill px-2 py-1 py-md-2 btn-sm text-dark" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                    <span class="visually-hidden">Toggle Dropdown</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="min-width: 180px; z-index: 1055;">
                    <li><h6 class="dropdown-header text-uppercase fw-bold small text-muted">Format Standar</h6></li>
                    <li><a class="dropdown-item" href="<?= base_url('pendidikan/raport/export_pdf/'.$siswa['id']) ?>"><i class="bi bi-file-pdf text-danger me-2"></i> Export PDF</a></li>
                    <li><a class="dropdown-item" href="<?= base_url('pendidikan/raport/export_excel/'.$siswa['id']) ?>"><i class="bi bi-file-excel text-success me-2"></i> Export Excel</a></li>
                    <li><a class="dropdown-item" href="<?= base_url('pendidikan/raport/export_word/'.$siswa['id']) ?>"><i class="bi bi-file-word text-primary me-2"></i> Export Word</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><h6 class="dropdown-header text-uppercase fw-bold small text-muted">Format Arab</h6></li>
                    <li><a class="dropdown-item" href="<?= base_url('pendidikan/raport/export_pdf_arab/'.$siswa['id']) ?>"><i class="bi bi-file-pdf text-danger me-2"></i> Export PDF (Arab)</a></li>
                    <li><a class="dropdown-item" href="<?= base_url('pendidikan/raport/export_word_arab/'.$siswa['id']) ?>"><i class="bi bi-file-word text-primary me-2"></i> Export Word (Arab)</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div id="print-area">
            <!-- Header Raport -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
                <div class="card-body p-4">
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
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold text-dark"><i class="bi bi-journal-text text-primary me-2"></i> Capaian Hasil Belajar</h5>
                    <h6 class="fw-bold mb-2">A. Pelajaran Pokok </h6>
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
                                    <th class="text-center bg-light fw-bold" width="120">Nilai Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1; 
                                if(empty($rekap_nilai)): 
                                ?>
                                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data nilai.</td></tr>
                                <?php else: 
                                    foreach($rekap_nilai as $mapel => $n): 
                                        $kuis = $n['Kuis'] ?? 0;
                                        $uas = $n['UAS'] ?? 0;
                                        
                                        $b_kuis = $pengaturan_rapor['bobot_kuis'] / 100;
                                        $b_uas = $pengaturan_rapor['bobot_uas'] / 100;
                                        $b_poin = $pengaturan_rapor['bobot_poin'] / 100;
                                        $poin_siswa = min(max((float)$poin['poin_akhir'], 0), 100);
                                        
                                        $rata = ($kuis * $b_kuis) + ($uas * $b_uas) + ($poin_siswa * $b_poin);
                                ?>
                                <tr>
                                    <td class="text-center text-muted"><?= $no++ ?></td>
                                    <td class="fw-bold"><?= esc($mapel) ?></td>
                                    <td class="text-center fw-bold text-success"><?= esc($n['kkm'] ?? 75) ?></td>
                                    <td class="text-center"><?= $kuis ?></td>
                                    <td class="text-center"><?= $uas ?></td>
                                    <td class="text-center bg-light fw-bold text-primary"><?= round($rata, 1) ?></td>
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
                            <h6 class="fw-bold mb-3">A. Ujian Lisan (Syafahi)</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50" class="text-center">No</th>
                                            <th>Materi Ujian</th>
                                            <th class="text-center" width="80">KKM</th>
                                            <th class="text-center" width="80">Nilai</th>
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
                            <h6 class="fw-bold mb-3">B. Ujian Praktek (Amali)</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50" class="text-center">No</th>
                                            <th>Materi Ujian</th>
                                            <th class="text-center" width="80">KKM</th>
                                            <th class="text-center" width="80">Nilai</th>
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
                                            <th width="50" class="text-center">No</th>
                                            <th>Materi Ujian</th>
                                            <th class="text-center" width="80">KKM</th>
                                            <th class="text-center" width="80">Nilai</th>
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

                <!-- Form Catatan Wali Kelas -->
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold text-dark"><i class="bi bi-chat-left-text text-info me-2"></i> Catatan Wali Kelas</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="<?= base_url('pendidikan/raport/saveCatatan') ?>" method="post" class="no-print">
                                <input type="hidden" name="id_siswa" value="<?= $siswa['id'] ?>">
                                <div class="mb-3">
                                    <textarea name="catatan" class="form-control rounded-3" rows="4" placeholder="Tulis catatan, pesan, atau evaluasi untuk siswa ini..."><?= esc($catatan) ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill w-100 shadow-sm"><i class="bi bi-save me-1"></i> Simpan Catatan</button>
                            </form>
                            
                            <!-- Display for print -->
                            <div class="d-none d-print-block mt-2">
                                <div class="border rounded-3 p-3 text-dark fst-italic" style="min-height: 100px;">
                                    <?= empty($catatan) ? 'Belum ada catatan.' : nl2br(esc($catatan)) ?>
                                </div>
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




