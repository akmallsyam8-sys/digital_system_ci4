<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="fw-bold">Manajemen PDF</h4>

        <button class="btn btn-primary btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalPdf"
            onclick="modeTambah()">
            + PDF
        </button>
    </div>

    <!-- FILTER -->
    <div class="row mb-3">
        <div class="col-md-5">
            <input type="text"
                   id="searchPdf"
                   class="form-control"
                   placeholder="Cari judul...">
        </div>

        <div class="col-md-5">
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
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Ukuran</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataPdf"></tbody>
            </table>
        </div>
    </div>

</div>

<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalPdf">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST"
            action="<?= base_url('guru/pdf/action') ?>"
            enctype="multipart/form-data">

        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Tambah PDF</h5>
          <button type="button"
                  class="btn-close"
                  data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <input type="hidden" name="aksi" id="aksi">
          <input type="hidden" name="id" id="pdfId">

          <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul"
                   id="judul"
                   class="form-control" required>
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
    document.getElementById("modalTitle").innerText="Tambah PDF";
    document.getElementById("aksi").value="tambah";
    document.getElementById("pdfId").value="";
    document.getElementById("judul").value="";
    document.getElementById("kategori_id").value="";
}

function modeEdit(id,judulVal,kategoriVal){
    document.getElementById("modalTitle").innerText="Edit PDF";
    document.getElementById("aksi").value="edit";
    document.getElementById("pdfId").value=id;
    document.getElementById("judul").value=judulVal;
    document.getElementById("kategori_id").value=kategoriVal;
}

function loadPdf(){
    let keyword  = searchPdf.value;
    let kategori = filterKategori.value;

    fetch("<?= base_url('guru/pdf/ajax') ?>?keyword="+keyword+
          "&kategori="+kategori)
    .then(res=>res.text())
    .then(data=>{
        dataPdf.innerHTML = data;
    });
}

function resetFilter(){
    searchPdf.value="";
    filterKategori.value="";
    loadPdf();
}

searchPdf.addEventListener("keyup",loadPdf);
filterKategori.addEventListener("change",loadPdf);

loadPdf();

</script>

<?= view('layout/footer') ?>

