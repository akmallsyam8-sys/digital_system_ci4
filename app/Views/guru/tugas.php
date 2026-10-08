<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-pencil-square text-primary me-2"></i> Tugas Siswa</h3>
            <p class="text-muted mb-0">Kelola pemberian tugas untuk kelas.</p>
        </div>
        <div>
            <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTugas">
                <i class="bi bi-plus-circle me-1"></i> Buat Tugas
            </button>
        </div>
    </div>

    <div class="px-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 glass-panel">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Tugas</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="120" class="border-0 rounded-start-2">Deadline</th>
                                <th class="border-0">Mata Pelajaran</th>
                                <th class="border-0">Kelas</th>
                                <th class="border-0">Judul Tugas</th>
                                <th width="100" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php foreach($tugas as $t): ?>
                            <tr>
                                <td>
                                    <?php $isPast = strtotime($t['deadline']) < time(); ?>
                                    <span class="badge <?= $isPast ? 'bg-danger' : 'bg-warning text-dark' ?>"><i class="bi bi-clock me-1"></i> <?= date('d M H:i', strtotime($t['deadline'])) ?></span>
                                </td>
                                <td><span class="fw-bold text-dark"><?= esc($t['nama_mapel']) ?></span></td>
                                <td><span class="badge bg-secondary"><?= esc($t['nama_kelas']) ?></span></td>
                                <td><?= esc($t['judul']) ?></td>
                                <td class="text-center">
                                    <form action="<?= base_url('guru/tugas/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus tugas ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($tugas)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada tugas yang dibuat.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTugas" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('guru/tugas/save') ?>" method="post" enctype="multipart/form-data">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2 text-primary"></i> Buat Tugas Baru</h5>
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
                  <label class="form-label text-muted small fw-bold">Judul Tugas</label>
                  <input type="text" name="judul" class="form-control rounded-3 py-2" required placeholder="Judul tugas...">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Deskripsi Tugas</label>
                  <textarea name="deskripsi" class="form-control rounded-3" rows="3" placeholder="Instruksi tugas..."></textarea>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">File Lampiran</label>
                  <input type="file" name="file_lampiran" class="form-control rounded-3 py-2">
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Tenggat Waktu (Deadline)</label>
                  <input type="datetime-local" name="deadline" class="form-control rounded-3 py-2" required>
              </div>
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Tugas</button>
          </div>
      </form>
    </div>
  </div>
</div>
<?= view('layout/footer') ?>


