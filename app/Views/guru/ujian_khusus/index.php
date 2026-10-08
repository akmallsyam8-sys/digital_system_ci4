<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-calendar-event text-primary me-2"></i> Jadwal Menguji Saya</h3>
            <p class="text-muted mb-0">Daftar kelas yang diplot untuk Anda uji.</p>
        </div>
    </div>

    <div class="px-4">
        <div class="row">
            <?php if(empty($jadwal)): ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-calendar-x fs-1"></i>
                <p class="mt-2">Belum ada jadwal menguji khusus untuk Anda.</p>
            </div>
            <?php endif; ?>
            
            <?php foreach($jadwal as $j): ?>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 hover-card glass-panel">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill"><?= esc($j['nama_kelas']) ?></span>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?= esc($j['nama_ujian']) ?></h5>
                        <p class="text-muted small mb-4"><i class="bi bi-tags me-1"></i> Kategori: <?= esc($j['kategori_ujian']) ?></p>
                        
                        <a href="<?= base_url('guru/ujian_khusus/input/'.$j['id']) ?>" class="btn btn-outline-primary rounded-pill px-4 w-100">
                            <i class="bi bi-pencil-square me-2"></i> Input Nilai
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<style>
.hover-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.hover-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>
<?= view('layout/footer') ?>

