<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-people-fill text-primary me-2"></i> Log Presensi Siswa</h3>
            <p class="text-muted mb-0">Laporan data kehadiran harian peserta didik.</p>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light bg-opacity-50">
        <div class="card-body p-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-1 d-none d-md-block text-end">
                    <i class="bi bi-calendar3 fs-4 text-muted"></i>
                </div>
                <div class="col-md-4">
                    <input type="date" name="tanggal" value="<?= esc($tanggal ?? date('Y-m-d')) ?>" class="form-control rounded-3 shadow-sm py-2">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary shadow-sm rounded-3 py-2 px-4 w-100 w-md-auto">
                        <i class="bi bi-search me-1"></i> Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Data Presensi <span class="text-muted fw-normal fs-6">Tanggal <?= date("d M Y", strtotime($tanggal ?? date('Y-m-d'))); ?></span></h5>
        </div>

        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Nama Siswa</th>
                            <th class="border-0 text-center">Kelas</th>
                            <th class="border-0">Jam Masuk</th>
                            <th class="border-0">Jam Keluar</th>
                            <th class="border-0 rounded-end-2 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody class="border-top-0">
                    <?php $no = 1; foreach (($rows ?? []) as $row): ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++; ?></td>
                            <td class="fw-medium text-dark">
                                <i class="bi bi-person text-muted me-2"></i><?= esc($row['nama'] ?? '') ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1"><i class="bi bi-mortarboard me-1"></i> <?= esc($row['kelas'] ?? '-') ?></span>
                            </td>
                            <td>
                                <?= !empty($row['jam_masuk']) 
                                    ? '<span class="fw-semibold text-dark"><i class="bi bi-box-arrow-in-right text-success me-1"></i> ' . esc($row['jam_masuk']) . '</span>'
                                    : '<span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i class="bi bi-clock-history me-1"></i> Belum Absen</span>'; ?>
                            </td>
                            <td>
                                <?= !empty($row['jam_keluar']) 
                                    ? '<span class="fw-semibold text-dark"><i class="bi bi-box-arrow-right text-danger me-1"></i> ' . esc($row['jam_keluar']) . '</span>'
                                    : '<span class="text-muted">-</span>'; ?>
                            </td>
                            <td class="text-center">
                                <?php
                                $status = $row['status'] ?? '';
                                if ($status == 'hadir') echo '<span class="badge bg-success shadow-sm px-2 py-1"><i class="bi bi-check-circle me-1"></i> Hadir</span>';
                                elseif ($status == 'izin') echo '<span class="badge bg-warning text-dark shadow-sm px-2 py-1"><i class="bi bi-envelope-paper me-1"></i> Izin</span>';
                                elseif ($status == 'sakit') echo '<span class="badge bg-info text-dark shadow-sm px-2 py-1"><i class="bi bi-bandaid me-1"></i> Sakit</span>';
                                elseif ($status == 'bolos') echo '<span class="badge bg-danger shadow-sm px-2 py-1"><i class="bi bi-exclamation-triangle me-1"></i> Bolos</span>';
                                elseif ($status == 'alpa' || $status == 'alpha') echo '<span class="badge bg-dark shadow-sm px-2 py-1"><i class="bi bi-x-circle me-1"></i> Alpa</span>';
                                else echo '<span class="badge bg-secondary px-2 py-1">-</span>';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-calendar-x fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada data presensi siswa.</h6>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?= view('layout/footer') ?>


