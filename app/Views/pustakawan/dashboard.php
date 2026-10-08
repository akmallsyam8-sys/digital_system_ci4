<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="mainContent">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h3 class="fw-bold m-0"><i class="bi bi-speedometer2 text-primary me-2"></i> Dashboard Pustakawan</h3>
            <div class="text-muted text-end">
                <small><i class="bi bi-calendar-event me-1"></i> <?= date('d M Y') ?></small>
            </div>
        </div>

        <div class="row g-4">
            <!-- Statistik Buku -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 hover-lift border-0 rounded-4" style="background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); color: white;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-white-50 fw-semibold mb-2">Total Koleksi Buku</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($buku ?? 0) ?></h2>
                        </div>
                        <div class="fs-1 text-white-50">
                            <i class="bi bi-journals"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ebook -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 hover-lift border-0 rounded-4" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); color: white;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-white-50 fw-semibold mb-2">Total E-Book</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($ebook ?? 0) ?></h2>
                        </div>
                        <div class="fs-1 text-white-50">
                            <i class="bi bi-journal-richtext"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Peminjaman Aktif -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 hover-lift border-0 rounded-4" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-white-50 fw-semibold mb-2">Peminjaman Aktif</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($peminjaman ?? 0) ?></h2>
                        </div>
                        <div class="fs-1 text-white-50">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total PDF -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 hover-lift border-0 rounded-4" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h6 class="text-white-50 fw-semibold mb-2">Koleksi PDF</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($pdf ?? 0) ?></h2>
                        </div>
                        <div class="fs-1 text-white-50">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-4">Grafik Peminjaman Bulanan</h5>
                    <div class="d-flex justify-content-center align-items-center text-muted" style="height: 300px; background: var(--bg-light); border-radius: 12px; border: 1px dashed rgba(0,0,0,0.1);">
                        <div class="text-center">
                            <i class="bi bi-bar-chart fs-1 mb-2"></i>
                            <p>Fitur Chart Akan Segera Hadir</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <h5 class="fw-bold mb-4">Aktivitas Terbaru</h5>
                    <ul class="list-unstyled">
                    <?php if(!empty($aktivitas)): ?>
                        <?php foreach($aktivitas as $a): ?>
                        <li class="d-flex mb-3">
                            <div class="me-3 text-<?= ($a['status'] === 'dipinjam') ? 'warning' : 'success' ?>">
                                <i class="bi bi-circle-fill" style="font-size: 10px;"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold">Buku <?= ucfirst($a['status']) ?></p>
                                <small class="text-muted"><?= esc($a['nama_siswa']) ?> - <?= esc($a['judul_buku']) ?></small>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="text-muted">Belum ada aktivitas.</li>
                    <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<?= view('layout/footer') ?>

