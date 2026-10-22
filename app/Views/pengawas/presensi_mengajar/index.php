<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Pengawas Presensi Mengajar */
.page-header-card {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
    border-radius: 16px;
    padding: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.35);
}
.page-header-card::after {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.stat-box {
    border-radius: 16px;
    border: none;
    background: #fff;
    box-shadow: 0 4px 18px rgba(0,0,0,0.04);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    overflow: hidden;
}
.stat-box:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    flex-shrink: 0;
}
.stat-indigo { background: rgba(79, 70, 229, 0.12); color: #4f46e5; }
.stat-emerald { background: rgba(16, 185, 129, 0.12); color: #10b981; }
.stat-purple { background: rgba(147, 51, 234, 0.12); color: #9333ea; }
.stat-blue { background: rgba(37, 99, 235, 0.12); color: #2563eb; }
.table-card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .page-header-card {
        padding: 1.25rem;
        margin-bottom: 1rem;
        border-radius: 14px;
    }
    .page-header-card h3 {
        font-size: 1.25rem !important;
    }
    .page-header-card p {
        font-size: 0.85rem !important;
    }
}
@media print {
    .sidebar, .navbar, .btn, form, .page-header-card { display: none !important; }
    .content-wrapper { margin-left: 0 !important; padding: 0 !important; }
    .table-card { box-shadow: none !important; border: 1px solid #dee2e6 !important; break-inside: avoid; page-break-inside: avoid; margin-bottom: 2rem !important; }
}
</style>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-journal-check me-1"></i> Presensi Pembelajaran
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-person-check-fill me-2"></i> Presensi Mengajar Guru
            </h3>
            <p class="mb-0 opacity-90">
                Monitoring rekapitulasi berapa kali guru telah mengabsen per rumpun program dan mata pelajaran (Semester Aktif).
            </p>
        </div>
        <div style="z-index: 1;" class="d-flex flex-column align-items-md-end gap-2">
            <span class="badge bg-white text-dark rounded-pill px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-calendar-check text-primary me-1"></i>
                Tahun Ajaran: <?= esc($tahun_aktif['nama_tahun'] ?? $tahun_aktif['tahun'] ?? '-') ?> (Semester <?= esc($tahun_aktif['semester'] ?? '-') ?>)
            </span>
            <button onclick="window.print()" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-medium">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- 4 STAT BOXES SINGKAT -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Total Jadwal Mapel</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= esc($totalJadwal) ?></h3>
                            <small class="text-muted">Mata pelajaran terjadwal</small>
                        </div>
                        <div class="stat-icon stat-indigo">
                            <i class="bi bi-book"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Total Kali Mengabsen</small>
                            <h3 class="fw-bold mb-0 text-success"><?= esc($totalSesiMengajar) ?></h3>
                            <small class="text-muted">Akumulasi seluruh sesi KBM</small>
                        </div>
                        <div class="stat-icon stat-emerald">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Rumpun Program</small>
                            <h3 class="fw-bold mb-0 text-dark"><?= count($masterPrograms) ?></h3>
                            <small class="text-muted">Program aktif santri</small>
                        </div>
                        <div class="stat-icon stat-purple">
                            <i class="bi bi-collection"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card stat-box h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-semibold d-block">Status Periode</small>
                            <h4 class="fw-bold mb-0 text-primary">Semester <?= esc($tahun_aktif['semester'] ?? '-') ?></h4>
                            <small class="text-muted">Tahun <?= esc($tahun_aktif['nama_tahun'] ?? $tahun_aktif['tahun'] ?? '-') ?></small>
                        </div>
                        <div class="stat-icon stat-blue">
                            <i class="bi bi-calendar3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FILTER PENCARIAN -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <form action="" method="GET" class="row g-2 g-md-3 align-items-end">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-tag-fill text-primary me-1"></i> Program
                        </label>
                        <select name="program" class="form-select rounded-pill shadow-none" onchange="this.form.submit()">
                            <option value="">Semua Program</option>
                            <?php foreach ($masterPrograms as $mp): ?>
                                <option value="<?= $mp['id'] ?>" <?= $filterProgram == $mp['id'] ? 'selected' : '' ?>>
                                    Program <?= esc($mp['nama_program']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-2">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-door-open-fill text-primary me-1"></i> Kelas
                        </label>
                        <select name="kelas" class="form-select rounded-pill shadow-none" onchange="this.form.submit()">
                            <option value="">Semua Kelas</option>
                            <?php foreach ($kelasList as $kls): ?>
                                <option value="<?= $kls['id'] ?>" <?= $filterKelas == $kls['id'] ? 'selected' : '' ?>>
                                    Kelas <?= esc($kls['nama_kelas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-person-fill text-primary me-1"></i> Guru Pengampu
                        </label>
                        <select name="guru" class="form-select rounded-pill shadow-none" onchange="this.form.submit()">
                            <option value="">Semua Guru</option>
                            <?php foreach ($guruList as $g): ?>
                                <option value="<?= $g['id'] ?>" <?= $filterGuru == $g['id'] ? 'selected' : '' ?>>
                                    <?= esc($g['nama']) ?><?= !empty($g['nip']) ? ' (NIP: '.esc($g['nip']).')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label small fw-semibold text-muted mb-1">
                            <i class="bi bi-journal-bookmark-fill text-primary me-1"></i> Mata Pelajaran
                        </label>
                        <select name="mapel" class="form-select rounded-pill shadow-none" onchange="this.form.submit()">
                            <option value="">Semua Mapel</option>
                            <?php foreach ($mapelList as $mpl): ?>
                                <option value="<?= $mpl['id'] ?>" <?= $filterMapel == $mpl['id'] ? 'selected' : '' ?>>
                                    <?= esc($mpl['nama_mapel']) ?><?= !empty($mpl['kode_mapel']) ? ' ['.esc($mpl['kode_mapel']).']' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-lg-1 d-flex gap-1">
                        <?php if (!empty($filterProgram) || !empty($filterKelas) || !empty($filterGuru) || !empty($filterMapel)): ?>
                            <a href="<?= base_url('pengawas/presensi_mengajar') ?>" class="btn btn-light rounded-pill w-100 py-2 border text-danger fw-semibold" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        <?php else: ?>
                            <button type="submit" class="btn btn-light rounded-pill w-100 py-2 border text-muted" title="Terapkan Filter">
                                <i class="bi bi-funnel"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- DAFTAR CARD BERDASARKAN PROGRAM (OPSI 2: GROUPED TABLES PER PROGRAM) -->
        <?php if (empty($programGroups)): ?>
            <div class="card border-0 shadow-sm rounded-4 text-center py-5 bg-white mb-5">
                <div class="card-body">
                    <i class="bi bi-inbox fs-1 d-block mb-2 text-muted opacity-50"></i>
                    <h5 class="fw-bold text-dark mb-1">Tidak Ada Data Ditemukan</h5>
                    <p class="text-muted small mb-0">Tidak ada jadwal KBM atau presensi mengajar yang sesuai dengan filter pencarian.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($programGroups as $grp): ?>
                <div class="card table-card border-0 shadow-sm rounded-4 mb-4 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-semibold">
                                    <i class="bi bi-bookmark-star-fill me-1"></i> Program
                                </span>
                                <h5 class="fw-bold text-dark mb-0"><?= esc($grp['nama_program']) ?></h5>
                            </div>
                            <small class="text-muted d-block mt-1">
                                Rekapitulasi presensi mengajar guru untuk kelas <?= esc($grp['nama_program']) ?>
                            </small>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-medium">
                                <i class="bi bi-book text-primary me-1"></i> <?= esc($grp['total_jadwal']) ?> Jadwal Mapel
                            </span>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold">
                                <i class="bi bi-check2-circle me-1"></i> <?= esc($grp['total_absen']) ?> Sesi Mengabsen
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 py-3 text-muted small fw-semibold" style="width: 50px;">NO</th>
                                        <th class="py-3 text-muted small fw-semibold">MATA PELAJARAN</th>
                                        <th class="py-3 text-muted small fw-semibold">GURU PENGAMPU</th>
                                        <th class="py-3 text-muted small fw-semibold">KELAS</th>
                                        <th class="py-3 text-muted small fw-semibold">HARI & WAKTU</th>
                                        <th class="text-center py-3 text-muted small fw-semibold">STATUS ABSEN</th>
                                        <th class="pe-4 py-3 text-end text-muted small fw-semibold">TERAKHIR MENGABSEN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($grp['items'])): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                <i class="bi bi-inbox fs-2 d-block mb-1 text-muted opacity-50"></i>
                                                <span class="small">Belum ada data jadwal atau presensi untuk Program <?= esc($grp['nama_program']) ?>.</span>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php $no = 1; foreach ($grp['items'] as $dp): ?>
                                        <tr>
                                            <td class="ps-4 text-muted fw-medium"><?= $no++ ?></td>
                                            <td>
                                                <?php if (count($dp['mapel_list']) > 1): ?>
                                                    <div class="d-flex flex-wrap gap-1 align-items-center">
                                                        <?php foreach ($dp['mapel_list'] as $m): ?>
                                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2 py-1 fw-semibold">
                                                                <i class="bi bi-journal-text me-1"></i><?= esc($m['nama']) ?>
                                                            </span>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php elseif (!empty($dp['mapel_list'])): ?>
                                                    <div class="fw-bold text-dark fs-6"><?= esc($dp['mapel_list'][0]['nama']) ?></div>
                                                    <?php if (!empty($dp['mapel_list'][0]['kode'])): ?>
                                                        <small class="text-muted">Kode: <?= esc($dp['mapel_list'][0]['kode']) ?></small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (count($dp['guru_list']) > 1): ?>
                                                    <div class="d-flex flex-column gap-1">
                                                        <?php foreach ($dp['guru_list'] as $g): ?>
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge bg-info bg-opacity-10 text-info rounded-circle me-1" style="width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.65rem;">
                                                                    <i class="bi bi-person-fill"></i>
                                                                </span>
                                                                <span class="fw-semibold text-dark small me-1"><?= esc($g['nama']) ?></span>
                                                                <?php if (!empty($g['nip'])): ?>
                                                                    <small class="text-muted">(<?= esc($g['nip']) ?>)</small>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php elseif (!empty($dp['guru_list'])): ?>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-circle rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center me-2 flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.85rem;">
                                                            <?= strtoupper(substr($dp['guru_list'][0]['nama'], 0, 1)) ?>
                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold text-dark"><?= esc($dp['guru_list'][0]['nama']) ?></div>
                                                            <small class="text-muted">NIP: <?= esc($dp['guru_list'][0]['nip'] ?: '-') ?></small>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark rounded-pill px-3 py-2 border fw-semibold">
                                                    <?= esc($dp['list_kelas'] ?: '-') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="fw-bold text-dark small"><?= esc($dp['hari']) ?></div>
                                                <div class="text-muted small">
                                                    <i class="bi bi-clock me-1"></i><?= substr($dp['jam_mulai'], 0, 5) ?> - <?= substr($dp['jam_selesai'], 0, 5) ?>
                                                    <?php if (!empty($dp['sesi_waktu'])): ?>
                                                        <span class="badge bg-light text-secondary border ms-1"><?= esc($dp['sesi_waktu']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($dp['total_absen'] > 0): ?>
                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold fs-6">
                                                        <i class="bi bi-check2-circle me-1"></i> <?= esc($dp['total_absen']) ?> Kali
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-semibold">
                                                        <i class="bi bi-dash-circle me-1"></i> Belum Pernah
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <?php if (!empty($dp['terakhir_absen'])): ?>
                                                    <span class="fw-semibold text-dark">
                                                        <?= date('d M Y', strtotime($dp['terakhir_absen'])) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?= view('layout/footer') ?>
