<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DS Bina Cendikia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/bootstrap-icons.css') ?>">
    
    <!-- PWA Setup -->
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="theme-color" content="#007bff">
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
          navigator.serviceWorker.register('<?= base_url('service-worker.js') ?>').then(function(registration) {
            console.log('ServiceWorker registration successful with scope: ', registration.scope);
          }, function(err) {
            console.log('ServiceWorker registration failed: ', err);
          });
        });
      }
    </script>
</head>

<body>
<?= view('layout/header_landing') ?>

<div class="main-wrapper">
    <div class="main-content">
        <!-- HERO -->
        <section class="hero py-2 py-lg-5 mt-3 mt-lg-5">
            <div class="container py-2 py-lg-5">
                <div class="row align-items-center text-center text-lg-start">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <span class="badge bg-indigo bg-opacity-10 text-indigo border border-indigo border-opacity-25 px-3 py-2 rounded-pill mb-3 fw-bold">🌟 Platform Digital Terbaru</span>
                        <h1 class="fw-bold display-4 lh-sm mb-4">
                            <?= $landingSettings['hero_title'] ?>
                        </h1>
                        <p class="lead text-light opacity-75 mb-4 px-3 px-lg-0">
                            <?= esc($landingSettings['hero_subtitle']) ?>
                        </p>
                        <div class="hero-buttons d-flex gap-3 justify-content-center justify-content-lg-start flex-wrap">
                            <a href="<?= base_url('buku') ?>" class="btn-primary-glow btn px-4 py-2 rounded-pill shadow-lg w-100 w-sm-auto mb-2 mb-sm-0" style="max-width: 250px;">Jelajah Buku</a>
                            <a href="<?= base_url('presensi') ?>" class="btn-glass rounded-pill w-100 w-sm-auto" style="max-width: 250px;">Presensi</a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center position-relative mt-4 mt-lg-0">
                        <div class="position-relative z-1 px-3 px-lg-0">
                            <?php $heroImg = !empty($landingSettings['hero_image']) ? base_url('uploads/landing/' . $landingSettings['hero_image']) : 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; ?>
                            <img src="<?= $heroImg ?>" class="img-fluid rounded-4 shadow-lg" alt="Hero Image" style="border: 1px solid var(--border); max-height: 400px; object-fit: cover;">
                        </div>
                        <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 bg-indigo opacity-25" style="filter: blur(60px); z-index: 0; border-radius: 50%;"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- JAM DIGITAL -->
        <section class="py-4 py-lg-5 mt-3 mt-lg-5">
            <div class="container">
                <div class="d-flex flex-column flex-lg-row gap-4 gap-lg-5 align-items-center justify-content-center glass-panel p-4 p-lg-5 mx-2 mx-lg-0">
                    <div class="text-center w-100" style="max-width: 300px;">
                        <div class="fw-bolder" style="font-size: clamp(48px, 10vw, 80px); line-height: 1; letter-spacing: -2px; color: var(--text);" id="time">00:00</div>
                        <div class="text-indigo fw-bold fs-4 mt-2" id="seconds">00</div>
                        <div class="text-muted fw-semibold mt-3" id="date">-</div>
                    </div>
                    <div class="text-center text-lg-start w-100 border-top border-lg-top-0 pt-4 pt-lg-0 ps-lg-5" style="border-left: 0; border-color: rgba(255,255,255,0.1) !important; max-width: 450px;">
                        <style>
                            @media (min-width: 992px) {
                                .jam-digital-quote { border-top: none !important; border-left: 1px solid rgba(255,255,255,0.1) !important; }
                            }
                        </style>
                        <div class="jam-digital-quote h-100">
                            <strong class="text-light fs-4 fs-lg-3 d-block mb-3">“Waktu tidak menunggu siapa pun.”</strong>
                            <p class="text-muted mb-0 lh-lg" style="font-size: 1rem;">
                                Gunakan hari ini sebaik mungkin,<br>
                                karena detik yang berlalu tak akan kembali.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- BUKU -->
        <section class="py-5 mt-5 mb-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">Koleksi Terpopuler</h2>
                    <p class="text-muted">Jelajahi perpustakaan digital kami</p>
                </div>
                <div class="row g-4">
                <?php if (!empty($randomBuku)): ?>
                    <?php foreach ($randomBuku as $b): ?>
                        <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                            <div class="glass-card h-100 p-3 text-center">
                                <?php if (!empty($b['gambar'])): ?>
                                    <img src="<?= base_url('uploads/buku/' . esc($b['gambar'])) ?>" alt="<?= esc($b['judul'] ?? '') ?>" class="img-fluid rounded-3 mb-3 shadow-sm" style="height: 180px; width: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center bg-dark bg-opacity-50 text-muted mb-3 rounded-3" style="height: 180px;">
                                        <i class="bi bi-journal-text fs-1"></i>
                                    </div>
                                <?php endif; ?>
                                <h6 class="mt-2 fw-semibold text-truncate mb-2 text-light" title="<?= esc($b['judul'] ?? '') ?>"><?= esc($b['judul'] ?? '') ?></h6>
                                <span class="badge bg-indigo bg-opacity-10 text-indigo border border-indigo border-opacity-25 rounded-pill px-3"><?= esc($b['nama_kategori'] ?? 'Umum') ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted">
                        <i class="bi bi-journal-x fs-1 d-block mb-3"></i> Belum ada data buku.
                    </div>
                <?php endif; ?>
                </div>
            </div>
        </section>
    </div>
    
    <?= view('layout/footer_landing') ?>
</div>

<script>
function updateClock() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');

    document.getElementById('time').innerText = `${h}:${m}`;
    document.getElementById('seconds').innerText = s;

    const hari = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"];
    const bulan = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];

    document.getElementById('date').innerText =
        `${hari[now.getDay()]}, ${now.getDate()} ${bulan[now.getMonth()]} ${now.getFullYear()}`;
}
setInterval(updateClock, 1000);
updateClock();
</script>

<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
