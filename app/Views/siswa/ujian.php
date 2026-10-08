
<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
<div class="container-fluid pt-4 px-4">
    <div class="bg-white rounded p-4 shadow-sm border-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h4 class="fw-bold mb-0 text-gradient"><i class="bi bi-laptop me-2 text-success"></i>Ujian Online & Kuis</h4>
        </div>
        <div class="row g-4">
            <?php foreach($ujian as $u): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h5 class="card-title text-primary"><?= esc($u['judul']) ?></h5>
                        <h6 class="text-muted"><?= esc($u['nama_mapel']) ?></h6>
                        <hr>
                        <p class="mb-1"><i class="bi bi-calendar"></i> <?= date('d M Y, H:i', strtotime($u['waktu_mulai'])) ?></p>
                        <p class="mb-1"><i class="bi bi-clock"></i> Durasi: <?= $u['durasi_menit'] ?> Menit</p>
                        <p class="mb-3"><span class="badge bg-secondary"><?= $u['jenis_ujian'] ?></span></p>
                        
                        <?php 
                            $now = time();
                            $start = strtotime($u['waktu_mulai']);
                            $end = strtotime($u['waktu_selesai']);
                            
                            if ($u['skor_saya'] !== null) {
                                echo "<div class='alert alert-success p-2'>Skor Anda: <strong>{$u['skor_saya']}</strong></div>";
                            } elseif ($now < $start) {
                                echo "<button class='btn btn-outline-secondary w-100' disabled>Belum Mulai</button>";
                            } elseif ($now > $end) {
                                echo "<button class='btn btn-outline-danger w-100' disabled>Waktu Habis</button>";
                            } else {
                                echo "<a href='#' class='btn btn-primary w-100'>Kerjakan Sekarang</a>";
                            }
                        ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(empty($ujian)): ?>
            <div class="col-12 text-center text-muted">Belum ada ujian terjadwal.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>
<?= view('layout/footer') ?>

