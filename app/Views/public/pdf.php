<?php
$detail = $detail ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-PDF - DS Bina Cendikia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/bootstrap-icons.css') ?>">
    <style>
        .pdf-wrapper {
            position: relative;
            width: 100%;
            padding-top: 75%;
        }
        .pdf-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
            border-radius: var(--radius-btn);
        }
        @media (max-width: 768px) {
            .pdf-wrapper { padding-top: 120%; }
        }
        @media (max-width: 576px) {
            .pdf-wrapper { padding-top: 140%; }
        }
    </style>
</head>
<body>

<?= view('layout/header_landing') ?>

<div class="main-wrapper">
    <div class="main-content">
        <?php if($detail): ?>
        <?php $filePath = '/uploads/pdf/file/' . ($detail['file_pdf'] ?? ''); ?>
        
        <section class="py-5 mt-4">
            <div class="container">
                <a href="<?= base_url('pdf') ?>" class="btn-glass mb-4" style="text-decoration:none;"><i class="bi bi-arrow-left"></i> Kembali</a>
                
                <div class="glass-panel p-4 mb-4">
                    <h3 class="fw-bold mb-2"><?= esc($detail['judul'] ?? '') ?></h3>
                    <p class="text-indigo mb-3"><i class="bi bi-tag-fill me-2"></i><?= esc($detail['nama_kategori'] ?? '') ?></p>
                    <p class="text-muted lh-lg"><?= nl2br(esc($detail['deskripsi'] ?? '')) ?></p>
                    <a href="<?= $filePath ?>" class="btn-primary-glow btn px-4 py-2 mt-3 rounded-pill" download><i class="bi bi-download me-2"></i>Download PDF</a>
                </div>

                <div class="glass-panel p-2">
                    <div class="pdf-wrapper">
                        <iframe src="<?= $filePath ?>"></iframe>
                    </div>
                </div>
            </div>
        </section>

        <?php else: ?>

        <section class="py-5 mt-4">
            <div class="container">
                <div class="glass-panel text-center p-5 mb-5 position-relative overflow-hidden">
                    <div class="position-relative z-1">
                        <h2 class="fw-bold mb-3">📄 E-PDF Perpustakaan</h2>
                        <p class="text-muted mb-4">Cari dan baca dokumen PDF dengan mudah</p>
                        
                        <div class="row justify-content-center">
                            <div class="col-md-7 col-lg-6 mb-2">
                                <input type="text" id="search" class="glass-input" placeholder="Cari judul PDF...">
                            </div>
                            <div class="col-md-5 col-lg-4 mb-2">
                                <select id="kategori" class="glass-input text-light">
                                    <option value="" style="color:#000;">Semua Kategori</option>
                                    <?php foreach (($kategori ?? []) as $k): ?>
                                    <option value="<?= esc($k['id']) ?>" style="color:#000;">
                                        <?= esc($k['nama_kategori']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 bg-indigo opacity-25" style="filter: blur(80px); z-index: 0; border-radius: 50%;"></div>
                </div>

                <div id="loading" class="text-center my-5" style="display:none;">
                    <div class="spinner-border text-indigo" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>

                <div class="row g-4" id="hasilPdf"></div>
                <div id="pagination" class="text-center mt-5 mb-5 d-flex justify-content-center gap-2"></div>
            </div>
        </section>

        <script>
        function loadPdf(page=1){
            let search = document.getElementById("search").value;
            let kategori = document.getElementById("kategori").value;

            document.getElementById("loading").style.display="block";
            document.getElementById("hasilPdf").style.opacity="0.5";

            fetch(`<?= base_url('api/pdf') ?>?page=${page}&search=${search}&kategori=${kategori}`)
            .then(res=>res.json())
            .then(data=>{
                document.getElementById("hasilPdf").innerHTML=data.html;
                document.getElementById("pagination").innerHTML=data.pagination;
                document.getElementById("loading").style.display="none";
                document.getElementById("hasilPdf").style.opacity="1";
            });
        }

        document.getElementById("search").addEventListener("keyup",()=>loadPdf(1));
        document.getElementById("kategori").addEventListener("change",()=>loadPdf(1));

        loadPdf();
        </script>

        <?php endif; ?>
    </div>
    
    <?= view('layout/footer_landing') ?>
</div>

<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
