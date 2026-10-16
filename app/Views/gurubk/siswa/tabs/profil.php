<div class="row">
    <div class="col-md-12 mb-4">
        <div class="glass-card h-100">
            <h5 class="fw-bold mb-4">Ringkasan Kedisiplinan Tahun Ini</h5>
            <?php 
                $delta_minus = null;
                $delta_plus = null;
                if (isset($riwayat_poin) && count($riwayat_poin) >= 2) {
                    $current = end($riwayat_poin);
                    $prev = prev($riwayat_poin);
                    
                    $diff_minus = $current['total_pelanggaran'] - $prev['total_pelanggaran'];
                    $diff_plus = $current['total_penghargaan'] - $prev['total_penghargaan'];
                    
                    if ($prev['total_pelanggaran'] > 0) {
                        $pct_minus = round(($diff_minus / $prev['total_pelanggaran']) * 100);
                        if ($diff_minus < 0) {
                            $delta_minus = '<span class="text-success small fw-bold"><i class="bi bi-arrow-down"></i> Turun ' . abs($pct_minus) . '%</span>';
                        } elseif ($diff_minus > 0) {
                            $delta_minus = '<span class="text-danger small fw-bold"><i class="bi bi-arrow-up"></i> Naik ' . $pct_minus . '%</span>';
                        } else {
                            $delta_minus = '<span class="text-muted small">Sama dari thn lalu</span>';
                        }
                    }
                    
                    if ($prev['total_penghargaan'] > 0) {
                        $pct_plus = round(($diff_plus / $prev['total_penghargaan']) * 100);
                        if ($diff_plus > 0) {
                            $delta_plus = '<span class="text-success small fw-bold"><i class="bi bi-arrow-up"></i> Naik ' . $pct_plus . '%</span>';
                        } elseif ($diff_plus < 0) {
                            $delta_plus = '<span class="text-danger small fw-bold"><i class="bi bi-arrow-down"></i> Turun ' . abs($pct_plus) . '%</span>';
                        } else {
                            $delta_plus = '<span class="text-muted small">Sama dari thn lalu</span>';
                        }
                    }
                }
            ?>
            <div class="row g-3">
                <?php 
                    $active_semester = '-';
                    $active_points = (float)$poin['poin_akhir'] ?? 100;
                    $active_ta_id = 0;
                    if (isset($riwayat_poin)) {
                        foreach ($riwayat_poin as $r) {
                            if (isset($r['is_active']) && $r['is_active'] == 1) {
                                $active_semester = $r['tahun_ajaran'];
                                $active_ta_id = $r['id_tahun_ajaran'] ?? 0;
                                break;
                            }
                        }
                    }
                    
                    $cnt_pelanggaran_aktif = 0;
                    foreach($pelanggaran as $p) {
                        if ($p['id_tahun_ajaran'] == $active_ta_id || $active_ta_id == 0) $cnt_pelanggaran_aktif++;
                    }
                    
                    $cnt_penghargaan_aktif = 0;
                    foreach($penghargaan as $p) {
                        if ($p['id_tahun_ajaran'] == $active_ta_id || $active_ta_id == 0) $cnt_penghargaan_aktif++;
                    }
                ?>
                <div class="col-6 col-md-3">
                    <div class="stat-card" style="border-color: #0ea5e9; background: #f0f9ff;">
                        <h3 class="text-primary"><?= $active_points ?></h3>
                        <p class="mb-1 text-primary">Saldo Poin</p>
                        <span class="small fw-bold text-primary"><?= $active_semester ?></span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card position-relative" style="cursor:help;" title="Manual: -<?= $poin['total_pelanggaran_manual'] ?? 0 ?> | Absen: -<?= $poin['total_pelanggaran_presensi'] ?? 0 ?> | Agenda: -<?= $poin['total_pelanggaran_agenda'] ?? 0 ?> | Pelajaran: -<?= $poin['total_pelanggaran_pelajaran'] ?? 0 ?>">
                        <h3 class="stat-danger"><?= $poin['total_pelanggaran'] ?? 0 ?></h3>
                        <p class="mb-1">Poin Minus <i class="bi bi-info-circle ms-1 text-muted"></i></p>
                        <?= $delta_minus ?? '' ?>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <h3 class="stat-success"><?= $cnt_penghargaan_aktif ?></h3>
                        <p class="mb-1">Penghargaan</p>
                        <?= $delta_plus ?? '' ?>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <h3 class="text-secondary"><?= $cnt_pelanggaran_aktif ?></h3>
                        <p class="mb-1">Total Kasus</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

