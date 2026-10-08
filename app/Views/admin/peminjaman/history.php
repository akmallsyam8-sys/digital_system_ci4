<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-clock-history text-primary me-2"></i> Histori Peminjaman</h3>
            <p class="text-muted mb-0">Catatan riwayat transaksi peminjaman buku perpustakaan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-outline-secondary shadow-sm rounded-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Peminjaman Aktif
            </a>
            <a href="<?= base_url('admin/peminjaman/pinjam') ?>" class="btn btn-elegant shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Pinjam Buku Baru
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <form action="<?= base_url('admin/peminjaman/history') ?>" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted small">Dari Tanggal (Pinjam)</label>
                    <input type="date" name="start_date" class="form-control" value="<?= $start_date ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold text-muted small">Sampai Tanggal (Pinjam)</label>
                    <input type="date" name="end_date" class="form-control" value="<?= $end_date ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-elegant w-100">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100 p-2 glass-panel">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-card-checklist fs-1"></i>
                    </div>
                    <div>
                        <h6 class="card-title fw-normal mb-1 opacity-75">Total Transaksi</h6>
                        <h3 class="fw-bold mb-0"><?= count($history) ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 bg-danger text-white h-100 p-2 glass-panel">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-cash-coin fs-1"></i>
                    </div>
                    <div>
                        <h6 class="card-title fw-normal mb-1 opacity-75">Total Denda Terkumpul</h6>
                        <h3 class="fw-bold mb-0 fs-4">Rp <?= number_format(array_sum(array_column($history, 'denda')), 0, ',', '.') ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-archive text-primary me-2"></i> Arsip Peminjaman</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Peminjam</th>
                            <th class="border-0">Buku</th>
                            <th class="border-0">Tgl Pinjam</th>
                            <th class="border-0">Batas Kembali</th>
                            <th class="border-0">Tgl Dikembalikan</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 rounded-end-2 text-end">Denda</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                    <?php $no = 1; foreach ($history as $h): ?>
                        <?php 
                            $isReturned = ($h['status'] === 'dikembalikan');
                            $isLate = (strtotime(date('Y-m-d')) > strtotime($h['tanggal_kembali_rencana'])) && !$isReturned;
                            
                            // Dynamic late fine if not returned yet
                            $displayDenda = $h['denda'];
                            if (!$isReturned && (strtotime(date('Y-m-d')) > strtotime($h['tanggal_kembali_rencana']))) {
                                $diff = strtotime(date('Y-m-d')) - strtotime($h['tanggal_kembali_rencana']);
                                $daysLate = floor($diff / (60 * 60 * 24));
                                $displayDenda = $daysLate * ($denda_per_hari ?? 1000);
                            }
                        ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><i class="bi bi-person-circle text-muted me-1"></i> <?= $h['nama_siswa'] ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= $h['judul_buku'] ?></div>
                                <code class="text-muted bg-light px-1 rounded small"><?= $h['kode_buku'] ?></code>
                            </td>
                            <td><span class="text-muted"><i class="bi bi-calendar-event me-1"></i> <?= date('d/m/Y', strtotime($h['tanggal_pinjam'])) ?></span></td>
                            <td><span class="text-muted"><i class="bi bi-calendar-check me-1"></i> <?= date('d/m/Y', strtotime($h['tanggal_kembali_rencana'])) ?></span></td>
                            <td>
                                <?php if($isReturned): ?>
                                    <span class="fw-medium text-success"><i class="bi bi-check2-all me-1"></i> <?= date('d/m/Y H:i', strtotime($h['tanggal_kembali_aktual'])) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isReturned): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1"><i class="bi bi-check-circle me-1"></i> Selesai</span>
                                <?php elseif ($isLate): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i class="bi bi-exclamation-triangle me-1"></i> Terlambat</span>
                                <?php else: ?>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2 py-1"><i class="bi bi-book-half me-1"></i> Dipinjam</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end <?= $displayDenda > 0 ? 'text-danger fw-bold' : 'text-muted' ?>">
                                <?php if($displayDenda > 0): ?>
                                    <i class="bi bi-cash me-1"></i> Rp <?= number_format($displayDenda, 0, ',', '.') ?>
                                <?php else: ?>
                                    Rp 0
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($history)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-clock-history fs-1"></i></div>
                                <h6 class="fw-semibold">Belum ada riwayat peminjaman.</h6>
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


