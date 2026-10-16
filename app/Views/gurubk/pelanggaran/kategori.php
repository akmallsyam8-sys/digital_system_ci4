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
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-list-stars me-2"></i> Master Kategori Pelanggaran</h3>
            <p>Kelola jenis pelanggaran dan poin bobot kedisiplinan.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalKategori">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2">No</th>
                                <th class="border-0">Nama Pelanggaran</th>
                                <th width="150" class="border-0 text-center">Poin</th>
                                <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($kategori as $k): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="fw-bold text-dark"><?= esc($k['nama_pelanggaran']) ?></span></td>
                                <td class="text-center"><span class="badge bg-danger fs-6"><?= esc($k['poin']) ?> Poin</span></td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm text-primary me-1" 
                                            onclick="editKategori(<?= $k['id'] ?>, '<?= esc($k['nama_pelanggaran']) ?>', <?= $k['poin'] ?>)" 
                                            title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('gurubk/pelanggaran/kategoriDelete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus kategori ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($kategori)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori pelanggaran.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKategori" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('gurubk/pelanggaran/kategoriSave') ?>" method="post">
          <input type="hidden" name="id" id="kategori_id">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold" id="modalTitle"><i class="bi bi-plus-circle me-2 text-primary"></i> Tambah Kategori</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Nama Pelanggaran</label>
                  <input type="text" name="nama_pelanggaran" id="nama_pelanggaran" class="form-control rounded-3 py-2" required placeholder="Contoh: Terlambat Masuk Sekolah">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Bobot Poin</label>
                  <input type="number" name="poin" id="poin" class="form-control rounded-3 py-2" required placeholder="Contoh: 5">
              </div>
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
function editKategori(id, nama, poin) {
    document.getElementById('kategori_id').value = id;
    document.getElementById('nama_pelanggaran').value = nama;
    document.getElementById('poin').value = poin;
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square me-2 text-primary"></i> Edit Kategori';
    var modal = new bootstrap.Modal(document.getElementById('modalKategori'));
    modal.show();
}
</script>

<?= view('layout/footer') ?>


