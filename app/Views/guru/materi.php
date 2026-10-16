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
            <h3 class="m-0"><i class="bi bi-file-earmark-text me-2"></i> Materi Pembelajaran</h3>
            <p>Kelola dan unggah modul/materi pembelajaran untuk siswa.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalMateri">
                <i class="bi bi-cloud-upload me-1"></i> Upload Materi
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
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Materi</h5>
            </div>
            <div class="card-body px-3 px-md-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="120" class="border-0 rounded-start-2">Tgl Upload</th>
                                <th class="border-0">Mata Pelajaran</th>
                                <th class="border-0">Kelas</th>
                                <th class="border-0">Judul Materi</th>
                                <th width="100" class="border-0 text-center">Lampiran</th>
                                <th width="100" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php foreach($materi as $m): ?>
                            <tr>
                                <td class="text-muted small"><i class="bi bi-calendar me-1"></i><?= date('d M Y', strtotime($m['tanggal_dibuat'])) ?></td>
                                <td><span class="fw-bold text-dark"><?= esc($m['nama_mapel']) ?></span></td>
                                <td><span class="badge bg-secondary"><?= esc($m['nama_kelas']) ?></span></td>
                                <td><?= esc($m['judul']) ?></td>
                                <td class="text-center">
                                    <?php if($m['file_lampiran']): ?>
                                    <a href="<?= base_url('uploads/materi/'.$m['file_lampiran']) ?>" target="_blank" class="btn btn-outline-info btn-sm rounded-pill px-3">
                                        <i class="bi bi-download"></i> Unduh
                                    </a>
                                    <?php else: ?>
                                    <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <form action="<?= base_url('guru/materi/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus materi ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($materi)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada materi yang diupload.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMateri" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('guru/materi/save') ?>" method="post" enctype="multipart/form-data">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-cloud-upload me-2 text-primary"></i> Upload Materi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Pilih Jadwal/Kelas</label>
                  <select name="id_jadwal" class="form-select rounded-3 py-2" required>
                      <option value="">-- Pilih Jadwal --</option>
                      <?php foreach($jadwal as $j): ?>
                      <option value="<?= $j['id'] ?>"><?= esc($j['nama_mapel']) ?> - <?= esc($j['nama_kelas']) ?></option>
                      <?php endforeach; ?>
                  </select>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Judul Materi</label>
                  <input type="text" name="judul" class="form-control rounded-3 py-2" required placeholder="Judul materi...">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Deskripsi Singkat</label>
                  <textarea name="deskripsi" class="form-control rounded-3" rows="3" placeholder="Opsional..."></textarea>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">File (PDF/DOC/PPT)</label>
                  <input type="file" name="file_lampiran" class="form-control rounded-3 py-2">
              </div>
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Upload Materi</button>
          </div>
      </form>
    </div>
  </div>
</div>
<?= view('layout/footer') ?>


