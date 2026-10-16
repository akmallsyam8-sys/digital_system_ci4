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
            <h3 class="m-0"><i class="bi bi-calendar-event me-2"></i> Plotting Ujian Khusus</h3>
            <p>Atur jadwal ujian untuk setiap kelas dan pengujinya.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalJadwal">
                <i class="bi bi-plus-circle me-1"></i> Plotting Ujian
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Jadwal Ujian Khusus (TA <?= $tahun_aktif ? $tahun_aktif['nama_tahun'] : '-' ?>)</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">No</th>
                                <th>Kelas</th>
                                <th>Nama Ujian</th>
                                <th>Guru Penguji</th>
                                <th width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($jadwal as $j): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td><span class="badge bg-primary px-3 py-2"><?= esc($j['nama_kelas']) ?></span></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($j['nama_ujian']) ?></div>
                                    <small class="text-muted"><?= esc($j['kategori_ujian']) ?></small>
                                </td>
                                <td><?= esc($j['nama_guru']) ?></td>
                                <td class="text-center">
                                    <form action="<?= base_url('admin/ujian_khusus/delete_jadwal') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id_kelas" value="<?= $j['id_kelas'] ?>">
                                        <input type="hidden" name="id_ujian" value="<?= $j['id_ujian'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus plotting ujian ini? Semua penguji yang ditugaskan akan dihapus.')">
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

<div class="modal fade" id="modalJadwal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('admin/ujian_khusus/save_jadwal') ?>" method="post">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-calendar-plus text-primary me-2"></i> Tambah Plotting</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Kelas</label>
                  <select name="id_kelas" class="form-select rounded-3 py-2" required>
                      <option value="">-- Pilih Kelas --</option>
                      <?php foreach($kelas as $k): ?>
                      <option value="<?= $k['id'] ?>"><?= esc($k['nama_kelas']) ?></option>
                      <?php endforeach; ?>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Ujian Khusus</label>
                  <select name="id_ujian" class="form-select rounded-3 py-2" required>
                      <option value="">-- Pilih Ujian --</option>
                      <?php foreach($ujian as $u): ?>
                      <option value="<?= $u['id'] ?>"><?= esc($u['nama_ujian']) ?> (<?= esc($u['kategori_ujian']) ?>)</option>
                      <?php endforeach; ?>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Guru Penguji (Bisa pilih lebih dari satu)</label>
                  <div class="border rounded-3 p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                      <?php foreach($guru as $g): ?>
                      <div class="form-check">
                          <input class="form-check-input" type="checkbox" name="id_guru[]" value="<?= $g['id'] ?>" id="guru_<?= $g['id'] ?>">
                          <label class="form-check-label" for="guru_<?= $g['id'] ?>">
                              <?= esc($g['nama']) ?>
                          </label>
                      </div>
                      <?php endforeach; ?>
                  </div>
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

<?= view('layout/footer') ?>


