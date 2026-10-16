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
            <h3 class="m-0"><i class="bi bi-calendar3 me-2"></i> Tahun Ajaran</h3>
            <p>Kelola tahun ajaran dan semester aktif.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTahun">
                <i class="bi bi-plus-circle me-1"></i> Tambah Tahun Ajaran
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
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Tahun Ajaran</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Tahun Ajaran</th>
                                <th class="border-0">Semester</th>
                                <th class="border-0 text-center">Periode Mulai</th>
                                <th class="border-0 text-center">Periode Selesai</th>
                                <th class="border-0 text-center">Status</th>
                                <th width="200" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php $no=1; foreach($tahun as $t): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="fw-bold text-dark"><?= esc($t['nama_tahun']) ?></td>
                                <td><?= esc($t['semester']) ?></td>
                                <td class="text-center"><?= $t['tanggal_mulai'] ? date('d/m/Y', strtotime($t['tanggal_mulai'])) : '-' ?></td>
                                <td class="text-center"><?= $t['tanggal_selesai'] ? date('d/m/Y', strtotime($t['tanggal_selesai'])) : '-' ?></td>
                                <td class="text-center">
                                    <?php if($t['is_active']): ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if(!$t['is_active']): ?>
                                    <form action="<?= base_url('admin/tahunajaran/set_active') ?>" method="post" class="d-inline" id="form-active-<?= $t['id'] ?>">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <button type="button" class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-success" title="Set Aktif" onclick="activateTahun(<?= $t['id'] ?>)">
                                            <i class="bi bi-power"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <button class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-primary" onclick='editTahun(<?= json_encode($t) ?>)' title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('admin/tahunajaran/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus tahun ajaran ini?')" title="Hapus" <?= $t['is_active'] ? 'disabled' : '' ?>>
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

<!-- Modal -->
<div class="modal fade" id="modalTahun" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('admin/tahunajaran/save') ?>" method="post">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-calendar3 me-2 text-primary"></i> Form Tahun Ajaran</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="id" id="t_id">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Nama Tahun Ajaran</label>
                  <input type="text" name="nama_tahun" id="t_nama" class="form-control rounded-3 py-2" required placeholder="Contoh: 2026/2027">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Semester</label>
                  <select name="semester" id="t_semester" class="form-select rounded-3 py-2" required>
                      <option value="Ganjil">Ganjil</option>
                      <option value="Genap">Genap</option>
                  </select>
              </div>
              <div class="row">
                  <div class="col-md-6 mb-3">
                      <label class="form-label text-muted small fw-bold">Tanggal Mulai <small class="text-primary">(Optional)</small></label>
                      <input type="date" name="tanggal_mulai" id="t_mulai" class="form-control rounded-3 py-2">
                  </div>
                  <div class="col-md-6 mb-3">
                      <label class="form-label text-muted small fw-bold">Tanggal Selesai <small class="text-primary">(Optional)</small></label>
                      <input type="date" name="tanggal_selesai" id="t_selesai" class="form-control rounded-3 py-2">
                  </div>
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
function editTahun(data) {
    document.getElementById('t_id').value = data.id;
    document.getElementById('t_nama').value = data.nama_tahun;
    document.getElementById('t_semester').value = data.semester;
    document.getElementById('t_mulai').value = data.tanggal_mulai ? data.tanggal_mulai : '';
    document.getElementById('t_selesai').value = data.tanggal_selesai ? data.tanggal_selesai : '';
    new bootstrap.Modal(document.getElementById('modalTahun')).show();
}

function activateTahun(id) {
    Swal.fire({
        title: 'Aktifkan?',
        text: "Tahun ajaran ini akan menjadi aktif untuk semua pengguna.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Aktifkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-active-' + id).submit();
        }
    });
}

document.getElementById('modalTahun').addEventListener('hidden.bs.modal', function () {
    document.getElementById('t_id').value = '';
    document.getElementById('t_nama').value = '';
    document.getElementById('t_semester').value = 'Ganjil';
    document.getElementById('t_mulai').value = '';
    document.getElementById('t_selesai').value = '';
});
</script>
<?= view('layout/footer') ?>


