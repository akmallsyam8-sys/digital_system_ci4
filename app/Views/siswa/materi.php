
<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
<div class="container-fluid pt-4 px-4">
    <div class="bg-white rounded p-4 shadow-sm border-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h4 class="fw-bold mb-0 text-gradient"><i class="bi bi-journal-richtext me-2 text-primary"></i>Materi Pelajaran</h4>
        </div>
        <div class="row g-4">
            <?php foreach($materi as $m): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?= esc($m['nama_mapel']) ?></span>
                        <h5 class="card-title"><?= esc($m['judul']) ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted">Oleh: <?= esc($m['nama_guru']) ?></h6>
                        <p class="card-text small"><?= nl2br(esc($m['deskripsi'])) ?></p>
                        <hr>
                        <?php if($m['file_lampiran']): ?>
                            <a href="<?= base_url('uploads/materi/'.$m['file_lampiran']) ?>" class="btn btn-outline-primary btn-sm w-100" target="_blank">
                                <i class="bi bi-download me-2"></i>Unduh Materi
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">Tidak ada lampiran</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-transparent text-muted small">
                        Diunggah: <?= date('d M Y, H:i', strtotime($m['tanggal_dibuat'])) ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($materi)): ?>
            <div class="col-12 text-center text-muted">Belum ada materi pelajaran.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>
<?= view('layout/footer') ?>

