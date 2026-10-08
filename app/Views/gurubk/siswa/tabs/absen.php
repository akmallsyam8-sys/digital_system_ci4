<div class="glass-card">
    <h5 class="fw-bold mb-4">Kehadiran Kelas (Akademik)</h5>
    <?php if (empty($absensi_akademik)): ?>
        <div class="text-center text-muted py-4">Belum ada data presensi.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-modern" id="dtAbsensi">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($absensi_akademik as $a): 
                        $bg = 'bg-secondary';
                        if($a['status'] == 'hadir') $bg = 'bg-success';
                        elseif($a['status'] == 'terlambat') $bg = 'bg-warning text-dark';
                        elseif($a['status'] == 'izin' || $a['status'] == 'sakit') $bg = 'bg-info';
                        elseif($a['status'] == 'bolos' || $a['status'] == 'alpa') $bg = 'bg-danger';
                    ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
                        <td><span class="badge <?= $bg ?>"><?= strtoupper($a['status']) ?></span></td>
                        <td><?= $a['jam_masuk'] ?></td>
                        <td><?= $a['jam_keluar'] ?></td>
                        <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?>
                        <td>
                            <button class="btn btn-sm btn-outline-primary rounded-pill py-1 px-3" data-bs-toggle="modal" data-bs-target="#editAbsenModal" onclick="editAbsen('<?= $a['id'] ?>', '<?= $a['status'] ?>', '<?= $a['jam_masuk'] ?>', '<?= $a['jam_keluar'] ?>', '<?= date('Y-m-d', strtotime($a['tanggal'])) ?>', '<?= date('d M Y', strtotime($a['tanggal'])) ?>')">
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
