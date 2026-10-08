<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>E-Mading - DS Bina Cendikia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/bootstrap-icons.css') ?>">
    <style>
    /* ================= NORMAL CAROUSEL ================= */
    .carousel-item img {
        height: 500px;
        object-fit: cover;
        border-radius: var(--radius-card);
        cursor: pointer;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    @media(max-width:768px) {
        .carousel-item img { height: 300px; }
    }

    /* ================= FULLSCREEN ================= */
    .modal-fullscreen { padding: 0 !important; }
    .modal-fullscreen .modal-content {
        height: 100vh;
        background: rgba(0,0,0,0.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: none;
        margin: 0;
    }
    .modal-fullscreen .modal-body {
        padding: 0;
        height: 100vh;
        display: flex;
    }
    #carouselFull { height: 100vh; width: 100%; }
    #carouselFull .carousel-inner,
    #carouselFull .carousel-item { height: 100vh; }
    .full-img {
        width: 100%;
        height: 100vh;
        object-fit: contain;
    }
    .carousel-control-prev, .carousel-control-next {
        width: 10%;
        opacity: 0.8;
    }
    .carousel-control-prev-icon, .carousel-control-next-icon {
        width: 3rem;
        height: 3rem;
        background-color: rgba(0,0,0,0.5);
        border-radius: 50%;
        background-size: 50%;
    }
    </style>
</head>

<body>

<?= view('layout/header_landing') ?>

<div class="main-wrapper">
    <div class="main-content">
        <section class="py-5 mt-4">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold mb-3">📰 E-Mading Sekolah</h2>
                    <p class="text-muted">Informasi dan berita terkini seputar sekolah</p>
                </div>
                
                <div class="glass-panel p-3 mx-auto" style="max-width: 900px;">
                    <?php if(!empty($data)): ?>
                    <div id="carouselMading" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                        <div class="carousel-inner">
                            <?php foreach($data as $index=>$row):
                                $gambar = base_url('uploads/mading/' . $row['gambar']);
                            ?>
                            <div class="carousel-item <?= $index==0?'active':'' ?>">
                                <img src="<?= $gambar ?>" class="d-block w-100" onclick="openFullscreen(<?= $index ?>)">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselMading" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselMading" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-images fs-1 d-block mb-3"></i>
                        <h5 class="fw-semibold">Belum ada mading aktif.</h5>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>

    <!-- ================= FULLSCREEN MODAL ================= -->
    <div class="modal fade" id="modalFull" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-body">
                    <div id="carouselFull" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                        <div class="carousel-inner">
                            <?php foreach($data as $index=>$row):
                                $gambar = base_url('uploads/mading/' . $row['gambar']);
                            ?>
                            <div class="carousel-item <?= $index==0?'active':'' ?>">
                                <img src="<?= $gambar ?>" class="full-img">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselFull" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselFull" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-light position-absolute top-0 end-0 m-4 rounded-pill" data-bs-dismiss="modal" style="z-index: 1055;">
                    <i class="bi bi-x-lg me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>

    <?= view('layout/footer_landing') ?>
</div>

<script>
function openFullscreen(index) {
    const modal = new bootstrap.Modal(document.getElementById('modalFull'));
    modal.show();
    const carousel = bootstrap.Carousel.getOrCreateInstance(document.getElementById('carouselFull'));
    carousel.to(index);
}
</script>
<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
