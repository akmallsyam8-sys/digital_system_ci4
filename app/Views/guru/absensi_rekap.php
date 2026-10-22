<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
.stat-summary-card {
    background: #fff;
    border-radius: 16px;
    padding: 1rem 1.25rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.05);
    display: flex;
    align-items: center;
    gap: 14px;
}
.stat-summary-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}
</style>

<div class="content-wrapper">
    <!-- PAGE HEADER CARD -->
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-journal-check me-2"></i> Rekap Absensi Guru</h3>
            <p>Monitoring rekapitulasi kehadiran santri per jadwal sesi KBM dan mata pelajaran.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= base_url('guru/absensi') ?>" class="btn btn-outline-primary bg-white rounded-pill shadow-sm px-3 py-1 py-md-2 btn-sm fw-semibold">
                <i class="bi bi-person-check me-1"></i> Isi Absensi Kelas
            </a>
            <a href="<?= base_url('guru/absensi/rekap') ?>" class="btn btn-primary rounded-pill shadow-sm px-3 py-1 py-md-2 btn-sm fw-semibold">
                <i class="bi bi-bar-chart-line me-1"></i> Rekap Kehadiran
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FILTER CARD -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-3 pt-md-4 pb-0 px-3 px-md-4">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter Rekapitulasi Presensi</h6>
            </div>
            <div class="card-body p-3 p-md-4">
                <form action="<?= base_url('guru/absensi/rekap') ?>" method="get" id="filterRekapForm" class="row g-2 g-md-3 align-items-end">
                    <!-- FILTER PILIH JADWAL SESI LANGSUNG -->
                    <div class="col-12 col-md-4">
                        <label class="form-label text-muted small fw-bold">Pilih Sesi Jadwal</label>
                        <select name="id_jadwal" id="filter_jadwal" class="form-select rounded-3 py-2 shadow-sm" onchange="handleJadwalChange(this)">
                            <option value="">-- Semua Sesi Jadwal Mengajar --</option>
                            <?php foreach ($jadwalSummary as $js): ?>
                                <option value="<?= $js['id'] ?>" <?= ($id_jadwal == $js['id']) ? 'selected' : '' ?>>
                                    [<?= esc($js['hari']) ?><?= !empty($js['sesi_waktu']) ? ' ' . esc($js['sesi_waktu']) : '' ?>] <?= esc($js['nama_mapel']) ?> (<?= esc($js['nama_kelas']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- FILTER KELAS -->
                    <div class="col-12 col-md-3">
                        <label class="form-label text-muted small fw-bold">Filter Kelas</label>
                        <select name="id_kelas" id="filter_kelas" class="form-select rounded-3 py-2 shadow-sm" onchange="handleKelasChange(this)">
                            <option value="">-- Semua Kelas --</option>
                            <?php 
                            $kelas_unik = [];
                            foreach($filterKelasMapel as $f) {
                                $kelas_unik[$f['id_kelas']] = $f['nama_kelas'];
                            }
                            foreach($kelas_unik as $id_k => $nama_k): ?>
                                <option value="<?= $id_k ?>" <?= ($id_k == $id_kelas) ? 'selected' : '' ?>><?= esc($nama_k) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- FILTER MAPEL -->
                    <div class="col-12 col-md-3">
                        <label class="form-label text-muted small fw-bold">Filter Mata Pelajaran</label>
                        <select name="id_mapel" id="filter_mapel" class="form-select rounded-3 py-2 shadow-sm" onchange="handleMapelChange(this)">
                            <option value="">-- Semua Mata Pelajaran --</option>
                            <?php 
                            $mapel_unik = [];
                            foreach($filterKelasMapel as $f) {
                                if (!isset($mapel_unik[$f['id_mapel']])) {
                                    $mapel_unik[$f['id_mapel']] = $f['nama_mapel'];
                                }
                            }
                            foreach($mapel_unik as $id_m => $nama_m): 
                            ?>
                                <option value="<?= $id_m ?>" <?= ($id_m == $id_mapel) ? 'selected' : '' ?>><?= esc($nama_m) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 shadow-sm fw-semibold">
                            <i class="bi bi-search me-1"></i> Tampilkan
                        </button>
                        <?php if (!empty($id_jadwal) || !empty($id_kelas) || !empty($id_mapel)): ?>
                            <a href="<?= base_url('guru/absensi/rekap') ?>" class="btn btn-light border rounded-pill py-2 px-3 shadow-sm text-secondary" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <?php if (!empty($id_jadwal) || (!empty($id_kelas) && !empty($id_mapel))): ?>
            <!-- ========================================== -->
            <!-- VIEW DETAIL REKAP SISWA PER JADWAL / KELAS -->
            <!-- ========================================== -->
            
            <!-- SUMMARY STATS CARD -->
            <div class="row g-2 g-md-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-summary-card">
                        <div class="stat-summary-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-calendar2-check-fill"></i>
                        </div>
                        <div>
                            <span class="text-muted small fw-semibold">Total Pertemuan</span>
                            <h4 class="fw-bold mb-0 text-dark"><?= $total_pertemuan ?> Kali</h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="stat-summary-card">
                        <div class="stat-summary-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <span class="text-muted small fw-semibold">Total Santri</span>
                            <h4 class="fw-bold mb-0 text-dark"><?= count($rekap) ?> Santri</h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="stat-summary-card">
                        <div class="stat-summary-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <div style="min-width: 0;">
                            <span class="text-muted small fw-semibold">Mata Pelajaran</span>
                            <h6 class="fw-bold mb-0 text-dark text-truncate" title="<?= esc($selectedJadwal['nama_mapel'] ?? '-') ?>">
                                <?= esc($selectedJadwal['nama_mapel'] ?? '-') ?>
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="stat-summary-card">
                        <div class="stat-summary-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-building"></i>
                        </div>
                        <div style="min-width: 0;">
                            <span class="text-muted small fw-semibold">Kelas</span>
                            <h6 class="fw-bold mb-0 text-dark text-truncate" title="<?= esc($selectedJadwal['nama_kelas'] ?? '-') ?>">
                                <?= esc($selectedJadwal['nama_kelas'] ?? '-') ?>
                            </h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL DATA REKAPITULASI DETAIL -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><i class="bi bi-table text-primary me-2"></i> Rekap Presensi Santri</h5>
                        <p class="text-muted small mb-0">Rincian akumulasi kehadiran seluruh santri pada sesi pelajaran ini.</p>
                    </div>
                    <a href="<?= base_url('guru/absensi/rekap') ?>" class="btn btn-sm btn-light border rounded-pill px-3 fw-medium text-secondary shadow-sm">
                        <i class="bi bi-arrow-left me-1"></i> Tampilkan Semua Jadwal
                    </a>
                </div>
                <div class="card-body px-3 px-md-4 pb-4 mt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                    <th class="border-0">Nama Santri</th>
                                    <th class="border-0">Kelas</th>
                                    <th class="border-0 text-center">Hadir</th>
                                    <th class="border-0 text-center">Izin</th>
                                    <th class="border-0 text-center">Sakit</th>
                                    <th class="border-0 text-center">Alpa</th>
                                    <th class="border-0 text-center">Bolos</th>
                                    <th class="border-0 rounded-end-2 text-center" width="180">Persentase</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <?php $no=1; foreach($rekap as $r): ?>
                                <tr>
                                    <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($r['nama']) ?></div>
                                        <small class="text-muted"><i class="bi bi-person-badge me-1"></i>NIS: <?= esc($r['nis'] ?: '-') ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?= esc($r['nama_kelas']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold"><?= $r['hadir'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning bg-opacity-15 text-dark rounded-pill px-3 py-1 fw-bold"><?= $r['izin'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info bg-opacity-15 text-dark rounded-pill px-3 py-1 fw-bold"><?= $r['sakit'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-bold"><?= $r['alpa'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1 fw-bold"><?= $r['bolos'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center gap-2 justify-content-center">
                                            <div class="progress flex-grow-1" style="height: 12px; border-radius: 6px; background-color: #f1f5f9;">
                                                <div class="progress-bar <?= $r['persentase'] < 75 ? 'bg-danger' : 'bg-success' ?>" 
                                                     role="progressbar" 
                                                     style="width: <?= $r['persentase'] ?>%;" 
                                                     aria-valuenow="<?= $r['persentase'] ?>" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                            <span class="small fw-bold <?= $r['persentase'] < 75 ? 'text-danger' : 'text-success' ?>" style="min-width: 38px;">
                                                <?= $r['persentase'] ?>%
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>

                                <?php if(empty($rekap)): ?>
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                            <div class="fw-semibold">Belum Ada Data Presensi Santri</div>
                                            <small class="text-muted">Tidak ditemukan data santri atau sesi KBM ini belum pernah diabsen.</small>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- ==================================================== -->
            <!-- VIEW OVERVIEW RINGKASAN SELURUH SESI KBM GURU        -->
            <!-- ==================================================== -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i> Ringkasan Sesi Mengajar Anda</h5>
                            <p class="text-muted small mb-0">Daftar seluruh jadwal KBM yang Anda ampu beserta akumulasi pertemuan yang telah dilaksanakan.</p>
                        </div>
                        <div>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">
                                <i class="bi bi-calendar3 me-1"></i> Tahun Ajaran <?= esc($tahun_aktif['nama_tahun'] ?? '-') ?> (<?= esc($tahun_aktif['semester'] ?? '-') ?>)
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body px-3 px-md-4 pb-4 mt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                    <th class="border-0">Hari & Sesi Waktu</th>
                                    <th class="border-0">Mata Pelajaran</th>
                                    <th class="border-0">Kelas Diampu</th>
                                    <th class="border-0 text-center">Total Pertemuan</th>
                                    <th class="border-0 text-center">Terakhir Diabsen</th>
                                    <th width="140" class="border-0 rounded-end-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <?php $no=1; foreach($jadwalSummary as $js): ?>
                                <tr>
                                    <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold text-dark">
                                            <i class="bi bi-calendar-event text-primary me-1"></i><?= esc($js['hari']) ?>
                                        </div>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i><?= substr($js['jam_mulai'],0,5) ?> - <?= substr($js['jam_selesai'],0,5) ?>
                                            <?php if(!empty($js['sesi_waktu'])): ?>
                                                &bull; <span class="badge bg-secondary bg-opacity-10 text-secondary"><?= esc($js['sesi_waktu']) ?></span>
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                    <td>
                                        <?php 
                                            $mapels = explode(' & ', $js['nama_mapel']);
                                            foreach($mapels as $m): 
                                        ?>
                                            <span class="badge bg-light text-dark border me-1 mb-1 shadow-2xs fw-medium">
                                                <i class="bi bi-journal-text me-1 text-primary"></i><?= esc($m) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </td>
                                    <td>
                                        <?php 
                                            $kelasList = explode(', ', $js['nama_kelas']);
                                            foreach($kelasList as $k): 
                                        ?>
                                            <span class="badge bg-light text-dark border me-1 mb-1 fw-normal">
                                                <i class="bi bi-building me-1 text-secondary"></i><?= esc($k) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($js['total_pertemuan'] > 0): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold">
                                                <i class="bi bi-check-circle-fill me-1"></i><?= $js['total_pertemuan'] ?> Kali Pertemuan
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                                Belum Pernah Diabsen
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center text-muted small">
                                        <?php if(!empty($js['tgl_terakhir'])): ?>
                                            <span class="fw-semibold text-dark"><i class="bi bi-calendar-check text-primary me-1"></i><?= date('d M Y', strtotime($js['tgl_terakhir'])) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('guru/absensi/rekap?id_jadwal=' . $js['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm fw-semibold">
                                            <i class="bi bi-eye me-1"></i> Rekap Santri
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>

                                <?php if(empty($jadwalSummary)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                        Belum ada jadwal mengajar yang terdaftar untuk Anda pada semester aktif ini.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function handleJadwalChange(select) {
    if (select.value) {
        // Reset kelas dan mapel jika jadwal spesifik dipilih
        document.getElementById('filter_kelas').value = '';
        document.getElementById('filter_mapel').value = '';
        document.getElementById('filterRekapForm').submit();
    }
}

function handleKelasChange(select) {
    if (select.value) {
        document.getElementById('filter_jadwal').value = '';
    }
}

function handleMapelChange(select) {
    if (select.value) {
        document.getElementById('filter_jadwal').value = '';
    }
}
</script>

<?= view('layout/footer') ?>
