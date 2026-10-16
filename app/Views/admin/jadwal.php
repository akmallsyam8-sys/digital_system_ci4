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
            <h3 class="m-0"><i class="bi bi-calendar-range me-2"></i> Jadwal Mengajar</h3>
            <p>Atur jadwal pertemuan kelas dan mata pelajaran.</p>
            <?php if(isset($tahun_aktif) && $tahun_aktif): ?>
                <span class="badge bg-white text-success rounded-pill px-3 py-1 mt-2 shadow-sm fw-semibold"><i class="bi bi-check-circle me-1"></i> Tahun Aktif: <?= esc($tahun_aktif['nama_tahun']) ?> (<?= esc($tahun_aktif['semester']) ?>)</span>
            <?php else: ?>
                <span class="badge bg-danger rounded-pill px-3 py-1 mt-2 shadow-sm"><i class="bi bi-exclamation-triangle me-1"></i> Belum ada Tahun Ajaran Aktif!</span>
            <?php endif; ?>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalJadwal">
                <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <!-- Tab Navigasi Program -->
        <?php if(!empty($program)): ?>
        <ul class="nav nav-pills mb-3 gap-2">
            <?php foreach($program as $p): 
                $active = ($program_aktif == $p['id']) ? 'active shadow-sm' : 'bg-white text-dark shadow-sm';
            ?>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-4 <?= $active ?>" href="<?= base_url('admin/jadwal?program='.$p['id'].'&hari='.$hari_aktif) ?>">
                    <i class="bi bi-tag-fill me-1"></i> <?= esc($p['nama_program']) ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <!-- Tab Navigasi Hari -->
        <ul class="nav nav-pills mb-4 gap-2 border-top pt-3">
            <?php 
            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            foreach($days as $d): 
                $active = ($hari_aktif == $d) ? 'active shadow-sm' : 'bg-white text-dark shadow-sm';
            ?>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-4 <?= $active ?>" href="<?= base_url('admin/jadwal?program='.$program_aktif.'&hari='.$d) ?>"><?= $d ?></a>
            </li>
            <?php endforeach; ?>
        </ul>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 glass-panel">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Jadwal</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="100" class="border-0 rounded-start-2">Waktu</th>
                                <th class="border-0">Kelas</th>
                                <th class="border-0">Mata Pelajaran</th>
                                <th class="border-0">Guru Pengampu</th>
                                <th width="100" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php foreach($jadwal as $j): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-primary"><i class="bi bi-clock me-1"></i><?= substr($j['jam_mulai'],0,5) ?> - <?= substr($j['jam_selesai'],0,5) ?></div>
                                    <?php if(!empty($j['sesi_waktu'])): ?>
                                        <div class="badge bg-light text-dark border mt-1"><?= esc($j['sesi_waktu']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= esc($j['nama_kelas']) ?></span>
                                    <span class="badge bg-info ms-1"><?= esc($j['nama_program'] ?? '-') ?></span>
                                </td>
                                <td class="fw-bold text-dark"><?= esc($j['nama_mapel']) ?></td>
                                <td class="text-muted"><i class="bi bi-person-video3 me-1"></i><?= esc($j['nama_guru']) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-primary" onclick="editJadwal(<?= htmlspecialchars(json_encode($j), ENT_QUOTES, 'UTF-8') ?>)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('admin/jadwal/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $j['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus jadwal ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($jadwal)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada jadwal yang diatur.</td></tr>
                            <?php endif; ?>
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
      <form action="<?= base_url('admin/jadwal/save') ?>" method="post">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-calendar-plus text-primary me-2"></i> Form Jadwal</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="id" id="j_id">
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Guru Pengampu</label>
                  <select name="id_guru" id="j_guru" class="form-select rounded-3 py-2" required>
                      <option value="">-- Pilih Guru --</option>
                      <?php foreach($guru as $g): ?><option value="<?= $g['id'] ?>"><?= esc($g['nama']) ?></option><?php endforeach; ?>
                  </select>
              </div>

              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Mata Pelajaran <span class="text-danger">*</span></label>
                  <div class="border rounded-3 p-3 bg-light" style="max-height: 200px; overflow-y: auto;" id="j_mapel_container">
                      <?php foreach($mapel as $m): ?>
                      <div class="form-check mapel-checkbox-item mb-2">
                          <input class="form-check-input mapel-checkbox" type="checkbox" name="id_mapel[]" value="<?= $m['id'] ?>" id="mapel_<?= $m['id'] ?>" style="margin-top: 0.35rem;">
                          <label class="form-check-label w-100" for="mapel_<?= $m['id'] ?>">
                              <span class="badge bg-primary px-2 py-1" style="min-width: 60px; text-align: center; display: inline-block;"><?= esc($m['kode_mapel']) ?></span>
                              <span class="ms-1 fw-medium text-dark"><?= esc($m['nama_mapel']) ?></span>
                          </label>
                      </div>
                      <?php endforeach; ?>
                  </div>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Kelas</label>
                  <div class="border rounded-3 p-3 bg-light" style="max-height: 200px; overflow-y: auto;" id="j_kelas_container">
                      <?php foreach($kelas as $k): ?>
                          <?php if($k['id_program'] == $program_aktif): ?>
                          <div class="form-check kelas-checkbox-item">
                              <input class="form-check-input kelas-checkbox" type="checkbox" name="id_kelas[]" value="<?= $k['id'] ?>" id="kelas_<?= $k['id'] ?>">
                              <label class="form-check-label" for="kelas_<?= $k['id'] ?>">
                                  <?= esc($k['nama_kelas']) ?>
                              </label>
                          </div>
                          <?php endif; ?>
                      <?php endforeach; ?>
                  </div>
              </div>
              <div class="row g-3 mb-3">
                  <div class="col-md-3">
                      <label class="form-label text-muted small fw-bold">Hari</label>
                      <input type="hidden" name="hari" id="j_hari_hidden" value="<?= esc($hari_aktif) ?>">
                      <select id="j_hari" class="form-select rounded-3 py-2 bg-light" disabled>
                          <option value="Senin" <?= $hari_aktif=='Senin'?'selected':'' ?>>Senin</option>
                          <option value="Selasa" <?= $hari_aktif=='Selasa'?'selected':'' ?>>Selasa</option>
                          <option value="Rabu" <?= $hari_aktif=='Rabu'?'selected':'' ?>>Rabu</option>
                          <option value="Kamis" <?= $hari_aktif=='Kamis'?'selected':'' ?>>Kamis</option>
                          <option value="Jumat" <?= $hari_aktif=='Jumat'?'selected':'' ?>>Jumat</option>
                          <option value="Sabtu" <?= $hari_aktif=='Sabtu'?'selected':'' ?>>Sabtu</option>
                          <option value="Minggu" <?= $hari_aktif=='Minggu'?'selected':'' ?>>Minggu</option>
                      </select>
                  </div>
                  <div class="col-md-3">
                      <label class="form-label text-muted small fw-bold">Sesi Waktu</label>
                      <input type="text" name="sesi_waktu" id="j_sesi_waktu" class="form-select rounded-3 py-2" list="sesiList" placeholder="Misal: Ba'da Maghrib" required>
                      <datalist id="sesiList">
                          <option value="Ba'da Subuh">
                          <option value="Dhuha">
                          <option value="Ba'da Dzuhur">
                          <option value="Ba'da Ashar">
                          <option value="Ba'da Maghrib">
                          <option value="Ba'da Isya">
                      </datalist>
                  </div>
                  <div class="col-md-3">
                      <label class="form-label text-muted small fw-bold">Jam Mulai</label>
                      <input type="time" name="jam_mulai" id="j_mulai" class="form-control rounded-3 py-2" required>
                  </div>
                  <div class="col-md-3">
                      <label class="form-label text-muted small fw-bold">Jam Selesai</label>
                      <input type="time" name="jam_selesai" id="j_selesai" class="form-control rounded-3 py-2" required>
                  </div>
              </div>
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Jadwal</button>
          </div>
      </form>
    </div>
  </div>
</div>
<script>
function editJadwal(data) {
    document.getElementById('j_id').value = data.id;
    document.getElementById('j_guru').value = data.id_guru;
    let mapelCheckboxes = document.querySelectorAll('.mapel-checkbox');
    let mapelIds = data.id_mapel ? data.id_mapel.toString().split(',') : [];
    mapelCheckboxes.forEach(cb => {
        if (mapelIds.includes(cb.value)) {
            cb.checked = true;
        } else {
            cb.checked = false;
        }
    });

    let kelasCheckboxes = document.querySelectorAll('.kelas-checkbox');
    let kelasIds = data.id_kelas ? data.id_kelas.toString().split(',') : [];
    kelasCheckboxes.forEach(cb => {
        if (kelasIds.includes(cb.value)) {
            cb.checked = true;
        } else {
            cb.checked = false;
        }
    });
    
    document.getElementById('j_hari_hidden').value = data.hari;
    document.getElementById('j_sesi_waktu').value = data.sesi_waktu || '';
    document.getElementById('j_mulai').value = data.jam_mulai;
    document.getElementById('j_selesai').value = data.jam_selesai;
    new bootstrap.Modal(document.getElementById('modalJadwal')).show();
}

// Tambahkan reset modal saat ditutup
document.getElementById('modalJadwal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('j_id').value = '';
    document.getElementById('j_guru').value = '';
    let mapelCheckboxes = document.querySelectorAll('.mapel-checkbox');
    mapelCheckboxes.forEach(cb => {
        cb.checked = false;
    });
    let kelasCheckboxes = document.querySelectorAll('.kelas-checkbox');
    kelasCheckboxes.forEach(cb => {
        cb.checked = false;
    });
    document.getElementById('j_hari').value = '<?= esc($hari_aktif) ?>';
    document.getElementById('j_hari_hidden').value = '<?= esc($hari_aktif) ?>';
    document.getElementById('j_sesi_waktu').value = '';
    document.getElementById('j_mulai').value = '';
    document.getElementById('j_selesai').value = '';
});
</script>
<?= view('layout/footer') ?>


