<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-book-half me-2"></i> Manajemen E-Book</h3>
            <p>Kelola koleksi e-book, kategori pustaka, dan file dokumen digital.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold"
                data-bs-toggle="modal"
                data-bs-target="#modalEbook"
                onclick="modeTambah()">
                <i class="bi bi-plus-circle me-1"></i> Tambah E-Book
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FILTER -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="row g-2 g-md-3">
                    <div class="col-12 col-md-4">
                        <input type="text"
                               id="searchEbook"
                               class="form-control rounded-pill"
                               placeholder="Cari judul...">
                    </div>

                    <div class="col-6 col-md-3">
                        <select id="filterKategori"
                                class="form-select rounded-pill">
                            <option value="">-- Semua Kategori --</option>
                            <?php foreach (($kategori ?? []) as $k): ?>
                            <option value="<?= esc($k['id']) ?>">
                                <?= esc($k['nama_kategori']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-6 col-md-3">
                        <input type="number"
                               id="filterTahun"
                               class="form-control rounded-pill"
                               placeholder="Tahun">
                    </div>

                    <div class="col-12 col-md-2">
                        <button class="btn btn-outline-secondary rounded-pill w-100 fw-semibold"
                                onclick="resetFilter()"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4 table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start-2">Cover</th>
                            <th class="border-0">Judul</th>
                            <th class="border-0">Penulis</th>
                            <th class="border-0">Tahun</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0">Ukuran</th>
                            <th width="140" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="dataEbook"></tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalEbook">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST"
            action="<?= base_url('guru/ebook/action') ?>"
            enctype="multipart/form-data">

        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Tambah E-Book</h5>
          <button type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <input type="hidden" name="aksi" id="aksi">
          <input type="hidden" name="id" id="ebookId">

          <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul"
                   id="judul"
                   class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Penulis</label>
            <input type="text" name="penulis"
                   id="penulis"
                   class="form-control">
          </div>

          <div class="mb-3">
            <label>Tahun</label>
            <input type="number" name="tahun"
                   id="tahun"
                   class="form-control">
          </div>

          <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id"
                    id="kategori_id"
                    class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach (($kategori ?? []) as $k): ?>
                <option value="<?= esc($k['id']) ?>">
                    <?= esc($k['nama_kategori']) ?>
                </option>
                <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label>Cover (JPG/PNG)</label>
            <input type="file" name="cover"
                   class="form-control">
          </div>

          <div class="mb-3">
            <label>File PDF</label>
            <input type="file" name="file_pdf"
                   class="form-control">
          </div>

        </div>

        <div class="modal-footer">
          <button type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary">Simpan</button>
        </div>

      </form>

    </div>
  </div>
</div>

<script>

function modeTambah(){
    modalTitle.innerText="Tambah E-Book";
    aksi.value="tambah";
    ebookId.value="";
    judul.value="";
    penulis.value="";
    tahun.value="";
    kategori_id.value="";
}

function modeEdit(id,judulVal,penulisVal,tahunVal,kategoriVal){
    modalTitle.innerText="Edit E-Book";
    aksi.value="edit";
    ebookId.value=id;
    judul.value=judulVal;
    penulis.value=penulisVal;
    tahun.value=tahunVal;
    kategori_id.value=kategoriVal;
}

/* AJAX LOAD */
function loadEbook(){
    let keyword  = searchEbook.value;
    let kategori = filterKategori.value;
    let tahunVal = filterTahun.value;

    fetch("<?= base_url('guru/ebook/ajax') ?>?keyword="+keyword+
          "&kategori="+kategori+
          "&tahun="+tahunVal)
    .then(res=>res.text())
    .then(data=>{
        dataEbook.innerHTML = data;
    });
}

function resetFilter(){
    searchEbook.value="";
    filterKategori.value="";
    filterTahun.value="";
    loadEbook();
}

searchEbook.addEventListener("keyup",loadEbook);
filterKategori.addEventListener("change",loadEbook);
filterTahun.addEventListener("keyup",loadEbook);

loadEbook();

</script>

<?= view('layout/footer') ?>

