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
            <h3 class="m-0"><i class="bi bi-tags me-2"></i> Bidang Ilmu</h3>
            <p>Kelola rumpun/bidang ilmu mata pelajaran.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalBidang">
                <i class="bi bi-plus-circle me-1"></i> Tambah Bidang Ilmu
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Bidang Ilmu</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Nama Bidang Ilmu</th>
                                <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php $no=1; foreach($bidang as $b): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= esc($b['nama_bidang']) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" onclick="editBidang(<?= htmlspecialchars(json_encode($b), ENT_QUOTES, 'UTF-8') ?>)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('admin/bidangilmu/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus bidang ilmu ini? Mata pelajaran yang terkait akan kehilangan relasi.')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($bidang)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data bidang ilmu.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBidang" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('admin/bidangilmu/save') ?>" method="post">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-tags text-primary me-2"></i> Form Bidang Ilmu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="id" id="b_id">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Nama Bidang Ilmu</label>
                  <input type="text" name="nama_bidang" id="b_nama" class="form-control rounded-3 py-2" required placeholder="Contoh: Dirosah Islamiyah, Muatan Nasional">
              </div>
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Data</button>
          </div>
      </form>
    </div>
  </div>
</div>
<script>
function editBidang(data) {
    document.getElementById('b_id').value = data.id;
    document.getElementById('b_nama').value = data.nama_bidang;
    new bootstrap.Modal(document.getElementById('modalBidang')).show();
}

document.getElementById('modalBidang').addEventListener('hidden.bs.modal', function () {
    document.getElementById('b_id').value = '';
    document.getElementById('b_nama').value = '';
});
</script>
<?= view('layout/footer') ?>


