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
            <h3 class="m-0"><i class="bi bi-journal-bookmark me-2"></i> Mata Pelajaran</h3>
            <p>Kelola master data mata pelajaran.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalMapel">
                <i class="bi bi-plus-circle me-1"></i> Tambah Mapel
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Mata Pelajaran</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                <th width="150" class="border-0">Kode Mapel</th>
                                <th class="border-0">Nama Mata Pelajaran</th>
                                <th class="border-0">Nama Mapel (Arab)</th>
                                <th class="border-0">Bidang Ilmu</th>
                                <th width="100" class="border-0 text-center">KKM</th>
                                <th width="120" class="border-0 text-center">Tampil Rapor</th>
                                <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php $no=1; foreach($mapel as $m): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td><span class="badge bg-primary px-3 py-2"><?= esc($m['kode_mapel']) ?></span></td>
                                <td class="fw-bold text-dark"><?= esc($m['nama_mapel']) ?></td>
                                <td class="text-dark fs-5" dir="rtl"><?= esc($m['nama_mapel_arab']) ?></td>
                                <td class="text-muted"><?= esc($m['nama_bidang'] ?? '-') ?></td>
                                <td class="text-center"><span class="badge bg-success px-3 py-2"><?= esc($m['kkm']) ?></span></td>
                                <td class="text-center">
                                    <?php if ($m['is_tampil_rapor']): ?>
                                        <span class="badge bg-primary px-3 py-2"><i class="bi bi-check-circle"></i> Ya</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary px-3 py-2"><i class="bi bi-x-circle"></i> Tidak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" onclick="editMapel(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8') ?>)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('admin/mapel/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus mapel ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($mapel)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data mata pelajaran.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMapel" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('admin/mapel/save') ?>" method="post">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-journal text-primary me-2"></i> Form Mapel</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="id" id="m_id">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Kode Mapel</label>
                  <input type="text" name="kode_mapel" id="m_kode" class="form-control rounded-3 py-2" required placeholder="Contoh: MAT-01">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Nama Mata Pelajaran</label>
                  <input type="text" name="nama_mapel" id="m_nama" class="form-control rounded-3 py-2" required placeholder="Contoh: Matematika Lanjut">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Nama Mata Pelajaran (Arab) - Opsional</label>
                  <input type="text" name="nama_mapel_arab" id="m_nama_arab" class="form-control rounded-3 py-2" dir="rtl" placeholder="Contoh: الرياضيات">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Bidang Ilmu</label>
                  <select name="id_bidang_ilmu" id="m_bidang" class="form-select rounded-3 py-2">
                      <option value="">-- Pilih Bidang Ilmu --</option>
                      <?php foreach($bidang as $b): ?>
                          <option value="<?= $b['id'] ?>"><?= esc($b['nama_bidang']) ?></option>
                      <?php endforeach; ?>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">KKM (Kriteria Ketuntasan Minimal)</label>
                  <input type="number" name="kkm" id="m_kkm" class="form-control rounded-3 py-2" required min="0" max="100" value="75" placeholder="Contoh: 75">
              </div>
              <div class="mb-3 form-check">
                  <input type="checkbox" name="is_tampil_rapor" id="m_is_tampil" class="form-check-input" value="1" checked>
                  <label class="form-check-label text-muted small fw-bold" for="m_is_tampil">Tampilkan di Rapor & Jadikan Mapel Ujian?</label>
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
function editMapel(data) {
    document.getElementById('m_id').value = data.id;
    document.getElementById('m_kode').value = data.kode_mapel;
    document.getElementById('m_nama').value = data.nama_mapel;
    document.getElementById('m_nama_arab').value = data.nama_mapel_arab || '';
    document.getElementById('m_bidang').value = data.id_bidang_ilmu || '';
    document.getElementById('m_kkm').value = data.kkm;
    document.getElementById('m_is_tampil').checked = (data.is_tampil_rapor == 1);
    new bootstrap.Modal(document.getElementById('modalMapel')).show();
}

document.getElementById('modalMapel').addEventListener('hidden.bs.modal', function () {
    document.getElementById('m_id').value = '';
    document.getElementById('m_kode').value = '';
    document.getElementById('m_nama').value = '';
    document.getElementById('m_nama_arab').value = '';
    document.getElementById('m_bidang').value = '';
    document.getElementById('m_kkm').value = '75';
    document.getElementById('m_is_tampil').checked = true;
});
</script>
<?= view('layout/footer') ?>


