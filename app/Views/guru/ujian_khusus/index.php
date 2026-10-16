<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
.hover-card { 
    transition: transform 0.2s ease, box-shadow 0.2s ease; 
}
.hover-card:hover { 
    transform: translateY(-4px); 
    box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; 
}
</style>

<div class="content-wrapper">
    <div class="page-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-calendar-event me-1"></i> Ujian Khusus
                </span>
                <h3 class="page-title text-white mb-2">Jadwal Menguji Saya</h3>
                <p class="page-subtitle text-white-50 mb-0">Daftar kelas dan materi ujian yang diplot untuk Anda uji.</p>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <div class="row g-3 g-md-4">
            <?php if(empty($jadwal)): ?>
            <div class="col-12 text-center py-5">
                <div class="card border-0 shadow-sm rounded-4 p-5 bg-white text-muted">
                    <i class="bi bi-calendar-x fs-1 d-block mb-3 text-secondary"></i>
                    Belum ada jadwal menguji khusus untuk Anda.
                </div>
            </div>
            <?php endif; ?>
            
            <?php foreach($jadwal as $j): ?>
            <div class="col-12 col-sm-6 col-lg-4 mb-3">
                <div class="card border-0 shadow-sm rounded-4 h-100 hover-card bg-white">
                    <div class="card-body p-4 text-center">
                        <div class="mb-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 fs-6 px-3 py-2 rounded-pill"><?= esc($j['nama_kelas']) ?></span>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?= esc($j['nama_ujian']) ?></h5>
                        <p class="text-muted small mb-4"><i class="bi bi-tags me-1 text-primary"></i> Kategori: <?= esc($j['kategori_ujian']) ?></p>
                        
                        <a href="<?= base_url('guru/ujian_khusus/input/'.$j['id']) ?>" class="btn btn-primary rounded-pill px-4 w-100 py-2 shadow-sm d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-pencil-square"></i> Input Nilai
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?= view('layout/footer') ?>

