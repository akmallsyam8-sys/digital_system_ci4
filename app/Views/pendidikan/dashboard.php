<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-speedometer2 text-primary me-2"></i> Dashboard Pendidikan</h3>
            <p class="text-muted mb-0">Selamat datang di Panel Bagian Pendidikan, <?= session('nama') ?>.</p>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4 glass-panel">
                <div class="card-body p-5 text-center">
                    <img src="<?= base_url('images/pendidikan.png') ?>" alt="Welcome" style="max-height: 200px; opacity:0.8; margin-bottom: 20px;" onerror="this.style.display='none'">
                    <h4 class="fw-bold text-dark mb-3">Sistem Akademik Digital</h4>
                    <p class="text-muted fs-5">Gunakan menu di sebelah kiri untuk mengelola data akademik seperti Tahun Ajaran, Kelas, Mata Pelajaran, dan Jadwal Mengajar.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>

