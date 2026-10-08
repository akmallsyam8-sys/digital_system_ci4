<div class="row">
    <div class="col-md-6 mb-4">
        <div class="glass-card h-100">
            <h5 class="fw-bold text-danger mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i> Riwayat Pelanggaran</h5>
            <?php if (empty($pelanggaran)): ?>
                <div class="text-center text-muted py-4">Belum ada pelanggaran tercatat.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead><tr><th>Tanggal</th><th>Kasus</th><th class="text-center">Poin</th><?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?><th>Aksi</th><?php endif; ?></tr></thead>
                        <tbody>
                            <?php foreach($pelanggaran as $p): ?>
                            <tr>
                                <td class="text-nowrap"><?= date('d M Y', strtotime($p['tanggal'])) ?></td>
                                <td>
                                    <div class="fw-bold"><?= esc($p['nama_pelanggaran']) ?></div>
                                    <small class="text-muted"><?= esc($p['keterangan']) ?></small>
                                </td>
                                <td class="text-center text-danger fw-bold">-<?= $p['poin'] ?></td>
                                <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill py-1 px-3 me-1" data-bs-toggle="modal" data-bs-target="#editPelanggaranModal" onclick="editPelanggaran('<?= $p['id'] ?>', '<?= $p['id_kategori'] ?>', `<?= htmlspecialchars($p['keterangan'], ENT_QUOTES) ?>`, '<?= $p['tanggal'] ?>', '<?= date('d M Y', strtotime($p['tanggal'])) ?>')">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <a href="<?= base_url('gurubk/siswa/delete_pelanggaran/' . $p['id'] . '/' . $siswa['id']) ?>" class="btn btn-sm btn-outline-danger rounded-pill py-1 px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus data pelanggaran ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <?php if(isset($poin['total_pelanggaran_presensi']) && ($poin['total_pelanggaran_presensi'] > 0 || $poin['total_pelanggaran_agenda'] > 0 || $poin['total_pelanggaran_pelajaran'] > 0)): ?>
                <div class="mt-4 p-3 bg-light rounded border border-warning" style="border-left: 4px solid #f59e0b !important;">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-robot text-warning me-1"></i> Pengurangan Poin Otomatis (Sistem)</h6>
                    <p class="small text-muted mb-2">Selain riwayat pelanggaran manual di atas, sistem juga secara otomatis memotong poin kedisiplinan akibat ketidakhadiran (Alpa/Bolos) tanpa izin yang valid.</p>
                    <ul class="list-unstyled small mb-0">
                        <?php 
                        // Ekstrak riwayat absen otomatis
                        $auto_penalties = [];
                        if (isset($absensi_akademik)) {
                            foreach ($absensi_akademik as $a) {
                                if ($a['status'] === 'alpa' || $a['status'] === 'bolos' || $a['status'] === 'terlambat') {
                                    $auto_penalties[] = [
                                        'tgl' => $a['tanggal'],
                                        'desc' => 'Presensi Sekolah (' . ucfirst($a['status']) . ')',
                                        'poin' => ($a['status'] === 'alpa') ? ($pengaturan['poin_alpa'] ?? 3) : (($a['status'] === 'bolos') ? ($pengaturan['poin_bolos'] ?? 2) : ($pengaturan['poin_terlambat'] ?? 1))
                                    ];
                                }
                            }
                        }
                        if (isset($absensi_agenda)) {
                            foreach ($absensi_agenda as $a) {
                                if ($a['status'] === 'alpa') {
                                    $auto_penalties[] = [
                                        'tgl' => $a['tanggal'],
                                        'desc' => 'Agenda ' . esc($a['nama_agenda']) . ' (' . ucfirst($a['kategori']) . ')',
                                        'poin' => ($a['kategori'] === 'sholat') ? ($pengaturan['poin_alpa_sholat'] ?? 2) : ($pengaturan['poin_alpa_kegiatan'] ?? 2)
                                    ];
                                }
                            }
                        }
                        if (isset($absensi_pelajaran)) {
                            foreach ($absensi_pelajaran as $a) {
                                if (strtolower($a['status']) === 'alpa') {
                                    $auto_penalties[] = [
                                        'tgl' => $a['tanggal'],
                                        'desc' => 'Pelajaran ' . esc($a['nama_mapel'] ?? ''),
                                        'poin' => ($pengaturan['poin_alpa_pelajaran'] ?? 1)
                                    ];
                                }
                            }
                        }
                        
                        // Sort by date desc
                        usort($auto_penalties, function($a, $b) {
                            return strtotime($b['tgl']) - strtotime($a['tgl']);
                        });
                        ?>
                        
                        <?php if(empty($auto_penalties)): ?>
                            <li class="text-muted">Rincian ketidakhadiran belum tersedia (Sistem mesin mungkin belum mencatat).</li>
                        <?php else: ?>
                            <div style="max-height: 200px; overflow-y: auto; padding-right: 5px;">
                            <?php foreach($auto_penalties as $ap): ?>
                            <li class="mb-1 d-flex justify-content-between border-bottom pb-1">
                                <span><i class="bi bi-calendar-x text-danger"></i> <?= date('d M Y', strtotime($ap['tgl'])) ?> &mdash; <?= $ap['desc'] ?></span>
                                <span class="text-danger fw-bold">-<?= $ap['poin'] ?> Poin</span>
                            </li>
                            <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="glass-card h-100">
            <h5 class="fw-bold text-success mb-4"><i class="bi bi-award-fill me-2"></i> Riwayat Penghargaan</h5>
            <?php if (empty($penghargaan)): ?>
                <div class="text-center text-muted py-4">Belum ada penghargaan tercatat.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead><tr><th>Tanggal</th><th>Penghargaan</th><th class="text-center">Poin</th><?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?><th>Aksi</th><?php endif; ?></tr></thead>
                        <tbody>
                            <?php foreach($penghargaan as $p): ?>
                            <tr>
                                <td class="text-nowrap"><?= date('d M Y', strtotime($p['tanggal'])) ?></td>
                                <td>
                                    <div class="fw-bold"><?= esc($p['nama_penghargaan']) ?></div>
                                    <small class="text-muted"><?= esc($p['keterangan']) ?></small>
                                </td>
                                <td class="text-center text-success fw-bold">+<?= $p['poin'] ?></td>
                                <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill py-1 px-3 me-1" data-bs-toggle="modal" data-bs-target="#editPenghargaanModal" onclick="editPenghargaan('<?= $p['id'] ?>', '<?= $p['id_kategori_penghargaan'] ?>', `<?= htmlspecialchars($p['keterangan'], ENT_QUOTES) ?>`, '<?= $p['tanggal'] ?>', '<?= date('d M Y', strtotime($p['tanggal'])) ?>')">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <a href="<?= base_url('gurubk/siswa/delete_penghargaan/' . $p['id'] . '/' . $siswa['id']) ?>" class="btn btn-sm btn-outline-danger rounded-pill py-1 px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus data penghargaan ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
