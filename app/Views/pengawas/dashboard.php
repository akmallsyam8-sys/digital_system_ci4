<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-eye text-primary me-2"></i> Dashboard Pengawas</h3>
            <p class="text-muted mb-0">Selamat datang, <?= session()->get('nama') ?>.</p>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 py-2 px-3 rounded-pill">
                <i class="bi bi-shield-check me-1"></i> Pengawas
            </span>
        </div>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift" style="background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); color: white;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 fw-semibold mb-2">Role</h6>
                        <h3 class="fw-bold mb-0">Pengawas</h3>
                    </div>
                    <div class="fs-1 text-white-50">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-lift { transition: transform 0.2s; }
.hover-lift:hover { transform: translateY(-5px); }
</style>

<?= view('layout/footer') ?>

