<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
    .portal-wrapper {
        position: relative;
        width: 100%;
        min-height: 85vh;
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
    }

    .portal-iframe {
        width: 100%;
        height: 85vh;
        border: none;
        display: block;
        background: #f8fafc;
    }

    .portal-loader {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 10;
        transition: opacity 0.3s ease;
    }

    .portal-loader.fade-out {
        opacity: 0;
        pointer-events: none;
    }

    @media (max-width: 768px) {
        .portal-wrapper {
            border-radius: 14px;
            min-height: 88vh;
        }
        .portal-iframe {
            height: 88vh;
        }
    }
</style>

<div class="content-wrapper">
    <div class="container-fluid px-2 px-md-4 py-3">
        <!-- Header Halaman -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="bi bi-wallet2 me-2 text-primary"></i>Informasi Uang Saku & Saldo
                </h4>
                <p class="text-muted small mb-0">
                    Dompet digital santri, saldo uang jajan, serta riwayat belanja dan top-up (NIS: <strong><?= esc($nis) ?></strong>).
                </p>
            </div>
            <?php if ($isActive): ?>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-sm" onclick="reloadPortal()">
                    <i class="bi bi-arrow-clockwise me-1"></i> Muat Ulang
                </button>
                <a href="<?= esc($portalUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Layar Penuh
                </a>
            </div>
            <?php endif; ?>
        </div>

        <?php if (!$isActive): ?>
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-3">
                <div class="my-3">
                    <i class="bi bi-tools text-warning display-4"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">Layanan Sedang Dalam Pemeliharaan</h4>
                <p class="text-muted mx-auto mb-4" style="max-width: 520px;">
                    Modul dompet uang saku (<strong><?= esc($namaLayanan) ?></strong>) saat ini sedang dinonaktifkan sementara oleh Administrator untuk pemeliharaan sistem. Silakan hubungi bagian pengurus atau cek kembali secara berkala.
                </p>
                <div>
                    <a href="<?= base_url('siswa/dashboard') ?>" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Kontainer Iframe Portal -->
            <div class="portal-wrapper">
                <!-- Spinner Loading Animasi -->
                <div id="portalLoader" class="portal-loader">
                    <div class="spinner-border text-primary mb-3" role="status" style="width: 2.8rem; height: 2.8rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Menghubungkan ke Dompet SmartPay...</h6>
                    <small class="text-muted">Memuat data saldo & riwayat santri NIS: <?= esc($nis) ?></small>
                </div>

                <!-- Iframe Menampilkan Kartu Uang Saku Realtime dari Web SmartPay -->
                <iframe 
                    id="smartpayFrame"
                    class="portal-iframe" 
                    src="<?= esc($portalUrl) ?>"
                    allow="fullscreen"
                    loading="lazy"
                    onload="hidePortalLoader()">
                </iframe>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function hidePortalLoader() {
        const loader = document.getElementById('portalLoader');
        if (loader) {
            loader.classList.add('fade-out');
            setTimeout(() => { loader.style.display = 'none'; }, 300);
        }
    }

    function reloadPortal() {
        const loader = document.getElementById('portalLoader');
        const frame = document.getElementById('smartpayFrame');
        if (loader) {
            loader.style.display = 'flex';
            loader.classList.remove('fade-out');
        }
        if (frame) {
            frame.src = frame.src;
        }
    }

    // Pengaman jika koneksi membutuhkan waktu lebih dari 5 detik
    setTimeout(hidePortalLoader, 5000);
</script>

<?= view('layout/footer') ?>
