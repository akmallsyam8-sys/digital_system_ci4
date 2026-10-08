<?php $absensi_kegiatan = array_filter($absensi_agenda, fn($a) => $a['kategori'] == 'kegiatan'); ?>
<div class="glass-card">
    <h5 class="fw-bold mb-4">Kehadiran Kegiatan & Agenda</h5>
    <?php if (empty($absensi_kegiatan)): ?>
        <div class="text-center text-muted py-4">Belum ada data absensi kegiatan.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-modern" id="dtAgenda">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Kegiatan</th>
                        <th>Status</th>
                        <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($absensi_kegiatan as $a): 
                        $bg = 'bg-secondary';
                        if($a['status'] == 'hadir') $bg = 'bg-success';
                        elseif($a['status'] == 'izin' || $a['status'] == 'sakit') $bg = 'bg-info';
                        elseif($a['status'] == 'alpa') $bg = 'bg-danger';
                    ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($a['tanggal'])) ?></td>
                        <td class="fw-bold"><?= esc($a['nama_agenda']) ?></td>
                        <td><span class="badge <?= $bg ?>"><?= strtoupper($a['status']) ?></span></td>
                        <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?>
                        <td>
                            <button class="btn btn-sm btn-outline-primary rounded-pill py-1 px-3" data-bs-toggle="modal" data-bs-target="#editAbsenAgendaModal" onclick="editAbsenAgenda('<?= $a['id'] ?>', '<?= $a['id_agenda'] ?>', '<?= $a['status'] ?>', '<?= date('Y-m-d', strtotime($a['tanggal'])) ?>', '<?= date('d M Y', strtotime($a['tanggal'])) ?>')">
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
