<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-person-lines-fill me-2"></i> Absensi Kelas</h3>
            <p>Kelola dan catat kehadiran siswa pada mata pelajaran yang Anda ampu.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form action="" method="get" class="d-flex align-items-center">
                <input type="date" name="tanggal" class="form-control rounded-pill shadow-sm border-0 text-primary fw-semibold" value="<?= esc($tanggal) ?>" onchange="this.form.submit()">
            </form>
            <a href="<?= base_url('guru/absensi/rekap') ?>" class="btn btn-outline-primary bg-white rounded-pill shadow-sm px-3 py-1 py-md-2 btn-sm fw-semibold">
                <i class="bi bi-bar-chart-line me-1"></i> Rekap Kehadiran
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Jadwal Mengajar Anda</h5>
            </div>
            <div class="card-body px-3 px-md-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 rounded-start-2">Hari</th>
                                <th class="border-0">Jam</th>
                                <th class="border-0">Mata Pelajaran</th>
                                <th class="border-0">Kelas</th>
                                <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php foreach($jadwal as $j): ?>
                            <tr>
                                <td>
                                    <?php if($j['hari'] === $hari_ini): ?>
                                        <span class="badge bg-primary"><?= esc($j['hari']) ?> (Hari Ini)</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= esc($j['hari']) ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if(!empty($j['sesi_waktu'])): ?>
                                        <div class="badge bg-info mt-1"><?= esc($j['sesi_waktu']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-primary"><i class="bi bi-clock me-1"></i><?= substr($j['jam_mulai'],0,5) ?> - <?= substr($j['jam_selesai'],0,5) ?></td>
                                <td>
                                    <?php 
                                        $mapels = explode(' & ', $j['nama_mapel']);
                                        foreach($mapels as $m): 
                                    ?>
                                        <div class="badge bg-light text-dark border me-1 mb-1"><?= esc($m) ?></div>
                                    <?php endforeach; ?>
                                </td>
                                <td>
                                    <?php 
                                        $kelas = explode(', ', $j['nama_kelas']);
                                        foreach($kelas as $k): 
                                    ?>
                                        <span class="badge bg-secondary me-1"><?= esc($k) ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($j['hari'] === $hari_ini): ?>
                                    <a href="<?= base_url('guru/absensi/input/'.$j['id']) ?>?tanggal=<?= esc($tanggal) ?>" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                                        Isi Absen <i class="bi bi-arrow-right-short"></i>
                                    </a>
                                    <?php else: ?>
                                    <span class="text-muted small"><em>Belum jadwalnya</em></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($jadwal)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada jadwal mengajar.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('layout/footer') ?>


