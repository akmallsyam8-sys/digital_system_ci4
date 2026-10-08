
<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
<div class="container-fluid pt-4 px-4">
    <div class="bg-white rounded p-4 shadow-sm border-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h4 class="fw-bold mb-0 text-gradient"><i class="bi bi-pencil-square me-2 text-warning"></i>Daftar Tugas</h4>
        </div>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Batas Waktu</th>
                        <th>Mata Pelajaran</th>
                        <th>Judul Tugas</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($tugas as $t): ?>
                    <tr>
                        <td>
                            <?php 
                                $deadline = strtotime($t['batas_waktu']); 
                                $now = time();
                                $is_late = $now > $deadline;
                            ?>
                            <span class="<?= $is_late ? 'text-danger' : 'text-primary' ?> fw-bold">
                                <?= date('d M Y H:i', $deadline) ?>
                            </span>
                        </td>
                        <td><?= esc($t['nama_mapel']) ?> <br><small class="text-muted"><?= esc($t['nama_guru']) ?></small></td>
                        <td>
                            <strong><?= esc($t['judul_tugas']) ?></strong><br>
                            <?php if($t['file_lampiran']): ?>
                                <a href="<?= base_url('uploads/tugas/'.$t['file_lampiran']) ?>" target="_blank" class="badge bg-secondary text-decoration-none">Lihat Soal</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($t['file_saya']): ?>
                                <span class="badge bg-success">Sudah Dikumpulkan</span>
                            <?php else: ?>
                                <span class="badge <?= $is_late ? 'bg-danger' : 'bg-warning' ?>"><?= $is_late ? 'Terlambat' : 'Belum Dikerjakan' ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($t['nilai_saya'] !== null): ?>
                                <strong class="text-success"><?= $t['nilai_saya'] ?></strong>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(!$t['file_saya']): ?>
                                <button class="btn btn-sm btn-primary" onclick='kumpulTugas(<?= $t['id'] ?>)' <?= $is_late ? 'disabled' : '' ?>>Kumpulkan</button>
                            <?php else: ?>
                                <a href="<?= base_url('uploads/jawaban/'.$t['file_saya']) ?>" class="btn btn-sm btn-outline-success" target="_blank">Lihat Jawaban</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKumpul" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= base_url('siswa/tugas/kumpul') ?>" method="post" enctype="multipart/form-data">
          <div class="modal-header"><h5 class="modal-title">Kumpulkan Tugas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
              <input type="hidden" name="id_tugas" id="tugas_id_input">
              <div class="mb-3">
                  <label>Unggah File Jawaban (PDF/DOCX/JPG)</label>
                  <input type="file" name="file_jawaban" class="form-control" required>
              </div>
          </div>
          <div class="modal-footer"><button type="submit" class="btn btn-primary">Kirim Jawaban</button></div>
      </form>
    </div>
  </div>
</div>
<script>
function kumpulTugas(id) {
    document.getElementById('tugas_id_input').value = id;
    new bootstrap.Modal(document.getElementById('modalKumpul')).show();
}
</script>
</div>
<?= view('layout/footer') ?>

