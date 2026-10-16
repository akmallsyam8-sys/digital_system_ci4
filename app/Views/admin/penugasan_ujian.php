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
            <h3 class="m-0"><i class="bi bi-person-lines-fill me-2"></i> Penugasan Ujian Khusus</h3>
            <p>Tugaskan guru untuk mengisi nilai ujian pada mapel non tatap muka.</p>
            <?php if(isset($tahun_aktif) && $tahun_aktif): ?>
                <span class="badge bg-white text-success rounded-pill px-3 py-1 mt-2 shadow-sm fw-semibold"><i class="bi bi-check-circle me-1"></i> Tahun Aktif: <?= esc($tahun_aktif['nama_tahun']) ?> (<?= esc($tahun_aktif['semester']) ?>)</span>
            <?php else: ?>
                <span class="badge bg-danger rounded-pill px-3 py-1 mt-2 shadow-sm"><i class="bi bi-exclamation-triangle me-1"></i> Belum ada Tahun Ajaran Aktif!</span>
            <?php endif; ?>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalPenugasan">
                <i class="bi bi-plus-circle me-1"></i> Tambah Tugas
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 glass-panel">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Penugasan Ujian</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2">No</th>
                                <th class="border-0">Guru Penguji</th>
                                <th class="border-0">Mata Pelajaran</th>
                                <th class="border-0">Kelas</th>
                                <th width="100" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php $no = 1; foreach($penugasan as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-primary"><i class="bi bi-person-video3 me-1"></i> <?= esc($p['nama_guru']) ?></div>
                                </td>
                                <td class="fw-bold text-dark"><?= esc($p['nama_mapel']) ?></td>
                                <td><span class="badge bg-secondary"><?= esc($p['nama_kelas']) ?></span></td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-primary" onclick="editPenugasan(<?= htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8') ?>)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('admin/penugasanujian/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus penugasan ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($penugasan)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada penugasan ujian khusus.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPenugasan" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('admin/penugasanujian/save') ?>" method="post">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-clipboard-plus text-primary me-2"></i> Form Penugasan Ujian</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="id" id="p_id">
              
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Guru Penguji <span class="text-danger">*</span></label>
                  <select name="id_guru" id="p_guru" class="form-select rounded-3 py-2" required>
                      <option value="">-- Pilih Guru --</option>
                      <?php foreach($guru as $g): ?><option value="<?= $g['id'] ?>"><?= esc($g['nama']) ?></option><?php endforeach; ?>
                  </select>
              </div>

              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Mata Pelajaran <span class="text-danger">*</span></label>
                  <select name="id_mapel" id="p_mapel" class="form-select rounded-3 py-2" required>
                      <option value="">-- Pilih Mata Pelajaran --</option>
                      <?php foreach($mapel as $m): ?><option value="<?= $m['id'] ?>"><?= esc($m['nama_mapel']) ?></option><?php endforeach; ?>
                  </select>
              </div>

              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Kelas <span class="text-danger">*</span></label>
                  <select name="id_kelas" id="p_kelas" class="form-select rounded-3 py-2" required>
                      <option value="">-- Pilih Kelas --</option>
                      <?php foreach($kelas as $k): ?><option value="<?= $k['id'] ?>"><?= esc($k['nama_kelas']) ?></option><?php endforeach; ?>
                  </select>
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
function editPenugasan(data) {
    document.getElementById('p_id').value = data.id;
    document.getElementById('p_guru').value = data.id_guru;
    document.getElementById('p_mapel').value = data.id_mapel;
    document.getElementById('p_kelas').value = data.id_kelas;
    var modal = new bootstrap.Modal(document.getElementById('modalPenugasan'));
    modal.show();
}
</script>

<?= view('layout/footer') ?>


