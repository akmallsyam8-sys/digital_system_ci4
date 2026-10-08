<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-journal-text text-primary me-2"></i> Log Absensi Pelajaran</h3>
            <p class="text-muted mb-0">Lihat rekapitulasi kehadiran siswa per mata pelajaran.</p>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <form method="GET" action="<?= base_url('admin/presensi_pelajaran') ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-medium text-muted small">Pilih Tanggal</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar3"></i></span>
                            <input type="date" name="tanggal" class="form-control border-start-0 ps-0" value="<?= esc($tanggal) ?>" required>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-medium text-muted small">Pilih Kelas</label>
                        <select name="id_kelas" class="form-select rounded-3">
                            <option value="">-- Semua Kelas --</option>
                            <?php foreach ($kelas as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= $k['id'] == $id_kelas ? 'selected' : '' ?>>
                                    <?= esc($k['nama_kelas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary rounded-3 fw-medium w-100 shadow-sm">
                            <i class="bi bi-filter me-1"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="fw-bold text-dark m-0"><i class="bi bi-card-checklist text-primary me-2"></i> Hasil Log Absensi</h5>
                <span class="badge bg-light text-dark border"><i class="bi bi-clock-history me-1"></i> Tanggal: <?= date('d M Y', strtotime($tanggal)) ?></span>
            </div>
        </div>
        <div class="card-body px-4 pb-4 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Nama Siswa</th>
                            <th class="border-0">Mata Pelajaran</th>
                            <th class="border-0">Guru</th>
                            <th class="border-0 text-center">Jam</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 rounded-end-2">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php if (empty($id_kelas)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted mb-2"><i class="bi bi-filter-circle fs-1"></i></div>
                                    <h6 class="fw-semibold">Silakan pilih kelas terlebih dahulu.</h6>
                                    <p class="small text-muted">Data absensi sangat banyak, filter kelas dibutuhkan untuk mempercepat pemuatan data.</p>
                                </td>
                            </tr>
                        <?php elseif (empty($rows)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted mb-2"><i class="bi bi-inbox fs-1"></i></div>
                                    <h6 class="fw-semibold">Tidak ada log absensi pelajaran</h6>
                                    <p class="small text-muted">Guru belum menginput presensi pada tanggal dan kelas yang dipilih.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($rows as $r): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-semibold text-dark"><?= esc($r['nama_siswa']) ?></div>
                                    <small class="text-muted"><?= esc($r['nis']) ?></small>
                                </td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary border"><?= esc($r['nama_mapel']) ?></span></td>
                                <td><i class="bi bi-person-video3 text-muted me-1"></i> <?= esc($r['nama_guru']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">
                                        <?= substr($r['jam_mulai'], 0, 5) ?> - <?= substr($r['jam_selesai'], 0, 5) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $s = strtolower($r['status']);
                                        $bg = 'bg-secondary';
                                        if ($s == 'hadir') $bg = 'bg-success';
                                        elseif ($s == 'izin') $bg = 'bg-warning text-dark';
                                        elseif ($s == 'sakit') $bg = 'bg-info text-dark';
                                        elseif ($s == 'alpa' || $s == 'bolos') $bg = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $bg ?> px-3 py-2 rounded-pill"><?= esc(ucfirst($s)) ?></span>
                                </td>
                                <td><small class="text-muted fst-italic"><?= esc($r['catatan'] ?: '-') ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>


