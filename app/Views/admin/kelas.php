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
            <h3 class="m-0"><i class="bi bi-building me-2"></i> Manajemen Kelas</h3>
            <p>Kelola daftar kelas dan wali kelas.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalKelas">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kelas
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Kelas</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Tingkat</th>
                                <th class="border-0">Nama Kelas</th>
                                <th class="border-0">Wali Kelas</th>
                                <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php $no=1; foreach($kelas as $k): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td><span class="badge bg-secondary"><?= esc($k['tingkat'] ?? '-') ?></span></td>
                                <td class="fw-bold text-dark"><?= esc($k['nama_kelas']) ?></td>
                                <td><span class="badge bg-info"><?= esc($k['nama_program'] ?? '-') ?></span></td>
                                <td class="text-muted"><i class="bi bi-person me-1"></i> <?= esc($k['nama_wali'] ?? 'Belum Diatur') ?></td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" onclick="editKelas(<?= htmlspecialchars(json_encode($k), ENT_QUOTES, 'UTF-8') ?>)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('admin/kelas/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus kelas ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($kelas)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data kelas.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalKelas" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('admin/kelas/save') ?>" method="post">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-building me-2 text-primary"></i> Form Kelas</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="id" id="kelas_id">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Tingkat (Opsional, ex: X, XI)</label>
                  <input type="text" name="tingkat" id="kelas_tingkat" class="form-control rounded-3 py-2">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Nama Kelas</label>
                  <input type="text" name="nama_kelas" id="kelas_nama" class="form-control rounded-3 py-2" required placeholder="Contoh: X IPA 1">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Program Keahlian</label>
                  <select name="id_program" id="kelas_program" class="form-select rounded-3 py-2">
                      <option value="">-- Pilih Program --</option>
                      <?php foreach($program as $p): ?>
                      <option value="<?= $p['id'] ?>"><?= esc($p['nama_program']) ?></option>
                      <?php endforeach; ?>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Wali Kelas</label>
                  <select name="id_wali_kelas" id="kelas_wali" class="form-select rounded-3 py-2">
                      <option value="">-- Belum Diatur --</option>
                      <?php foreach($guru as $g): ?>
                      <option value="<?= $g['id'] ?>"><?= esc($g['nama']) ?></option>
                      <?php endforeach; ?>
                  </select>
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
function editKelas(data) {
    document.getElementById('kelas_id').value = data.id;
    document.getElementById('kelas_tingkat').value = data.tingkat;
    document.getElementById('kelas_nama').value = data.nama_kelas;
    document.getElementById('kelas_program').value = data.id_program;
    document.getElementById('kelas_wali').value = data.id_wali_kelas;
    new bootstrap.Modal(document.getElementById('modalKelas')).show();
}
</script>
<?= view('layout/footer') ?>


