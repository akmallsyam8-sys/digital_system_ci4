<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* â”€â”€ Hero Header â”€â”€ */
.page-hero {
    background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 55%, #0369a1 100%);
    border-radius: 24px;
    padding: 40px 48px;
    color: #fff;
    position: relative;
    overflow: hidden;
    margin-bottom: 35px;
    box-shadow: 0 15px 35px rgba(14,165,233,0.25);
    border: 1px solid rgba(255,255,255,0.1);
}
.page-hero::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 350px; height: 350px;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);
    border-radius: 50%;
}
.page-hero::after {
    content: '';
    position: absolute;
    bottom: -40%; left: -5%;
    width: 250px; height: 250px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
    border-radius: 50%;
}
.page-hero .hero-icon {
    width: 70px; height: 70px;
    background: rgba(255,255,255,0.15);
    border-radius: 22px;
    display: flex; align-items: center; justify-content: center;
    font-size: 32px;
    flex-shrink: 0;
    backdrop-filter: blur(10px);
    font-weight: 800;
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.page-hero h3 {
    font-size: 2rem;
    letter-spacing: -0.5px;
}

/* â”€â”€ Tab Pills â”€â”€ */
.tab-pill-nav {
    display: flex;
    gap: 8px;
    background: #f1f5f9;
    border-radius: 16px;
    padding: 6px;
    margin-bottom: 25px;
    width: 100%;
    max-width: 100%;
    flex-wrap: nowrap !important;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #e2e8f0;
    scrollbar-width: none;
}
.tab-pill-nav::-webkit-scrollbar {
    display: none;
}
.tab-pill-nav .nav-item {
    flex-shrink: 0;
}
.tab-pill-nav .nav-link {
    border: none;
    border-radius: 12px;
    padding: 10px 22px;
    font-weight: 600;
    font-size: 0.88rem;
    color: #64748b;
    background: transparent;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
}
.tab-pill-nav .nav-link:hover {
    color: #334155;
    background: rgba(0,0,0,0.03);
}
.tab-pill-nav .nav-link.active {
    background: #fff;
    color: #0ea5e9;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

/* â”€â”€ Cards & Tables â”€â”€ */
.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    border: 1px solid rgba(0,0,0,0.04);
    box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    padding: 28px;
    margin-bottom: 24px;
}
.stat-card {
    background: #f8fafc;
    border-radius: 20px;
    padding: 24px 20px;
    border: 1px solid #e2e8f0;
    text-align: center;
    transition: all 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}
.stat-card h3 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 8px;
    letter-spacing: -1px;
}
.stat-card p {
    color: #64748b;
    font-size: 0.8rem;
    font-weight: 700;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.stat-danger { color: #ef4444; }
.stat-success { color: #10b981; }

.table-modern {
    margin-bottom: 0;
}
.table-modern th {
    background: #f8fafc;
    color: #475569;
    font-weight: 700;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    padding: 16px 20px;
    border-bottom: 2px solid #e2e8f0;
}
.table-modern td {
    padding: 16px 20px;
    vertical-align: middle;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.9rem;
    transition: background 0.2s;
}
.table-modern tbody tr {
    transition: all 0.3s ease;
}
.table-modern tbody tr:hover td {
    background: #f8fafc;
}

@media (max-width: 768px) {
    .page-hero {
        padding: 22px 18px;
        border-radius: 18px;
        margin-bottom: 20px;
    }
    .page-hero .d-flex {
        gap: 14px !important;
    }
    .page-hero .hero-icon {
        width: 52px;
        height: 52px;
        font-size: 24px;
        border-radius: 16px;
    }
    .page-hero h3 {
        font-size: 1.4rem;
    }
    .page-hero p {
        font-size: 0.8rem;
    }
    .tab-pill-nav {
        border-radius: 14px;
        padding: 5px;
        margin-bottom: 20px;
    }
    .tab-pill-nav .nav-link {
        padding: 8px 16px;
        font-size: 0.82rem;
        border-radius: 10px;
    }
    .glass-card {
        padding: 18px 16px;
        border-radius: 18px;
        margin-bottom: 18px;
    }
    .stat-card {
        padding: 16px 12px;
        border-radius: 16px;
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center shadow-sm fw-bold flex-shrink-0" style="width: 48px; height: 48px; font-size: 20px;">
                <?= strtoupper(substr($siswa['nama'], 0, 1)) ?>
            </div>
            <div>
                <h3 class="m-0 text-white"><?= esc($siswa['nama']) ?></h3>
                <p class="m-0 text-white opacity-75">
                    NIS: <?= esc($siswa['nis']) ?> &bull; Kelas: <?= esc($siswa['nama_kelas']) ?: '-' ?> &bull; <?= $siswa['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?>
                </p>
            </div>
        </div>
        <div>
            <?php if(!isset($is_siswa_panel) || !$is_siswa_panel): ?>
            <a href="<?= base_url('gurubk/siswa') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="px-2 px-md-4">
    <!-- Tabs -->
    <ul class="nav tab-pill-nav" id="siswaTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab">Profil & Poin</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat" type="button" role="tab">Pelanggaran & Penghargaan</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="absen-tab" data-bs-toggle="tab" data-bs-target="#absen" type="button" role="tab">Absensi Akademik</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pelajaran-tab" data-bs-toggle="tab" data-bs-target="#pelajaran" type="button" role="tab">Absensi Pelajaran</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="ibadah-tab" data-bs-toggle="tab" data-bs-target="#ibadah" type="button" role="tab">Absensi Ibadah</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="agenda-tab" data-bs-toggle="tab" data-bs-target="#agenda" type="button" role="tab">Absensi Agenda</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-primary fw-bold" id="tren-tab" data-bs-toggle="tab" data-bs-target="#tren" type="button" role="tab"><i class="bi bi-graph-up me-1"></i> Rapor Karakter Lintas Tahun</button>
        </li>
    </ul>

    <div class="tab-content" id="siswaTabsContent">
        <!-- TAB 1: PROFIL & POIN -->
        <div class="tab-pane fade show active" id="profil" role="tabpanel">
            <?= view('gurubk/siswa/tabs/profil') ?>
        </div>

        <!-- TAB 2: PELANGGARAN & PENGHARGAAN -->
        <div class="tab-pane fade" id="riwayat" role="tabpanel">
            <?= view('gurubk/siswa/tabs/riwayat') ?>
        </div>

        <!-- TAB 5: TREN & RAPOR KARAKTER -->
        <div class="tab-pane fade" id="tren" role="tabpanel">
            <?= view('gurubk/siswa/tabs/tren') ?>
        </div>

        <!-- TAB 3: ABSENSI AKADEMIK -->
        <div class="tab-pane fade" id="absen" role="tabpanel">
            <?= view('gurubk/siswa/tabs/absen') ?>
        </div>

        <!-- TAB ABSENSI PELAJARAN -->
        <div class="tab-pane fade" id="pelajaran" role="tabpanel">
            <?= view('gurubk/siswa/tabs/pelajaran') ?>
        </div>

        <!-- TAB 4: ABSENSI IBADAH -->
        <div class="tab-pane fade" id="ibadah" role="tabpanel">
            <?= view('gurubk/siswa/tabs/ibadah') ?>
        </div>

        <!-- TAB 5: ABSENSI AGENDA -->
        <div class="tab-pane fade" id="agenda" role="tabpanel">
            <?= view('gurubk/siswa/tabs/agenda') ?>
        </div>

    </div>
    
    <!-- MODALS & SCRIPTS -->
    <?= view('gurubk/siswa/tabs/modals') ?>

    </div>
</div>
<?= view('layout/footer') ?>
