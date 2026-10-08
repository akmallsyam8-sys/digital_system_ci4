<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-journal-arrow-up text-primary me-2"></i> Peminjaman Buku Aktif</h3>
            <p class="text-muted mb-0">Pantau buku yang sedang dipinjam oleh siswa.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/peminjaman/history') ?>" class="btn btn-elegant-accent shadow-sm">
                <i class="bi bi-clock-history me-1"></i> Histori Peminjaman
            </a>
            <a href="<?= base_url('admin/peminjaman/pinjam') ?>" class="btn btn-elegant shadow-sm">
                <i class="bi bi-plus-circle-fill me-1"></i> Pinjam Buku Baru
            </a>
        </div>
    </div>

    <!-- Notifikasi SweetAlert otomatis aktif dari footer -->

    <div class="card border-0 shadow-sm rounded-4 mt-2 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Peminjaman Aktif</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Buku</th>
                            <th class="border-0">Peminjam</th>
                            <th class="border-0">Tgl Pinjam</th>
                            <th class="border-0">Tgl Kembali Rencana</th>
                            <th class="border-0 text-center">Status</th>
                            <th class="border-0 text-end">Denda Berjalan</th>
                            <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                    <?php $no = 1; foreach ($loans as $l): ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-semibold text-dark"><?= $l['judul_buku'] ?></div>
                                <code class="text-muted bg-light px-1 rounded small"><?= $l['kode_buku'] ?></code>
                            </td>
                            <td class="fw-medium text-dark">
                                <i class="bi bi-person-circle text-muted me-1"></i> <?= $l['nama_siswa'] ?>
                            </td>
                            <td><span class="text-muted"><i class="bi bi-calendar-event me-1"></i> <?= date('d/m/Y', strtotime($l['tanggal_pinjam'])) ?></span></td>
                            <td>
                                <?php 
                                    $isLate = (strtotime(date('Y-m-d')) > strtotime($l['tanggal_kembali_rencana']));
                                    if ($isLate) {
                                        echo '<span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i> ' . date('d/m/Y', strtotime($l['tanggal_kembali_rencana'])) . '</span>';
                                    } else {
                                        echo '<span class="text-muted"><i class="bi bi-calendar-check me-1"></i> ' . date('d/m/Y', strtotime($l['tanggal_kembali_rencana'])) . '</span>';
                                    }
                                ?>
                            </td>
                            <td class="text-center">
                                <?php if ($isLate): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><i class="bi bi-clock-history me-1"></i> Terlambat</span>
                                <?php else: ?>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2 py-1"><i class="bi bi-book-half me-1"></i> Dipinjam</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php 
                                    $runningFine = 0;
                                    if ($isLate) {
                                        $diff = strtotime(date('Y-m-d')) - strtotime($l['tanggal_kembali_rencana']);
                                        $daysLate = floor($diff / (60 * 60 * 24));
                                        $runningFine = $daysLate * ($denda_per_hari ?? 1000);
                                    }
                                    echo ($runningFine > 0) ? '<span class="text-danger fw-bold"><i class="bi bi-cash me-1"></i> Rp ' . number_format($runningFine, 0, ',', '.') . '</span>' : '<span class="text-muted"><i class="bi bi-check2-circle me-1"></i> Rp 0</span>';
                                ?>
                            </td>
                            <td class="text-center">
                                <a href="javascript:void(0)" 
                                   onclick="confirmReturn('<?= base_url('admin/peminjaman/kembali/' . $l['id']) ?>')"
                                   class="btn btn-outline-success btn-sm w-100 rounded-3 fw-medium">
                                    <i class="bi bi-arrow-return-left"></i> Kembalikan
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($loans)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-journal-x fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada peminjaman aktif saat ini.</h6>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
function confirmReturn(url) {
    Swal.fire({
        title: 'Konfirmasi Pengembalian',
        text: "Apakah Anda yakin buku ini sudah dikembalikan dengan benar?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Sudah!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

<?= view('layout/footer') ?>


