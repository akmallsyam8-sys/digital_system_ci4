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
            <h3 class="m-0"><i class="bi bi-tags me-2"></i> Master Ujian Khusus</h3>
            <p>Kelola master ujian lisan, praktek, dan lainnya.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalMaster">
                <i class="bi bi-plus-circle me-1"></i> Tambah Ujian
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Ujian Khusus</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">No</th>
                                <th>Nama Ujian</th>
                                <th>Nama Arab</th>
                                <th>Kategori</th>
                                <th width="80" class="text-center">KKM</th>
                                <th width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($ujian as $u): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= esc($u['nama_ujian']) ?></td>
                                <td class="text-dark fs-5" dir="rtl"><?= esc($u['nama_ujian_arab']) ?></td>
                                <td><span class="badge bg-secondary"><?= esc($u['kategori_ujian']) ?></span></td>
                                <td class="text-center fw-bold text-success"><?= esc($u['kkm']) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" onclick="editData(<?= htmlspecialchars(json_encode($u), ENT_QUOTES, 'UTF-8') ?>)">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('admin/ujian_khusus/delete_master') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus ujian ini?')">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMaster" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('admin/ujian_khusus/save_master') ?>" method="post">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-tags text-primary me-2"></i> Form Master Ujian</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="id" id="m_id">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Nama Ujian (Indonesia)</label>
                  <input type="text" name="nama_ujian" id="m_nama" class="form-control rounded-3 py-2" required placeholder="Contoh: Praktek Ibadah">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Nama Ujian (Arab) - Opsional</label>
                  <input type="text" name="nama_ujian_arab" id="m_nama_arab" class="form-control rounded-3 py-2" dir="rtl">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Kategori Ujian</label>
                  <select name="kategori_ujian" id="m_kategori" class="form-select rounded-3 py-2">
                      <option value="Lisan">Lisan</option>
                      <option value="Praktek">Praktek</option>
                      <option value="Lainnya">Lainnya</option>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">KKM (Kriteria Ketuntasan Minimal)</label>
                  <input type="number" name="kkm" id="m_kkm" class="form-control rounded-3 py-2" required value="75" min="0" max="100">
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
function editData(data) {
    document.getElementById('m_id').value = data.id;
    document.getElementById('m_nama').value = data.nama_ujian;
    document.getElementById('m_nama_arab').value = data.nama_ujian_arab || '';
    document.getElementById('m_kategori').value = data.kategori_ujian;
    document.getElementById('m_kkm').value = data.kkm;
    new bootstrap.Modal(document.getElementById('modalMaster')).show();
}
document.getElementById('modalMaster').addEventListener('hidden.bs.modal', function () {
    document.getElementById('m_id').value = '';
    document.getElementById('m_nama').value = '';
    document.getElementById('m_nama_arab').value = '';
    document.getElementById('m_kategori').value = 'Lisan';
    document.getElementById('m_kkm').value = '75';
});
</script>
<?= view('layout/footer') ?>


