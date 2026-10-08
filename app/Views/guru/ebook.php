<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="fw-bold">Manajemen E-Book</h4>

        <button class="btn btn-primary btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalEbook"
            onclick="modeTambah()">
            + E-Book
        </button>
    </div>

    <!-- FILTER -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text"
                   id="searchEbook"
                   class="form-control"
                   placeholder="Cari judul...">
        </div>

        <div class="col-md-3">
            <select id="filterKategori"
                    class="form-control">
                <option value="">-- Semua Kategori --</option>
                <?php foreach (($kategori ?? []) as $k): ?>
                <option value="<?= esc($k['id']) ?>">
                    <?= esc($k['nama_kategori']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <input type="number"
                   id="filterTahun"
                   class="form-control"
                   placeholder="Tahun">
        </div>

        <div class="col-md-2">
            <button class="btn btn-danger w-100"
                    onclick="resetFilter()">Reset</button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataEbook"></tbody>
            </table>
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

