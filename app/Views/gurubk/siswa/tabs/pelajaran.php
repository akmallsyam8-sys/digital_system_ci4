<div class="glass-card">
    <h5 class="fw-bold mb-4">Kehadiran Pelajaran Kelas</h5>
    <?php if (empty($absensi_pelajaran)): ?>
        <div class="text-center text-muted py-4">Belum ada data absensi pelajaran.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-modern" id="dtPelajaran">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mata Pelajaran</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($absensi_pelajaran as $a): 
                        $badge = 'bg-secondary';
                        if(strtolower($a['status']) == 'hadir') $badge = 'bg-success';
                        if(strtolower($a['status']) == 'izin') $badge = 'bg-info text-dark';
                        if(strtolower($a['status']) == 'sakit') $badge = 'bg-warning text-dark';
                        if(strtolower($a['status']) == 'alpa') $badge = 'bg-danger';
                    ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
                        <td><?= esc($a['nama_mata_pelajaran'] ?? $a['nama_mapel'] ?? '-') ?></td>
                        <td><span class="badge <?= $badge ?> rounded-pill px-3"><?= ucfirst($a['status']) ?></span></td>
                        <td><?= esc($a['catatan']) ?: '-' ?></td>
                        <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?>
                        <td>
                            <button class="btn btn-sm btn-light text-primary" 
                                onclick="editAbsenPelajaran('<?= $a['id'] ?>', '<?= $a['tanggal'] ?>', '<?= $a['status'] ?>', '<?= htmlspecialchars($a['catatan'] ?? '', ENT_QUOTES) ?>')">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
