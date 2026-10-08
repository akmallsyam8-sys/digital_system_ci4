<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku - DS Bina Cendikia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/bootstrap-icons.css') ?>">
</head>

<body>
<?= view('layout/header_landing') ?>

<div class="main-wrapper">
    <div class="main-content">
        <section class="py-5 mt-4">
            <div class="container">
                <div class="glass-panel text-center p-5 mb-5 position-relative overflow-hidden">
                    <div class="position-relative z-1">
                        <h2 class="fw-bold mb-3">📚 Daftar Buku</h2>
                        <p class="text-muted mb-4">Temukan buku favoritmu dengan cepat</p>
                        
                        <div class="row justify-content-center">
                            <div class="col-md-4 mb-2">
                                <input type="text" id="search" class="glass-input" placeholder="Cari judul buku...">
                            </div>
                            <div class="col-md-3 mb-2">
                                <select id="kategori" class="glass-input text-light">
                                    <option value="" style="color: #000;">Semua Kategori</option>
                                    <?php foreach ($kategori as $k): ?>
                                    <option value="<?= esc($k['id']) ?>" style="color: #000;">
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

                <div class="row g-4" id="hasilBuku"></div>

                <div id="pagination" class="text-center mt-5 mb-5 d-flex justify-content-center gap-2"></div>
            </div>
        </section>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="modalDetail" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content glass-panel border-0 shadow-lg" id="detailContent"></div>
      </div>
    </div>

    <?= view('layout/footer_landing') ?>
</div>

<script>
function loadBuku(page = 1) {
    let search = document.getElementById("search").value;
    let kategori = document.getElementById("kategori").value;

    document.getElementById("loading").style.display = "block";
    document.getElementById("hasilBuku").style.opacity = "0.5";

    fetch(`<?= base_url('api/buku') ?>?page=${page}&search=${search}&kategori=${kategori}`)
    .then(response => response.json())
    .then(data => {
        document.getElementById("hasilBuku").innerHTML = data.html;
        document.getElementById("pagination").innerHTML = data.pagination;
        document.getElementById("loading").style.display = "none";
        document.getElementById("hasilBuku").style.opacity = "1";
    })
    .catch(error => {
        console.error("Error:", error);
        document.getElementById("loading").style.display = "none";
        document.getElementById("hasilBuku").style.opacity = "1";
    });
}

function showDetail(id) {
    fetch("<?= base_url('api/buku/detail') ?>?id=" + id)
    .then(response => response.text())
    .then(data => {
        // Simple override to ensure modal background is dark
        const modifiedData = data.replace(/class="modal-body"/g, 'class="modal-body text-light" style="background: rgba(7,11,20,0.95); border-radius: 0 0 var(--radius-card) var(--radius-card);"').replace(/class="modal-header"/g, 'class="modal-header border-bottom border-light border-opacity-10" style="background: rgba(7,11,20,0.95); border-radius: var(--radius-card) var(--radius-card) 0 0;"');
        document.getElementById("detailContent").innerHTML = modifiedData;
        new bootstrap.Modal(document.getElementById('modalDetail')).show();
    });
}

document.getElementById("search").addEventListener("keyup", () => loadBuku(1));
document.getElementById("kategori").addEventListener("change", () => loadBuku(1));

loadBuku();
</script>

<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
